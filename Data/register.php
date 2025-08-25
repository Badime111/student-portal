<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

include('connect.php');

$message = "";

// Handle course registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['courses'])) {
    $student_id = $_SESSION['student_id'];
    $selected_courses = $_POST['courses'];
    $success_count = 0;
    $error_messages = [];

    foreach ($selected_courses as $course_code) {
        $stmt = $conn->prepare("INSERT INTO `registration` (`student_id`, `course_code`) VALUES (?, ?)");
        $stmt->bind_param("ss", $student_id, $course_code);
        try {
            if ($stmt->execute()) {
                $success_count++;
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $error_messages[] = "You are already registered for course $course_code.";
            } else {
                $error_messages[] = "Error registering course $course_code: " . $e->getMessage();
            }
        }
        $stmt->close();
    }

    if ($success_count > 0) {
        $message = "$success_count course(s) registered successfully!";
    }
    if (!empty($error_messages)) {
        $message .= !empty($message) ? "<br>" : "";
        $message .= implode("<br>", $error_messages);
    }
}

// Fetch available courses for the selected major
$major = isset($_POST['major-select']) ? $_POST['major-select'] : '';
$courses = [];
if ($major) {
    $stmt = $conn->prepare("SELECT `course_code`, `course_title`, `credit_hours` FROM `courses` WHERE `major` = ?");
    $stmt->bind_param("s", $major);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    $stmt->close();
}

// Fetch registered courses for the student
$student_id_escaped = mysqli_real_escape_string($conn, $_SESSION['student_id']);
$registered_query = "
    SELECT c.`course_code`, c.`course_title`, c.`credit_hours`
    FROM `registration` r
    JOIN `courses` c ON r.`course_code` = c.`course_code`
    WHERE r.`student_id` = '$student_id_escaped'";
$registered_result = mysqli_query($conn, $registered_query);
$registered_courses = [];
if ($registered_result) {
    while ($row = mysqli_fetch_assoc($registered_result)) {
        $registered_courses[] = $row;
    }
}
?>

