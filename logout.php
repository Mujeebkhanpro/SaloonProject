<?php
/**
 * Salon Management System - Logout
 */
require_once 'config/config.php';
require_once 'classes/User.php';

$user = new User();
$user->logout();

// Redirect to login page
redirect('login.php');
