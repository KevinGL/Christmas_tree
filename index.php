<?php

require_once __DIR__ . "/session/is_auth.php";
require_once __DIR__ . "/session/set_lifetime_cookie_session.php";

setLifetimeCookieSession();

session_start();

if(!isAuthenticated())
{
    header("location: login.php");
    die();
}

else
{
    header("location: home.php");
    die();
}