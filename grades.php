<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Grades</title>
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
            display: flex;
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
        input[type="text"], input[type="password"], select, button {
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem;
            width: 100%;
        }
        button.bg-ucc-blue {
            background-color: #0a2351;
            color: white;
            font-weight: 600;
            transition: background-color 0.2s ease-in-out;
        }
        button.bg-ucc-blue:hover {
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
    </style>
</head>
<body class="bg-gray-100 h-full">
    <!-- Main Portal Container -->
    <div id="portal-container" class="portal-container">
        <!-- Header -->
        <header class="bg-white p-4 shadow-md flex items-center justify-between">
            <div class="flex items-center">
                <img src="download.jpeg" alt="UCC Logo" class="h-10 w-10">
                <h1 class="text-xl font-bold ml-4">Student Portal</h1>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Dominic Njangnabe</span>
                <img src="https://placehold.co/40x40/0a2351/ffffff?text=DN" alt="User Avatar" class="rounded-full">
            </div>
        </header>
        <!-- Main Content Area -->
        <main class="portal-main">
            <nav class="sidebar">
                <div class="flex-grow">
                    <div class="text-xs font-semibold uppercase text-gray-400 mb-4">Dashboard</div>
                    <a href="dashboard.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i>
                        <span class="sidebar-item-text">Home</span>
                    </a>
                    <div class="text-xs font-semibold uppercase text-gray-400 mb-4 mt-8">My Academics</div>
                    <a href="academics.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'academics.php' ? 'active' : ''; ?>">
                        <i class="fas fa-book"></i>
                        <span class="sidebar-item-text">Course registration</span>
                    </a>
                    <a href="grades.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'grades.php' ? 'active' : ''; ?>">
                        <i class="fas fa-graduation-cap"></i>
                        <span class="sidebar-item-text">Statement of results</span>
                    </a>
                    <a href="profile.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                        <i class="fas fa-user-circle"></i>
                        <span class="sidebar-item-text">Profile</span>
                    </a>
                </div>
                <a href="login.php?logout=true" id="logout-button" class="sidebar-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="sidebar-item-text">Logout</span>
                </a>
            </nav>
            <!-- Main Content Pane -->
            <div class="portal-content">
                <!-- My Grades Content -->
                <div id="grades" class="tab-content active">
                    <div class="card">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-6">My Grades</h2>
                        <h3 class="text-xl font-semibold text-gray-700 mb-4">First Semester</h3>
                        <div class="overflow-x-auto mb-8">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course code</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">course title</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">INF101</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Intro to Computing</td>
                                        <td class="px-6 py-4 whitespace-nowrap">A</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">INF200</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Data structures</td>
                                        <td class="px-6 py-4 whitespace-nowrap">B+</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">INF205</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Discrete Mathematics</td>
                                        <td class="px-6 py-4 whitespace-nowrap">A-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-4">Second Semester</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course code</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course title</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">INF201</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Unix Programming</td>
                                        <td class="px-6 py-4 whitespace-nowrap">A</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">INF101</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Web development</td>
                                        <td class="px-6 py-4 whitespace-nowrap">B</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">INF301</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Networking</td>
                                        <td class="px-6 py-4 whitespace-nowrap">A-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const logoutButton = document.getElementById('logout-button');
            logoutButton.addEventListener('click', () => {
                alert('Logged out');
            });
        });
    </script>
</body>
</html>


