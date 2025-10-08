<?php
namespace liansu\traits;

use liansu\objects\log\BaseType;

trait TLogConvert
{
    protected static $typeConvertMapping = [];

    /**
     * Summary of getConvertClass
     * @param string $type
     * @return string|bool
     */
    public function getConvertClass($type)
    {
        $type = strtolower($type);
        return self::$typeConvertMapping[$type] ?? false;
    }

    /**
     * Summary of setConvertClass
     * @param string $type
     * @param string $convertClass
     * @return void
     * @throws \Exception
     */
    public function setConvertClass($type, $convertClass)
    {
        if (!class_exists($convertClass)) {
            throw new \Exception("Log Convert Class {$convertClass} Not Exists");
        }
        $converter = new $convertClass();
        if (!($converter instanceof BaseType)) {
            throw new \Exception('Log Convert Class ' . $convertClass . ' Must Extends \\liansu\\objects\\log\\BaseType');
        }
        $type = strtolower($type);
        self::$typeConvertMapping[$type] = $convertClass;
    }

    /**
     * Summary of getConverter
     * @param string $type
     * @return BaseType
     * @throws \Exception
     */
    public function getConverter($type)
    {
        $type = strtolower($type);
        $convertClass = $this->getConvertClass($type);
        if (!class_exists($convertClass)) {
            throw new \Exception('Log Convert Class ' . $convertClass . ' Not Found');
        }
        $converter = new $convertClass();
        if (!($converter instanceof BaseType)) {
            throw new \Exception('Log Convert Class ' . $convertClass . ' Must Extends \\liansu\\objects\\log\\BaseType');
        }

        return $converter;
    }
}