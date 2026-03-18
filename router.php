<?php

class Router{
    public static function handle($method = 'GET',$path = '/',$filename = ''){

        $currentMethod = $_SERVER['REQUEST_METHOD'];
        $currentURI = $_SERVER['REQUEST_URI'];

        if ($currentMethod != $method) {
            return false;
        }
        $root = '/ridewithstyle';
        $pattern = '#^' . $root.$path . '$#siD';
        if (preg_match($pattern, $currentURI)) {
            if (file_exists($filename)) {
                require_once $filename;
                exit();
            } else {
                return false;
            }
        }
        
        return false;
    }
}
