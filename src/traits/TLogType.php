<?php
namespace liansu\traits;

trait TLogType
{
    protected static $allowedTypes = ['text'];
    
    protected $type = 'text';

    public function getType()
    {
        return $this->type;
    }

    public function setType($type)
    {
        $type = strtolower($type);
        if (!in_array($type, static::$allowedTypes)) {
            throw new \Exception('Invalid Log Type: ' . $type . ' . (Only ' . implode('/', static::$allowedTypes) . ' Is Allowed)');
        }
        $this->type = $type;
        return $this;
    }
}