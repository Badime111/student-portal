<?php
session_start();
include('connect.php');

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $password = $_POST['password'];

    if ($student_id === "" || $password === "") {
        $message = "<span style='color:red;'>Student ID and password are required.</span>";
    } else {
        // Hash the password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO `login` (`student_id`, `password`) VALUES (?, ?)");
        $stmt->bind_param("ss", $student_id, $hashed_password);

        if ($stmt->execute()) {
            $message = "<span style='color:green;'>User created successfully!</span>";
        } else {
            $message = "<span style='color:red;'>Error: " . htmlspecialchars($stmt->error) . "</span>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create User</title>
    <style>
        body { 
            font-family: Arial, 
            sans-serif; background: #f3f4f6; }
        .container { 
            max-width: 400px; 
            margin: 60px auto; 
            background: #fff; 
            padding: 2rem; 
            border-radius: 1rem; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);}
        h2 { 
            text-align: center; 
            margin-bottom: 1.5rem; }
        label { 
            display: block; 
            margin-bottom: 0.5rem; 
            font-weight: 600; }
        input[type="text"], 
        input[type="password"] { 
            width: 100%; 
            padding: 0.75rem;
            margin-bottom: 1rem; 
            border-radius: 0.5rem; 
            border: 1px solid #e2e8f0; }
        input[type="submit"] { 
            background: #0a2351; 
            color: #fff; 
            font-weight: 600; 
            border: none; 
            border-radius: 0.5rem;
            padding: 0.75rem; cursor: pointer; }
        input[type="submit"]:hover { 
            background: #1a3a6b; }
        .message { 
            text-align: center; margin-bottom: 1rem; }
    </style>
    
</head>
<body>
    <div class="container">
        <h2>Create New User</h2>
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="student_id">Student ID</label>
            <input type="text" name="student_id" id="student_id" required>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
            <input type="submit" value="Create User">






            