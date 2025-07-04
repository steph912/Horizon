<?php
// Database connection settings MAMP
$host = '127.0.0.1';  
// $port = 8889;         
$db_user = 'root';
$db_password = '';
$dbName = 'horizon';

try {
    // $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $db_user, $db_password);
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $db_user, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("USE `$dbName`");
    $query = $pdo->prepare("INSERT INTO timezone (iata_code, timezone_name) VALUES (?, ?)");


    if (!file_exists("timezoneIATA2")){
        throw new Exception("timezoneIATA2 n'existe pas");
    }
    $lines = file("timezoneIATA2");

    foreach($lines as $line){
        $line = trim($line);
        if ($line === '') continue;
        $parts = explode("\t", $line);
        if (count($parts) !== 2){
            echo "skip malformed line : $line \n";
            continue;
        }
        [$iata_code, $timezone_name] = $parts;

    try { 
        $query->execute([$iata_code, $timezone_name]);
        echo "Inserted: $iata_code - $timezone_name\n";
        } catch (PDOException $e) {
            echo "Skipping $iata_code - " . $e->getMessage() . "\n";
        }
    }

        echo "Import completed 100%.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
