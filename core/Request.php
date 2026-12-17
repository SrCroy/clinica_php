<?php
namespace core;

class Request {
    public function input($key, $default = null) {
        return $_REQUEST[$key] ?? $default;
    }

    public function query($key, $default = null) {
        return $_REQUEST[$key] ?? $default;
    }
}