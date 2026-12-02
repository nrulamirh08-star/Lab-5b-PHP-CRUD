<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST['matric'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($matric == "" || $password == "") {
        $error = "Please enter matric and password.";
    } else {

        // Check user in database
        $stmt = $conn->prepare(
            "SELECT matric, password FROM users WHERE matric = ?"
        );

        $stmt->bind_param("s", $matric);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['matric'] = $user['matric'];
                header("Location: users.php");
                exit;

            } else {
                $error = "Invalid username or password, try login again.";
            }

        } else {
            $error = "Invalid username or password, try login again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>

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

        input {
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

        .error {
            color: red;
            margin-top: 15px;
        }

        .register-link {
            margin-top: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>User Login</h2>

    <form method="POST" action="">

        <label>Matric:</label>
        <input type="text" name="matric" maxlength="10" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>

    <?php if ($error != "") { ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <div class="register-link">
        <a href="register.php">Register</a> here if you have not.
    </div>

</div>

</body>
</html>
