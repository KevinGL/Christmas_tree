<?php

require_once __DIR__ . "/../db/pdo.php";

function createSessionAuth(int $userId)
{
    if(!isset($_COOKIE["PHPSESSID"]))
    {
        return;
    }

    $pdo = getPDO();

    $stmt = $pdo->prepare("SELECT * FROM sessions WHERE session_id = :session_id");
    $stmt->execute(["session_id" => $_COOKIE["PHPSESSID"]]);
    $session = $stmt->fetch();

    if(!$session)
    {
        $stmt = $pdo->prepare("INSERT INTO sessions (session_id, value) VALUES (:session_id, :value)");
        $stmt->execute(["session_id" => $_COOKIE["PHPSESSID"], "value" => "auth|" . $userId]);
    }
}