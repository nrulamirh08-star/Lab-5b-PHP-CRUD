
<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($matric == "" || $name == "" || $password == "" || $role == "") {
        $message = "Please fill in all fields.";
    } else {

        // Check whether matric already exists
        $check = $conn->prepare("SELECT matric FROM users WHERE matric = ?");
        $check->bind_param("s", $matric);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Matric number already exists.";
        } else {

            // Hash password before storing
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user data
            $stmt = $conn->prepare(
                "INSERT INTO users (matric, name, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param("ssss", $matric, $name, $hashedPassword, $role);

            if ($stmt->execute()) {
                $message = "Registration successful!";
            } else {
                $message = "Registration failed.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 40px;
        }

        .container {
            background: white;
            width: 400px;
            margin: auto;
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
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background: #2874a6;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message {
            text-align: center;
            margin-top: 15px;
            color: green;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>User Registration</h2>

    <form method="POST" action="">

        <label>Matric Number:</label>
        <input type="text" name="matric" maxlength="10" required>

        <label>Name:</label>
        <input type="text" name="name" maxlength="100" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="">-- Select Role --</option>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select>

        <button type="submit">Register</button>

    </form>
    <p style="text-align: center;">
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

    <div class="message">
        <?php echo htmlspecialchars($message); ?>
    </div>

</div>

</body>
</html>
