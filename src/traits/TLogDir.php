<?php
namespace liansu\traits;

trait TLogDir
{
    protected $directory = __DIR__ . '/../../../../../runtime/log';

    /**
     * @return string
     */
    public function getDir()
    {
        return realpath($this->directory);
    }

    /**
     * @param string $logDir
     * @return \liansu\Log
     */
    public function setDir($logDir)
    {
        $this->directory = $logDir;
        return $this;
    }
}