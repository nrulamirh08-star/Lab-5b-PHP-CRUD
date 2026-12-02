<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$message = "";

// Get matric from URL
if (!isset($_GET['matric'])) {
    die("User not found.");
}

$oldMatric = $_GET['matric'];

// Get existing user information
$stmt = $conn->prepare(
    "SELECT matric, name, role FROM users WHERE matric = ?"
);
$stmt->bind_param("s", $oldMatric);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();
$stmt->close();

// Update user information
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $newMatric = trim($_POST['matric'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $role = trim($_POST['role'] ?? '');

    if ($newMatric == "" || $name == "" || $role == "") {
        $message = "Please fill in all fields.";
    } elseif (!in_array($role, ['student', 'lecturer'], true)) {
        $message = "Invalid access level.";
    } else {

        $update = $conn->prepare(
            "UPDATE users SET matric = ?, name = ?, role = ?
             WHERE matric = ?"
        );

        $update->bind_param(
            "ssss",
            $newMatric,
            $name,
            $role,
            $oldMatric
        );

        if ($update->execute()) {
            header("Location: users.php");
            exit;
        } else {
            $message = "Update failed. Matric may already exist.";
        }

        $update->close();
    }

    // Keep submitted values in the form
    $user['matric'] = $newMatric;
    $user['name'] = $name;
    $user['role'] = $role;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 40px;
        }

        .container {
            width: 400px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #2874a6;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message {
            color: red;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Update User</h2>

    <form method="POST">

        <label>Matric:</label>
        <input type="text" name="matric"
               maxlength="10"
               value="<?php echo htmlspecialchars($user['matric']); ?>"
               required>

        <label>Name:</label>
        <input type="text" name="name"
               maxlength="100"
               value="<?php echo htmlspecialchars($user['name']); ?>"
               required>

        <label>Access Level:</label>
        <select name="role" required>
            <option value="student"
                <?php echo $user['role'] == 'student' ? 'selected' : ''; ?>>
                student
            </option>

            <option value="lecturer"
                <?php echo $user['role'] == 'lecturer' ? 'selected' : ''; ?>>
                lecturer
            </option>
        </select>

        <button type="submit">Update</button>

        <a href="users.php">Cancel</a>

    </form>

    <div class="message">
        <?php echo htmlspecialchars($message); ?>
    </div>

</div>

</body>
</html>
