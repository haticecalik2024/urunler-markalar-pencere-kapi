<?php
require_once __DIR__ . '/functions.php';
session_unset();
session_destroy();
session_start();
flash_set('success', 'You have been logged out.');
header('Location: login.php');
exit;