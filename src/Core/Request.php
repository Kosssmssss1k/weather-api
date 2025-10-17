<?php

namespace App\Core;

class Request
{
    private array $params;

    public function __construct()
    {
        $this->params = $_GET;
    }

    public function get(string $key, $default = null)
    {
        return $this->params[$key] ?? $default;
    }
}