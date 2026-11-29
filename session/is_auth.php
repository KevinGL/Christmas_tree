<?php

require_once __DIR__ . "/../db/pdo.php";

function isAuthenticated(): bool
{
    if(isset($_SESSION["auth"]))
    {
        return true;
    }

    if(!isset($_COOKIE["PHPSESSID"]))
    {
        return false;
    }

    $pdo = getPDO();

    $stmt = $pdo->prepare("SELECT * FROM sessions WHERE session_id = :session_id");
    $stmt->execute(["session_id" => $_COOKIE["PHPSESSID"]]);
    $res = $stmt->fetch();

    if(!$res)
    {
        return false;
    }

    [$key, $value] = explode("|", $res["value"]);

    if($key !== "auth")
    {
        return false;
    }

    $_SESSION[$key] = $value;

    return true;
}