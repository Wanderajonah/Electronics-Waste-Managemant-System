<?php
declare(strict_types=1);
session_name('ewms_session');
$sessionDir = __DIR__ . '/../storage/sessions';
if (is_dir($sessionDir) && is_writable($sessionDir)) session_save_path($sessionDir);
session_start();
// Supports the normal local layout and the InfinityFree htdocs deployment layout.
$configPath = is_file(__DIR__ . '/../app/config/config.php') ? __DIR__ . '/../app/config/config.php' : __DIR__ . '/app/config/config.php';
$config = require $configPath; $GLOBALS['config']=$config;
require ROOT_PATH.'/app/helpers/functions.php';
spl_autoload_register(function(string $class): void { $prefix='App\\'; if(str_starts_with($class,$prefix)){ $parts=explode('\\',substr($class,strlen($prefix))); $parts[0]=strtolower($parts[0]); $file=ROOT_PATH.'/app/'.implode('/',$parts).'.php'; if(is_file($file)) require $file; }});
require ROOT_PATH.'/routes/web.php';
