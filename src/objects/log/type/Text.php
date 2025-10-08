<?php
namespace liansu\objects\log\type;

use liansu\objects\log\BaseType;

class Text extends BaseType
{
    public function getExtension(): string
    {
        return 'log';
    }

    public function getHeaderContent(): string|bool
    {
        // $headerContent = '--------------------开始记录日志--------------------' . $this->getEndlineChar();
        // $headerContent .= '记录时间' . $this->getDatetime() . $this->getEndlineChar();

        // return $headerContent;
        return false;
    }

    public function toString($data, $level): string
    {
        if ($data instanceof \Exception) {
            $str = 'Exception On Line ' . $data->getLine() . ' In File [' . $data->getFile() . ']: ' . $data->getMessage();
            $data = $str;
        } else if (is_array($data) || is_object($data)) {
            $data = json_encode($data, JSON_UNESCAPED_UNICODE);
        } else {
            $data = (string) $data;
        }

        return $data;
    }

    public function generalContent($args, $level): string
    {
        $prefix = '[' . $this->getDatetime() . '][' . strtoupper($level) . ']';
        $suffix = $this->getEndlineChar();

        $contents = [];
        foreach ($args as $arg) {
            $contents[] = $this->toString($arg, $level);
        }
        return $prefix . implode(' ', $contents) . $suffix;
    }

    public function getEndlineChar(): string
    {
        return "\n";
    }
}