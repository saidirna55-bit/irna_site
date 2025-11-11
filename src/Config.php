<?php

namespace App;

use Dotenv\Dotenv;

class Config {
    private static $instance = null;
    private $env = [];

    private function __construct() {
        $dotenv = Dotenv::createImmutable(dirname(__DIR__));
        $this->env = $dotenv->load();
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function get(string $key, $default = null) {
        return self::getInstance()->env[$key] ?? $default;
    }

    public static function getDatabaseConfig(): array {
        return [
            'host' => self::get('DB_HOST', 'localhost'),
            'dbname' => self::get('DB_NAME', 'irna_site'),
            'username' => self::get('DB_USER', 'root'),
            'password' => self::get('DB_PASS', '')
        ];
    }

    public static function getPusherConfig(): array {
        return [
            'app_id' => self::get('PUSHER_APP_ID'),
            'key' => self::get('PUSHER_KEY'),
            'secret' => self::get('PUSHER_SECRET'),
            'cluster' => self::get('PUSHER_CLUSTER'),
            'useTLS' => true
        ];
    }

    public static function getMailConfig(): array {
        return [
            'host' => self::get('MAIL_HOST'),
            'port' => self::get('MAIL_PORT'),
            'username' => self::get('MAIL_USERNAME'),
            'password' => self::get('MAIL_PASSWORD'),
            'encryption' => self::get('MAIL_ENCRYPTION'),
            'from_name' => self::get('MAIL_FROM_NAME')
        ];
    }
}