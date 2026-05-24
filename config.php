<?php
$serverName = 'LAPTOP-2D8SPM6N\MSSQLSERVER01'; // Matches your SSMS exactly
$database = 'NLS_Database';
$uid = 'WebAppUser'; 
$pwd = 'SuperSecretPassword123!'; 

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database");
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   // echo "Connected to MSSQL successfully!"; 
} catch (PDOException $e) {
    die("True Error: " . $e->getMessage());
}
?>