<?php

session_start();
require_once __DIR__ . '/../php/auth.php';

if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

requireAdmin('../login.php');
