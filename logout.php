<?php

session_start();

unset($_SESSION["auth"]);

if(isset($_SESSION["auth_code"]))
{
    unset($_SESSION["auth_code"]);
}

if(isset($_SESSION["phoneNumber"]))
{
    unset($_SESSION["phoneNumber"]);
}

header("location: login.php");