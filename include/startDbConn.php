<?php
require_once __DIR__ . '/../controller/crudController.php';
require_once __DIR__ . '/../dao/crudDao.php';
$dbRoute = __DIR__ . '/../db/crud.db';
$db = new SQLite3($dbRoute);
$dao = new crudDao($db);
$controller = new crudController($dao);