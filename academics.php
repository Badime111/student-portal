<?php
include('Data/register.php');
?>

<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Course Registration</title>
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
        .portal-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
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
            color: #e2e8f0;
            text-decoration: none;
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
    <div id="portal-container" class="portal-container">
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
            <div class="portal-content">
                <div class="card">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Course Registration</h2>
                    <form id="course-registration-form" method="POST" action="academics.php" class="space-y-4">
                        <div>
                            <label for="major-select" class="block text-gray-700 font-medium mb-1">Select Major</label>
                            <select id="major-select" name="major-select" required>
                                <option value="" disabled <?php echo empty($major) ? 'selected' : ''; ?>>-- Select your major --</option>
                                <option value="cs" <?php echo $major == 'cs' ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="bio" <?php echo $major == 'bio' ? 'selected' : ''; ?>>Biology</option>
                                <option value="eng" <?php echo $major == 'eng' ? 'selected' : ''; ?>>English Literature</option>
                                <option value="it" <?php echo $major == 'it' ? 'selected' : ''; ?>>Information Technology</option>
                            </select>
                        </div>
                        <div id="courses-section" class="<?php echo empty($major) ? 'hidden' : ''; ?>">
                            <label class="block text-gray-700 font-medium mb-2">Select Courses</label>
                            <table id="course-table" class="course-table">
                                <thead>
                                    <tr>
                                        <th>Select</th>
                                        <th>Course Code</th>
                                        <th>Title</th>
                                        <th>Credit Hours</th>
                                    </tr>
                                </thead>
                                <tbody id="course-options">
                                    <?php foreach ($courses as $course): ?>
                                        <tr>
                                            <td class="p-2">
                                                <input type="checkbox" id="<?php echo htmlspecialchars($course['course_code']); ?>" 
                                                       name="courses[]" value="<?php echo htmlspecialchars($course['course_code']); ?>" 
                                                       data-credits="<?php echo htmlspecialchars($course['credit_hours']); ?>" 
                                                       data-name="<?php echo htmlspecialchars($course['course_title']); ?>" 
                                                       data-code="<?php echo htmlspecialchars($course['course_code']); ?>" 
                                                       class="rounded text-blue-600 focus:ring-blue-500">
                                            </td>
                                            <td class="p-2"><?php echo htmlspecialchars($course['course_code']); ?></td>
                                            <td class="p-2"><?php echo htmlspecialchars($course['course_title']); ?></td>
                                            <td class="p-2"><?php echo htmlspecialchars($course['credit_hours']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <div class="mt-4 font-semibold text-lg text-right">
                                Total Credit Hours: <span id="total-credits">0</span>
                            </div>
                        </div>
                        <div class="button-container">
                            <input type="submit" class="bg-ucc-blue p-3" value="Register Courses">
                        </div>
                    </form>
                    <?php if (!empty($message)): ?>
                        <p class="<?php echo strpos($message, 'successfully') !== false ? 'text-green-500' : 'text-red-500'; ?> text-center mt-4">
                            <?php echo nl2br(htmlspecialchars($message)); ?>
                        </p>
                    <?php endif; ?>
                    <h3 class="text-xl font-semibold text-gray-700 mt-8 mb-4">Registered Courses</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Code</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Title</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Credit Hours</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if (empty($registered_courses)): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap" colspan="3">No courses registered.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($registered_courses as $course): ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($course['course_code']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($course['course_title']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo htmlspecialchars($course['credit_hours']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const majorSelect = document.getElementById('major-select');
            const coursesSection = document.getElementById('courses-section');
            const totalCreditsDisplay = document.getElementById('total-credits');

            function updateTotalCredits() {
                const checkboxes = document.querySelectorAll('input[name="courses[]"]:checked');
                let totalCredits = 0;
                checkboxes.forEach(checkbox => {
                    totalCredits += parseInt(checkbox.dataset.credits, 10);
                });
                totalCreditsDisplay.textContent = totalCredits;
            }

            majorSelect.addEventListener('change', () => {
                if (majorSelect.value) {
                    document.getElementById('course-registration-form').submit();
                } else {
                    coursesSection.classList.add('hidden');
                }
            });

            const checkboxes = document.querySelectorAll('input[name="courses[]"]');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateTotalCredits);
            });
            updateTotalCredits();
        });
    </script>
</body>
</html>


