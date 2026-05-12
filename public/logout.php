<?php

session_start();

require_once __DIR__ . '/../classes/Auth.php';

Auth::logout();

session_destroy();

header('Location: login.php'); //redirect to login page;
exit;