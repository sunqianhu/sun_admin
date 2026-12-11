<?php

namespace app\helper;

use app\model\DictionaryModel;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\facade\Cache;

class DictionaryHelper
{
    /**
     * @var int 缓存有效期
     */
    private int $cacheExpire = 60 * 60 * 24 * 7;

    /**
     * 获取字典列表
     * @param $type
     * @return array
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function getList($type)
    {
        $cacheKey = 'dictionary_list_' . $type;
        $list = Cache::get($cacheKey);
        if ($list !== null) {
            return $list;
        }

        $dictionaryModels = DictionaryModel::where('type', $type)
            ->field('key,value')
            ->order('sort', 'asc')
            ->select();
        $list = $dictionaryModels->toArray();

        Cache::tag('dictionary')->set($cacheKey, $list, $this->cacheExpire);

        return $list;
    }

    /**
     * 获取值
     * @param $type
     * @param $key
     * @return mixed
     * @throws Exception
     */
    public function getValue($type, $key)
    {
        $cacheKey = 'dictionary_value_' . $type . '_' . $key;
        $value = Cache::get($cacheKey);
        if ($value !== null) {
            return $value;
        }

        $dictionaryModel = DictionaryModel::field('value')
            ->where('type', $type)
            ->where('key', $key)
            ->order('sort', 'asc')
            ->find();
        if(empty($dictionaryModel)){
            throw new Exception('没有找到字典记录');
        }
        $value = $dictionaryModel->value;

        Cache::tag('dictionary')->set($cacheKey, $value, $this->cacheExpire);

        return $value;
    }

    /**
     * 获取值串
     * @param $type
     * @param $keys
     * @param string $glue
     * @return string
     */
    public function getValuesString($type, $keys, string $glue = '，')
    {
        $keysString = implode(',', $keys);
        $cacheKey = 'dictionary_values_string_' . $type . '_' . implode('_', $keys);
        $valueString = Cache::get($cacheKey);
        if ($valueString !== null) {
            return $valueString;
        }

        $values = DictionaryModel::where('type', $type)
            ->where('key', 'in', $keysString)
            ->field('value')
            ->order('sort', 'asc')
            ->column('value');
        $valuesString = implode($glue, $values);

        Cache::tag('dictionary')->set($cacheKey, $valuesString, $this->cacheExpire);

        return $valuesString;
    }

    /**
     * @throws ModelNotFoundException
     * @throws DataNotFoundException
     * @throws DbException
     * @throws Exception
     */
    public function getKey($type, $value)
    {
        $cacheKey = 'dictionary_key_' . $type . '_' . md5($value);
        $key = Cache::get($cacheKey);
        if ($key !== null) {
            return $key;
        }

        $dictionaryModel = DictionaryModel::field('key')
            ->where('type', $type)
            ->where('value', $value)
            ->order('sort', 'asc')
            ->find();
        if(empty($dictionaryModel)){
            throw new Exception('没有找到字典记录');
        }
        $key = $dictionaryModel->key;

        Cache::tag('dictionary')->set($cacheKey, $key, $this->cacheExpire);

        return $key;
    }

    /**
     * 清除缓存
     * @return bool
     */
    public function clearCache(): bool
    {
        return Cache::tag('dictionary')->clear();
    }
}
