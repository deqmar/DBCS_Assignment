<?php
$serverName = 'KPMF16NB0408\MSSQLSERVER01'; 
$database = 'NLS_Database';
$uid = 'WebAppUser'; 
$pwd = 'SuperSecretPassword123!'; 

try {
    // PASS $uid AND $pwd AS SEPARATE ARGUMENTS HERE:
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", $uid, $pwd);
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully!"; 
} catch (PDOException $e) {
    die("True Error: " . $e->getMessage());
}
?>