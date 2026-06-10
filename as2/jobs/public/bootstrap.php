<?php
use CSY2089\DatabaseTable;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/autoloader.php';
require_once __DIR__ . '/database.php';

$jobsTable       = new DatabaseTable($pdo, 'job', 'id');
$categoriesTable = new DatabaseTable($pdo, 'category', 'id');
$applicantsTable = new DatabaseTable($pdo, 'applicants', 'id');
$usersTable      = new DatabaseTable($pdo, 'users', 'id');
$clientsTable    = new DatabaseTable($pdo, 'clients', 'id');
$enquiriesTable  = new DatabaseTable($pdo, 'enquiries', 'id');

$categories = $categoriesTable->findAll();
