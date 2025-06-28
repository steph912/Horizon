<?php
// Database connection settings
$host = '127.0.0.1';  
// $port = 8889;         
$db_user = 'root';
$db_password = '';
$dbName = 'horizon';

try {
    //$pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $db_user, $db_password);
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $db_user, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("USE `$dbName`");
    $stmt = $pdo->prepare("INSERT INTO timezone (iata_code, timezone_name) VALUES (?, ?)");

    //open timezone file
    $file = fopen("timezoneIATA2", "r");
    if (!$file) {
        throw new Exception("Unable to open timezoneIATA2");
    }

    while (($line = fgets($file)) !== false) {
        $line = trim($line);
        if ($line === '') continue; // skip empty lines

        $parts = explode("\t", $line);

        if (count($parts) !== 2) {
            echo "Skipping malformed line: $line\n";
            continue;
        }

        [$iata_code, $timezone_name] = $parts;

        try {
            $stmt->execute([$iata_code, $timezone_name]);
        } catch (PDOException $e) {
            // Handle duplicates or errors (due to UNIQUE constraint)
            echo "Skipping $iata_code ($timezone_name): " . $e->getMessage() . "\n";
        }
    }

    fclose($file);
    echo "Import completed.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
