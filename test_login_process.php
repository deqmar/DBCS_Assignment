<?php
// Enable full error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config.php';

// The specific credentials to test
$test_email = 'adem@gmail.com';
$test_pass_input = '123456'; 

echo "<h2>Diagnostic Report</h2>";

try {
    // 1. Verify Connection and Permissions
    // This query checks if the WebAppUser can actually see the users table
    echo "<b>1. Database Access:</b> ";
    $check_table = $conn->query("SELECT COUNT(*) FROM users");
    echo "Success. Found " . $check_table->fetchColumn() . " total users in dbo.users.<br>";

    // 2. Search for the specific User
    // We use LOWER() to avoid case-sensitivity issues and dbo prefix for schema clarity
    $stmt = $conn->prepare("SELECT * FROM dbo.users WHERE LOWER(email) = LOWER(:email)");
    $stmt->bindParam(':email', $test_email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "<b>2. User Lookup:</b> <span style='color:green;'>SUCCESS</span>. User found.<br>";
        echo "<ul>";
        echo "<li>Stored Email: " . $user['email'] . "</li>";
        echo "<li>Stored Hash: <small>" . $user['password'] . "</small></li>";
        echo "</ul>";

        // 3. Password Verification
        echo "<b>3. Password Match:</b> ";
        
        $is_bcrypt = password_verify($test_pass_input, $user['password']);
        $is_md5 = (md5($test_pass_input) === $user['password']);

        if ($is_bcrypt) {
            echo "<span style='color:green;'>VALID</span> (Matched via Bcrypt).";
        } elseif ($is_md5) {
            echo "<span style='color:green;'>VALID</span> (Matched via MD5 legacy).";
        } else {
            echo "<span style='color:red;'>FAILED</span>. The input '123456' does not match the stored hash.";
        }
    } else {
        echo "<b>2. User Lookup:</b> <span style='color:red;'>FAILED</span>. No user exists with email: " . htmlspecialchars($test_email) . "<br>";
        
        // Extra Debug: List a few users to see the format PHP is receiving
        echo "<br><b>Debug: First 3 emails in database:</b><br>";
        $debug = $conn->query("SELECT TOP 3 email FROM dbo.users");
        while($row = $debug->fetch(PDO::FETCH_ASSOC)) {
            echo "- [" . $row['email'] . "]<br>";
        }
    }

} catch (PDOException $e) {
    echo "<b style='color:red;'>Database Error:</b> " . $e->getMessage();
}
?>