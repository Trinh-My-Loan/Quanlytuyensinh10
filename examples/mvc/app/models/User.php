<?php
class MvcUser {
    var $pdo;
    function __construct($pdo) { $this->pdo = $pdo; }
    function find($id) {
        $stmt = $this->pdo->prepare('SELECT id,username,hoten,role FROM users WHERE id=?');
        $stmt->execute(array($id));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
