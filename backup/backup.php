<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "pc_status"; 

$date = date("Y-m-d_H-i-s");
$backupFile = __DIR__ . "/backup_$date.sql";


$mysqldump = "\"C:\\xampp\\mysql\\bin\\mysqldump.exe\"";

$command = "$mysqldump -h $host -u $user $database > $backupFile";

system($command);

foreach (glob(__DIR__ . "/*.sql") as $file) {
    if (filemtime($file) < strtotime("-30 days")) {
        unlink($file);
    }
}

echo "Backup done";