<?php

namespace app\helper;

use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\facade\Db;
use think\Model;

/**
 * 增删改查助手类
 * 仅支持主键为id的自增整数数据表
 */
class CrudHelper
{
    private string $modelClass; //模型类

    /**
     * 构造方法
     * @param class-string<Model> $modelClass 模型类
     * @throws Exception
     */
    public function __construct(string $modelClass)
    {
        if (!is_subclass_of($modelClass, Model::class)) {
            throw new Exception('模型类必须继承think\\Model');
        }

        $model = new $modelClass();
        if ($model->getPk() !== 'id') {
            throw new Exception('仅支持主键为id的自增整数数据表');
        }

        $this->modelClass = $modelClass;
    }

    /**
     * 插入
     * @param array $data 数据
     * @return int 自增ID
     * @throws Exception
     */
    public function insert(array $data): int
    {
        if (empty($data)) {
            throw new Exception('数据不能为空');
        }

        $modelClass = $this->modelClass;
        $model = new $modelClass();
        Db::startTrans();
        try{
            if(!$model->save($data)){
                throw new Exception('插入失败');
            }
            $id = (int) $model->id;
            if($id <= 0){
                throw new Exception('插入失败，自增ID小于等于0');
            }
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            throw $exception;
        }
        return $id;
    }

    /**
     * 通过ID删除
     * @param int $id 主键ID
     * @return void 无
     * @throws Exception
     */
    public function deleteById(int $id): void
    {
        if ($id <= 0) {
            throw new Exception('ID必须大于0');
        }

        $modelClass = $this->modelClass;
        $model = $modelClass::find($id);
        if (empty($model)) {
            throw new Exception('没有找到记录');
        }
        if (!$model->delete()) {
            throw new Exception('删除失败');
        }
    }

    /**
     * 按条件删除所有匹配记录
     * @param array $where 非空查询条件
     * @return int 删除记录数
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     * @throws Exception
     */
    public function delete(array $where): int
    {
        if (empty($where)) {
            throw new Exception('删除条件不能为空');
        }

        $modelClass = $this->modelClass;
        $models = $modelClass::where($where)
            ->select();
        if ($models->isEmpty()) {
            return 0;
        }
        $count = 0;
        Db::startTrans();
        try{
            foreach($models as $model){
                if(!$model->delete()){
                    throw new Exception('删除失败');
                }
                $count++;
            }
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            throw $exception;
        }
        return $count;
    }

    /**
     * 通过ID列表删除
     * @param array $ids ID列表
     * @return int 删除记录数
     * @throws Exception
     */
    public function deleteByIds(array $ids): int
    {
        foreach($ids as $id) {
            if(!is_int($id)){
                throw new Exception('删除的ID必须是个数字');
            }
        }
        if (empty($ids)) {
            return 0;
        }
        $data = [['id', 'in', $ids]];
        return $this->delete($data);
    }

    /**
     * 通过ID更新记录
     * @param int $id 主键ID
     * @param array $data 更新的数据
     * @return void 无返回值
     * @throws Exception
     */
    public function updateById(int $id, array $data): void
    {
        if ($id <= 0) {
            throw new Exception('ID必须大于0');
        }

        $modelClass = $this->modelClass;
        $model = $modelClass::find($id);
        if (empty($model)) {
            throw new Exception('没有找到记录');
        }

        unset($data['id']);
        if (!$model->save($data)) {
            throw new Exception('更新失败');
        }
    }

    /**
     * 按条件更新匹配记录
     * @param array $where 非空查询条件
     * @param array $data 更新数据
     * @return int 成功保存的匹配记录数，包含数据未变化的记录
     * @throws Exception
     */
    public function update(array $where, array $data): int
    {
        if (empty($where)) {
            throw new Exception('更新条件不能为空');
        }
        unset($data['id']);
        if (empty($data)) {
            throw new Exception('数据不能为空');
        }

        $modelClass = $this->modelClass;
        $models = $modelClass::where($where)->select();
        Db::startTrans();
        try {
            $count = 0;
            foreach ($models as $model) {
                if (!$model->save($data)) {
                    throw new Exception('更新失败');
                }
                $count++;
            }
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            throw $exception;
        }
        return $count;
    }

