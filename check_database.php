<?php

$db = new PDO('sqlite:database/database.sql');

$query = $db->query("SELECT name, sql FROM sqlite_master WHERE type = 'table'");

foreach ($query as $row) {
    echo "TABLE: " . $row['name'] . PHP_EOL;
    echo $row['sql'] . PHP_EOL . PHP_EOL;
}

?>
