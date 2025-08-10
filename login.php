<?php
include 'db.php';

$id = $_POST['id'];
$password = $_POST['password'];

// Prepared statement to avoid SQL injection
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND password = ?");
$stmt->bind_param("ss", $id, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<h2>✅ Login Successful!</h2>";
    echo "<p>Welcome, " . $user['email'] . "</p>";
    echo "<p>Mobile: " . $user['mobile'] . "</p>";
} else {
    echo "<h2>❌ Invalid ID or Password!</h2>";
    echo "<p><a href='index.html'>Try Again</a></p>";
}

$stmt->close();
$conn->close();
?>



