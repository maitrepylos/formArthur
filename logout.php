<?php
require_once 'simple_auth.php';

$pdo = getDatabaseConnection();
$auth = new SimpleAuth($pdo);
$auth->logout();

header('Location: index.php');
exit;
