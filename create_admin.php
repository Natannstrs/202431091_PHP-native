<?php
include 'config/database.php';

// Initialize the connection
$conn = getDBConnection();

$user = "Admin";
$email = "admin@example.com"; // Default email
$pass = password_hash("123", PASSWORD_DEFAULT); // Default password (hashed)
$role = "Admin";

$user = "User";
$email = "user@example.com"; // Default email
$pass = password_hash("123", PASSWORD_DEFAULT); // Default password (hashed)
$role = "User";

try {
    // Check if user exists
    $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check->execute([$user]);
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        // Update existing admin password
        $update = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
        $update->execute([$pass, $user]);
        echo "User 'user' sudah ada. <br>";
        echo "Password berhasil di-reset menjadi: <b>123</b>";
    } else {
        // Insert new admin
        $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user, $email, $pass, $role]);
        echo "Berhasil membuat akun user! <br>";
        echo "Username: <b>user</b> <br>";
        echo "Password: <b>123</b>";
    }
} catch (Exception $e) {
    echo "Gagal: " . $e->getMessage();
}
?>