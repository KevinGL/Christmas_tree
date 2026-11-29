<?php

require_once __DIR__ . "/session/destroy_session_auth.php";

session_start();

destroySessionAuth();

if(isset($_SESSION["auth_code"]))
{
    unset($_SESSION["auth_code"]);
}

if(isset($_SESSION["phoneNumber"]))
{
    unset($_SESSION["phoneNumber"]);
}

header("location: login.php");