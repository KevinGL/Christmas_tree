<?php

function setLifetimeCookieSession()
{
    if(!isset($_COOKIE["PHPSESSID"]))
    {
        $lifetime = 30 * 24 * 3600;

        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path'     => '/',
            'domain'   => '',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
}