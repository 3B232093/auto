<?php

use Monolog\Level;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

// 建立 Logger
$log = new Logger('WISD');

// 指定 log 檔案路徑與等級
$log->pushHandler(new StreamHandler(__DIR__ . '/my.log', Level::Warning));

// 寫入 log
$log->warning('這是警告訊息');
$log->error('這是錯誤訊息');
