<?php

class Singleton {
    private static Singleton $instance;

    private function __construct() {}

    protected function __clone() {}

    public function __wakeup() {}

    public static function getInstance(): Singleton
    {
        if (!isset(static::$instance)) {
            static::$instance = new static();
        }

        return static::$instance;
    }
}

$singleton = Singleton::getInstance();

var_dump($singleton);

$singleton = Singleton::getInstance();

var_dump($singleton);