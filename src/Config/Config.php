<?php

namespace App\Config;

use Dotenv\Dotenv;

class Config
{
    public function __construct()
    {
        $dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
        $dotenv->load();
    }

    public static function get(string $key, $default = null): ?string
    {
        return $_ENV[$key] ?? $default;
    }
}