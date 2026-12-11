<?php
namespace app\helper;

use app\model\ConfigModel;
use Exception;
use think\facade\Cache;

class ConfigHelper
{
    private int $id = 1;

    /**
     * @var int 缓存有效期
     */
    private int $cacheExpire = 60 * 60 * 24 * 7;

    /**
     * 获取值
     * @return array
     * @throws Exception
     */
    public function get()
    {
        $cacheKey = 'config';
        $config = Cache::get($cacheKey);
        if ($config !== null) {
            return $config;
        }

        $configModel = ConfigModel::find($this->id);
        if (empty($configModel)) {
            throw new Exception('没有找到配置记录');
        }
        $configModel->append(['system_logo_url', 'system_favicon_url']);
        $config = $configModel->toArray();

        Cache::tag('config')->set($cacheKey, $config, $this->cacheExpire);
        return $config;
    }

    /**
     * 修改
     * @param $data
     * @return bool
     */
    public function edit($data)
    {
        $configModel = ConfigModel::findOrEmpty($this->id);
        return $configModel->save($data);
    }

    /**
     * 获取值
     * @param $field
     * @return mixed
     * @throws Exception
     */
    public function getValue($field)
    {
        $cacheKey = 'config_' . $field;
        $value = Cache::get($cacheKey);
        if ($value !== null) {
            return $value;
        }

        $configModel = ConfigModel::find($this->id);
        if (empty($configModel)) {
            throw new Exception('没有找到配置记录');
        }
        $value = $configModel->$field;

        Cache::tag('config')->set($cacheKey, $value, $this->cacheExpire);

        return $value;
    }

    /**
     * 设置值
     * @param $field
     * @param $value
     * @return bool
     * @throws Exception
     */
    public function setValue($field, $value)
    {
        $configModel = ConfigModel::findOrEmpty($this->id);
        $configModel->$field = $value;
        return $configModel->save();
    }

    /**
     * 获取被拒绝的ip列表
     * @return mixed
     * @throws Exception
     */
    public function getDeniedIps()
    {
        $cacheKey = 'config_denied_ips';
        $deniedIps = Cache::get($cacheKey);
        if ($deniedIps !== null) {
            return $deniedIps;
        }

        $deniedIpsString = $this->getValue('denied_ips_string');
        $deniedIps = [];
        if($deniedIpsString !== ''){
            $deniedIpsString = str_replace("\r\n", "\n", $deniedIpsString);
            $deniedIps = explode("\n", $deniedIpsString);
            $deniedIps = array_filter($deniedIps);
            $deniedIps = array_unique($deniedIps);
        }

        Cache::tag('config')->set($cacheKey, $deniedIps, $this->cacheExpire);
        return $deniedIps;
    }

    /**
     * 清除缓存
     * @return bool
     */
    public function clearCache()
    {
        return Cache::tag('config')->clear();
    }
}
