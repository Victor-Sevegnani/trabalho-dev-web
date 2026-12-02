<?php
function conectar() {
    $host = '127.0.0.1';
    $port = '5432';
    $dbname = 'apad_riodosul';
    $user = 'postgres';
    $pass = 'postgres';

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}
