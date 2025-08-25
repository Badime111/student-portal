<?php
include('Data/user.php');

?>

<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        body, html {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: linear-gradient(to right, #0a2351, #0077c9);
        }
        .portal-container {
            height: 100vh;
            display: none;
            flex-direction: column;
        }
        .portal-container.logged-in {
            display: flex;
        }
        .portal-main {
            display: flex;
            flex: 1;
            overflow: hidden;
        }
        .sidebar {
            width: 280px;
            background-color: #0a2351;
            color: #e2e8f0;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            border-top-right-radius: 1rem;
            border-bottom-right-radius: 1rem;
        }
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out;
            margin-bottom: 0.5rem;
        }
        .sidebar-item:hover,
        .sidebar-item.active {
            background-color: #1a3a6b;
        }
        .sidebar-item-text {
            margin-left: 0.75rem;
            font-weight: 500;
        }
        .portal-content {
            flex-grow: 1;
            padding: 2rem;
            background-color: #f7fafc;
            border-radius: 1rem;
            margin: 1rem;
            overflow-y: auto;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .card {
            background-color: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        input[type="text"], input[type="password"], select, input[type="submit"] {
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem;
            width: 100%;
        }
        .bg-ucc-blue {
            background-color: #0a2351;
            color: white;
            font-weight: 600;
            transition: background-color 0.2s ease-in-out;
        }
        .bg-ucc-blue:hover {
            background-color: #1a3a6b;
        }
        .course-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        .course-table th, .course-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .course-table th {
            font-weight: 600;
            background-color: #f7fafc;
        }
        .button-container {
            text-align: left;
            margin-top: 1rem;
        }
    </style>
</head>
<body class="bg-gray-100 h-full">
    <!-- Login Container (Initially Visible) -->
    <div id="login-container" class="login-container">
        <div class="card w-96">
            <div class="flex justify-center mb-6">
                <img src="download.jpeg" alt="UCC Logo" class="w-24 h-24">
            </div>
            <h2 class="text-2xl font-bold text-center mb-6">Student Login</h2>
            <form id="logins" method="POST" action="login.php" class="space-y-4">
                <div>
                    <label for="student_id" class="block text-gray-700 font-medium mb-1">Student ID</label>
                    <input type="text" id="student_id" name="student_id" placeholder="eg. PS/ITC/22/0043" value="<?php echo htmlspecialchars($student_id); ?>" required>
                </div>
                <div>
                    <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                    <input type="password" id="password" name="password" placeholder="eg. G7m$kP!v9QzL3tW" value="<?php echo htmlspecialchars($password); ?>" required>
                </div>
                <div>
                    <a href="#" id="forgot-password" class="text-blue-600 hover:underline text-sm">Forgotten Password?</a>
                </div>
                <div class="button-container">
                    <input class="bg-ucc-blue p-3" type="submit" name="insert" id="submit" value="Login">
                </div>
                <?php if (!empty($message)) { ?>
                    <p class="text-red-500 text-center"><?php echo htmlspecialchars($message); ?></p>
                <?php } ?>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const forgotPasswordLink = document.getElementById('forgot-password');

            // Handle forgotten password link click
            forgotPasswordLink.addEventListener('click', (e) => {
                e.preventDefault();
                // Create a popup for forgotten password instructions
                const messageBox = document.createElement('div');
                messageBox.className = 'fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50';
                messageBox.innerHTML = `
                    <div class="bg-white p-6 rounded-lg shadow-xl text-center">
                        <p class="text-gray-800 mb-4">Please contact the admin at dominic@ucc.edu.gh to reset your password.</p>
                        <button class="bg-ucc-blue p-2 rounded-lg font-semibold w-24">OK</button>
                    </div>
                `;
                document.body.appendChild(messageBox);
                messageBox.querySelector('button').addEventListener('click', () => {
                    document.body.removeChild(messageBox);
                });
            });
        });
    </script>
</body>
</html>


