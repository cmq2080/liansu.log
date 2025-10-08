<?php
namespace liansu\objects\log;

abstract class BaseType
{
    abstract public function getExtension(): string;

    abstract public function getHeaderContent(): string|bool;

    abstract public function toString($data, $level): string;

    abstract public function generalContent($args, $level): string;

    abstract public function getEndlineChar(): string;

    public function getDatetime()
    {
        return date('c');
    }
}