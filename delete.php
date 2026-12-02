<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Check whether matric is provided
if (!isset($_GET['matric']) || !is_string($_GET['matric'])) {
    header("Location: users.php");
    exit;
}

$matric = trim($_GET['matric']);

if ($matric == "") {
    header("Location: users.php");
    exit;
}

// Delete user using prepared statement
$stmt = $conn->prepare(
    "DELETE FROM users WHERE matric = ?"
);

$stmt->bind_param("s", $matric);

if ($stmt->execute()) {
    header("Location: users.php");
    exit;
} else {
    echo "Unable to delete user.";
}

$stmt->close();
$conn->close();
?>
