<?php
$dataDir = __DIR__ . '/../data';
if (!is_dir($dataDir)) mkdir($dataDir, 0777, true);
$dbFile = $dataDir . '/events.db';
$needSeed = !file_exists($dbFile);
$dsn = 'sqlite:' . $dbFile;
$db = new PDO($dsn);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON;');
if ($needSeed) {
    $sql = file_get_contents(__DIR__ . '/../data/seed.sql');
    $db->exec($sql);
}
?>