    /**
     * 按唯一条件插入或更新记录
     * @param array $where 非空的字段和值，字段应对应主键或唯一索引
     * @param array $data 更新为的数据
     * @return int 主键ID
     * @throws Exception
     */
    public function upsert(array $where, array $data): int
    {
        if (empty($where)) {
            throw new Exception('匹配条件不能为空');
        }
        foreach ($where as $field => $value) {
            if (array_key_exists($field, $data) && $value !== $data[$field]) {
                throw new Exception('字段“'.$field.'”匹配条件必须与数据一致');
            }
        }

        $modelClass = $this->modelClass;
        $models = $modelClass::where($where)
            ->limit(2)
            ->select();
        if ($models->count() > 1) {
            throw new Exception('匹配条件对应多条记录');
        }
        if ($models->isEmpty()) {
            $data = array_merge($where, $data);
            return $this->insert($data);
        }

        //更新
        $model = $models[0];
        unset($data['id']);
        if (!$model->save($data)) {
            throw new Exception('更新失败');
        }

        return (int) $model->id;
    }

    /**
     * 通过ID查询一条记录
     * @param int $id 主键ID
     * @param string|array $fields 查询字段
     * @return array|null 记录
     * @throws Exception
     */
    public function selectById(int $id, string|array $fields = '*'): array|null
    {
        if ($id <= 0) {
            throw new Exception('ID必须大于0');
        }

        $modelClass = $this->modelClass;
        $model = $modelClass::field($fields)->find($id);
        if (empty($model)) {
            return null;
        }

        return $model->toArray();
    }

    /**
     * 通过ID列表查询
     * @param array $ids ID列表
     * @param string|array $fields 查询字段
     * @param string|array $order 排序
     * @return array 记录列表
     * @throws Exception
     */
    public function selectByIds(array $ids, string|array $fields = '*', string|array $order = 'id desc'): array
    {
        if (empty($ids)) {
            return [];
        }

        return $this->selectList([['id', 'in', $ids]], $fields, 0, $order);
    }

    /**
     * 按条件查询一条记录
     * @param array $where 查询条件
     * @param string|array $fields 查询字段
     * @param string|array $order 排序
     * @return array|null 记录列表
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function selectOne(array $where = [], string|array $fields = '*', string|array $order = 'id desc'): array|null
    {
        $modelClass = $this->modelClass;
        $model = $modelClass::field($fields)
            ->where($where)
            ->order($order)
            ->find();
        if (empty($model)) {
            return null;
        }

        return $model->toArray();
    }

    /**
     * 查询列表
     * @param array $where 查询条件
     * @param string|array $fields 查询字段
     * @param int $limit 记录数，0代表无限制
     * @param string|array $order 排序
     * @return array 记录列表
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function selectList(array $where = [], string|array $fields = '*', int $limit = 0, string|array $order = 'id desc'): array
    {
        $modelClass = $this->modelClass;
        $query = $modelClass::field($fields)
            ->where($where);
        if($limit !== 0){
            $query->limit($limit);
        }
        $query->order($order);
        $models = $query->select();
        return $models->toArray();
    }

    /**
     * 查询列数据
     * @param array $where 查询条件
     * @param string|array $fields 查询字段
     * @param string $key 结果数组的索引字段，空字符串代表使用数字索引
     * @param bool $useModelAttr 是否使用模型获取器
     * @param int $limit 记录数，0代表无限制
     * @param string|array $order 排序
     * @return array 列数据，无记录时返回空数组
     */
    public function selectColumn(array $where = [], string|array $fields = '*', string $key = '', bool $useModelAttr = false, int $limit = 0, string|array $order = 'id desc'): array
    {
        $modelClass = $this->modelClass;
        $query = $modelClass::where($where);
        if($limit !== 0){
            $query->limit($limit);
        }
        $query->order($order);
        return $query->column($fields, $key, $useModelAttr);
    }

    /**
     * 按条件查询数量
     * @param array $where 查询条件
     * @return int 记录总数
     */
    public function selectCount(array $where = []): int
    {
        $modelClass = $this->modelClass;
        return (int) $modelClass::where($where)->count();
    }
}
