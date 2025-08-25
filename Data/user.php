<?php
session_start();
include('connect.php');

$student_id = "";
$password = "";
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['insert'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT password FROM `login` WHERE `student_id` = ?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // Use password_verify for hashed passwords
        if (password_verify($password, $hashed_password)) {
            session_regenerate_id(true); // Prevent session fixation
            $_SESSION['student_id'] = $student_id;
            header('Location: dashboard.php');
            exit();
        } else {
            $message = "Invalid Student ID or password.";
        }
    } else {
        $message = "Invalid Student ID or password.";
    }
    $stmt->close();
}
?>


