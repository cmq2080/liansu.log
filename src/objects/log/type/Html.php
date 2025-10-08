<?php
namespace liansu\objects\log\type;

use liansu\objects\log\BaseType;

class Html extends BaseType
{
    public function getExtension(): string
    {
        return 'html';
    }

    public function getHeaderContent(): string|bool
    {
        return false;
    }

    public function toString($data, $level): string
    {
        if ($data instanceof \Exception) {
            $str = 'Exception On Line <b>' . $data->getLine() . '</b> In File <u>' . $data->getFile() . '</u>: ' . $data->getMessage();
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
        $prefix = '<div class="log log_' . $level . '">[' . $this->getDatetime() . '][<span style="color:' . $this->getColorByLevel($level) . '">' . strtoupper($level) . '</span>]';
        $suffix = "</div>\n";

        $contents = [];
        foreach ($args as $arg) {
            $contents[] = $this->toString($arg, $level);
        }
        return $prefix . implode(' ', $contents) . $suffix;
    }

    public function getEndlineChar(): string
    {
        return '<br>' . "\n";
    }

    protected function getColorByLevel($level)
    {
        $mapping = [
            'error' => '#FF0000',
            'warning' => '#FF5500',
            'notice' => '#0000DD',
        ];

        return $mapping[$level] ?? '#000000';
    }

}