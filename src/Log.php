<?php
namespace liansu;

use liansu\traits\TLogConvert;
use liansu\traits\TLogDir;
use liansu\traits\TLogType;

/**
 * @method void info(...$data)
 * @method void notice(...$data)
 * @method void warning(...$data)
 * @method void error(...$data)
 */
class Log
{
    use TLogDir;
    use TLogType;
    use TLogConvert;

    const LOG_TYPE_TEXT = 'text';
    const LOG_TYPE_HTML = 'html';
    const LOG_TYPE_XML = 'xml';

    const LOG_LEVEL_INFO = 'info';
    const LOG_LEVEL_NOTICE = 'notice';
    const LOG_LEVEL_WARNING = 'warning';
    const LOG_LEVEL_ERROR = 'error';

    protected static $instance = null;

    protected function __construct()
    {
    }

    public static function __callStatic($method, $args)
    {
        if (!static::$instance) {
            static::$allowedTypes = [self::LOG_TYPE_TEXT, self::LOG_TYPE_HTML];
            foreach (static::$allowedTypes as $type) {
                static::$typeConvertMapping[$type] = '\\liansu\\objects\\log\\type\\' . ucfirst($type);
            }
            static::$instance = new static();
        }
        if (in_array(strtolower($method), [self::LOG_LEVEL_INFO, self::LOG_LEVEL_NOTICE, self::LOG_LEVEL_WARNING, self::LOG_LEVEL_ERROR])) {
            static::$instance->write($method, ...$args);
            return;
        }

        $reflectionClass = new \ReflectionClass(static::$instance);
        if (!$reflectionClass->hasMethod($method)) {
            throw new \Exception('Method ' . $method . ' Not Found');
        }
        $reflectionMethod = $reflectionClass->getMethod($method);
        if (!$reflectionMethod->isPublic()) {
            throw new \Exception('Method ' . $method . ' Cannot Be Called');
        }
        return static::$instance->{$method}(...$args);
    }

    protected function write($level, ...$args)
    {
        $baseDir = $this->getDir();
        $currentDir = $baseDir . '/' . date('Ym');
        if (!is_dir($currentDir)) {
            mkdir($currentDir, 0777, true);
        }

        $type = $this->getType();
        $converter = $this->getConverter($type);

        $logFile = $currentDir . '/' . date('d') . '.' . $converter->getExtension();
        if ((!is_file($logFile) || empty(filesize($logFile))) && $converter->getHeaderContent() !== false) { // 向空日志写入头部内容
            error_log($converter->getHeaderContent(), 3, $logFile);
        }

        error_log($converter->generalContent($args, $level), 3, $logFile);
    }
}