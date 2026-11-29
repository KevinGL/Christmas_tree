<?php

require_once __DIR__ . "/../db/pdo.php";

function destroySessionAuth()
{
    unset($_SESSION["auth"]);

    if(!isset($_COOKIE["PHPSESSID"]))
    {
        return;
    }

    $pdo = getPDO();

    $stmt = $pdo->prepare("SELECT * FROM sessions WHERE session_id = :session_id");
    $stmt->execute(["session_id" => $_COOKIE["PHPSESSID"]]);
    $res = $stmt->fetch();

    if($res)
    {
        $stmt = $pdo->prepare("DELETE FROM sessions WHERE session_id = :session_id");
        $stmt->execute(["session_id" => $_COOKIE["PHPSESSID"]]);
    }
}