<?php
return [
    'root_path'=>env('FILE_ROOT_PATH', app()->getRootPath() . 'public/storage/'), // 根目录
    'access_prefix'=>env('FILE_ACCESS_PREFIX', '/api/storage/'), // 访问前缀
    'access_prefix_with_domain'=>env('FILE_ACCESS_PREFIX_WITH_DOMAIN', '') // 带域名的访问前缀
];
