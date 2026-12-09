<?php

namespace app\helper;

use app\helper\user\PermissionHelper;
use app\model\LoginLogModel;
use app\model\SessionModel;
use app\model\UserModel;
use Exception;
use think\facade\Cache;

class SessionHelper
{
    /**
     * 终端过期时间
     * @var array
     */
    private array $terminalExpireTime = [
        0 => 60 * 60 * 8, //桌面端
        1 => 60 * 60 * 24 * 7, //移动端
        2 => 60 * 60 * 24 * 365 * 5 //API端
    ];

    /**
     * 通过终端得到过期时间
     * @param int $terminal 终端
     * @return int 过期时间戳
     * @throws Exception
     */
    public function getExpireTimeByTerminal(int $terminal): int
    {
        if (!isset($this->terminalExpireTime[$terminal])) {
            throw new Exception('此终端未配置过期时间');
        }
        return time() + $this->terminalExpireTime[$terminal];
    }

    /**
     * 删除过期会话
     * @return bool 删除记录数
     * @throws Exception
     */
    public function deleteExpired()
    {
        return SessionModel::where('expire_time', '<', time())->delete();
    }

    /**
     * 通过用户ID删除会话
     * @param $userId
     * @param int|null $terminal
     * @return bool 删除记录数
     * @throws Exception
     */
    public function deleteByUserId($userId, $terminal = null)
    {
        $query = SessionModel::where('user_id', $userId);
        if ($terminal !== null) {
            $query->where('terminal', $terminal);
        }
        return $query->delete();
    }

    /**
     * 登录
     * @param int $terminal
     * @param $account
     * @param $password
     * @param string $ip
     * @return int
     * @throws Exception
     */
    public function login($terminal, $account, $password, $ip)
    {
        $expireTime = $this->getExpireTimeByTerminal($terminal);

        //登录次数
        $loginCountCheckerHelper = new LoginCountCheckerHelper($account);
        if (!$loginCountCheckerHelper->check()) {
            $message = '连续登录失败'.$loginCountCheckerHelper->number
                .'次，请'.$loginCountCheckerHelper->getResetReadableTime().'后再试';
            throw new Exception($message);
        }

        $userModel = UserModel::field('id,department_id,status,password')
            ->where('account', $account)
            ->find();
        if (empty($userModel) || !password_verify($password, $userModel->password)) {
            $loginCountCheckerHelper->setFail();
            $availableNumber = $loginCountCheckerHelper->getAvailableNumber();
            $message = '账号或密码错误';
            if ($availableNumber > 0) {
                $message .= '，还能再试'.$availableNumber.'次';
            } else {
                $message .= '，连续登录失败'.$loginCountCheckerHelper->number.'次，请'.$loginCountCheckerHelper->getResetReadableTime().'后再试';
            }
            throw new Exception($message);
        }
        if ((int) $userModel->status !== 1) {
            throw new Exception('账号未启用');
        }

        $dictionaryHelper = new DictionaryHelper();
        $terminalName = $dictionaryHelper->getValue('terminal', $terminal);
        $sessionName = $terminalName . '登录';

        $jwtHelper = new JwtHelper();
        $data = [
            'name' => $sessionName,
            'user_id' => $userModel->id,
            'terminal' => $terminal,
            'token' => $jwtHelper->generateToken($userModel->id),
            'expire_time' => $expireTime,
            'add_time'=>time()
        ];
        $sessionCrudHelper = new CrudHelper(SessionModel::class);
        $sessionId = $sessionCrudHelper->insert($data);

        //登录日志
        $time = time();
        $loginLogModel = new LoginLogModel();
        $loginLogModel->save([
            'department_id' => $userModel->department_id,
            'user_id' => $userModel->id,
            'terminal' => $terminal,
            'ip' => $ip,
            'time' => $time
        ]);

        //用户表
        $userModel->last_login_time = $time;
        $userModel->last_login_ip = $ip;
        $userModel->save();

        $loginCountCheckerHelper->resetFail();

        return $sessionId;
    }

    /**
     * token认证
     * @param int $terminal
     * @param $token
     * @return int
     * @throws Exception
     */
    public function tokenAuth(int $terminal, $token)
    {
        if (!is_string($token) || $token === '') {
            throw new Exception('未登录');
        }
        $jwtHelper = new JwtHelper();
        $userId = $jwtHelper->resolverToken($token);

        $sessionModel = SessionModel::where('token', $token)
            ->where('terminal', $terminal)
            ->find();
        if (empty($sessionModel)) {
            throw new Exception('未登录');
        }
        if ($sessionModel->expire_time <= time()) {
            throw new Exception('登录已过期');
        }
        if ($sessionModel->user_id != $userId) {
            throw new Exception('登录凭证错误');
        }

        $userModel = UserModel::field('id,status')->find($userId);
        if (empty($userModel)) {
            throw new Exception('账号不存在');
        }
        if ((int) $userModel->status !== 1) {
            throw new Exception('账号未启用');
        }

        return $sessionModel->id;
    }

    /**
     * 续期
     * @param $id
     * @param int|null $expireTime 新的过期时间戳，为null时根据会话终端使用默认有效期
     * @param bool $limitInterval 是否限制更新间隔，小于5分钟不更新
     * @return void
     * @throws Exception
     */
    public function renewExpireTime($id, int|null $expireTime = null, bool $limitInterval = false)
    {
        $sessionModel = SessionModel::find($id);
        if (empty($sessionModel)) {
            throw new Exception('没有找到会话记录');
        }
        if($expireTime === null){
            $expireTime = $this->getExpireTimeByTerminal($sessionModel->terminal);
        }
        if($limitInterval && $expireTime - $sessionModel->expire_time < 60 * 5){
            return;
        }
        $sessionModel->expire_time = $expireTime;
        $sessionModel->save();
    }

    /**
     * 接口认证
     * @param $userId
     * @param string $api
     * @return true
     * @throws Exception
     */
    public function apiAuth($userId, string $api)
    {
        if (empty($userId)) {
            throw new Exception('用户ID不能为空');
        }
        if ($api === '') {
            throw new Exception('接口不能为空');
        }
        $permissionHelper = new PermissionHelper();
        if (!$permissionHelper->hasPermissionByApi($userId, $api)) {
            throw new Exception('无权限');
        }

        return true;
    }

    /**
     * 得到token
     * @param $id
     * @return string
     * @throws Exception
     */
    public function getToken($id)
    {
        $sessionModel = SessionModel::field('token')
            ->find($id);
        if (empty($sessionModel)) {
            throw new Exception('没有找到会话记录');
        }
        return $sessionModel->token;
    }

    /**
     * 得到用户id
     * @param $id
     * @return int
     * @throws Exception
     */
    public function getUserId($id)
    {
        $cacheKey = 'session_user_id_'.$id;
        $userId = Cache::get($cacheKey);
        if ($userId !== null) {
            return $userId;
        }

        $sessionModel = SessionModel::field('user_id')
            ->find($id);
        if (empty($sessionModel)) {
            throw new Exception('没有找到会话记录');
        }
        $userId = $sessionModel->user_id;
        Cache::set($cacheKey, $userId, 600);

        return $userId;
    }
}
