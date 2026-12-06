<?php
class MvcDatabase {
    static function connect($config) {
        $pdo = new PDO('mysql:host='.$config['host'].';dbname='.$config['name'].';charset=utf8', $config['user'], $config['password']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // The existing project also supports old PDO/MySQL versions.
        $pdo->exec('SET NAMES utf8');
        return $pdo;
    }
}
