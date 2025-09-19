<?php
session_start();
require_once 'Database.php';
require_once 'Student.php';
require_once 'Admin.php';

$database = new Database();
$db = $database->getConnection();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];

    if ($role == 'student') {
        $student = new Student($db);
        $student->id = $user_id;
        $student_info = $student->getStudentByUserId();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        if ($role == 'student') {
            $student = new Student($db);
            $student->username = $username;
            $student->password = $password;
            $student->first_name = $_POST['first_name'];
            $student->last_name = $_POST['last_name'];
            $student->course_id = $_POST['course_id'];
            $student->year_level = $_POST['year_level'];

            if (!$student->userExists()) {
                if ($student->registerStudent()) {
                    $_SESSION['success'] = "Student registered successfully!";
                    header("Location: index.php?page=login");
                    exit();
                } else {
                    $_SESSION['error'] = "Failed to register student.";
                }
            } else {
                $_SESSION['error'] = "Username already exists.";
            }
        } else if ($role == 'admin') {
            $admin = new Admin($db);
            $admin->username = $username;
            $admin->password = $password;

            if (!$admin->userExists()) {
                if ($admin->registerAdmin()) {
                    $_SESSION['success'] = "Admin registered successfully!";
                    header("Location: index.php?page=login");
                    exit();
                } else {
                    $_SESSION['error'] = "Failed to register admin.";
                }
            } else {
                $_SESSION['error'] = "Username already exists.";
            }
        }
    } else if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = new User($db);
        $user->username = $username;
        $user->password = $password;

        if ($user->login()) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['role'] = $user->role;
            $_SESSION['username'] = $user->username;
            $_SESSION['success'] = "Logged in successfully!";

            if ($user->role == 'student') {
                header("Location: index.php?page=student_dashboard");
            } else {
                header("Location: index.php?page=admin_dashboard");
            }
            exit();
        } else {
            $_SESSION['error'] = "Invalid username or password.";
        }
    } else if (isset($_POST['add_course'])) {
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            $admin = new Admin($db);
            $admin->id = $_SESSION['user_id'];

            if ($admin->addCourse($_POST['course_name'], $_POST['course_code'])) {
                $_SESSION['success'] = "Course added successfully!";
            } else {
                $_SESSION['error'] = "Failed to add course.";
            }
        }
    } else if (isset($_POST['file_attendance'])) {
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'student') {
            $student = new Student($db);
            $student->id = $_SESSION['user_id'];

            if ($student->fileAttendance()) {
                $_SESSION['success'] = "Attendance filed successfully!";
            } else {
                $_SESSION['error'] = "Failed to file attendance.";
            }
        }
    } else if (isset($_POST['update_course'])) {
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            $admin = new Admin($db);
            $admin->id = $_SESSION['user_id'];

            if ($admin->updateCourse($_POST['course_id'], $_POST['course_name'], $_POST['course_code'])) {
                $_SESSION['success'] = "Course updated successfully!";
            } else {
                $_SESSION['error'] = "Failed to update course.";
            }
        }
    } else if (isset($_POST['delete_course'])) {
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            $admin = new Admin($db);
            $admin->id = $_SESSION['user_id'];

            if ($admin->deleteCourse($_POST['course_id'])) {
                $_SESSION['success'] = "Course deleted successfully!";
            } else {
                $_SESSION['error'] = "Failed to delete course. Make sure no students are enrolled in this course.";
            }
        }
    } else if (isset($_POST['submit_excuse'])) {
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'student') {
            $student = new Student($db);
            $student->id = $_SESSION['user_id'];

            if ($student->submitExcuseLetter($_POST['date_of_absence'], $_POST['reason'])) {
                $_SESSION['success'] = "Excuse letter submitted successfully!";
                header("Location: index.php?page=view_excuses");
                exit();
            } else {
                $_SESSION['error'] = "Failed to submit excuse letter.";
            }
        }
    } else if (isset($_POST['approve_excuse'])) {
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            $admin = new Admin($db);
            $admin->id = $_SESSION['user_id'];

            if ($admin->updateExcuseLetterStatus($_POST['letter_id'], 'approved', $_POST['admin_notes'] ?? null)) {
                $_SESSION['success'] = "Excuse letter approved!";
            } else {
                $_SESSION['error'] = "Failed to approve excuse letter.";
            }
        }
    } else if (isset($_POST['reject_excuse'])) {
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            $admin = new Admin($db);
            $admin->id = $_SESSION['user_id'];

            if ($admin->updateExcuseLetterStatus($_POST['letter_id'], 'rejected', $_POST['admin_notes'] ?? null)) {
                $_SESSION['success'] = "Excuse letter rejected!";
            } else {
                $_SESSION['error'] = "Failed to reject excuse letter.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }

        .navbar-brand {
            font-weight: bold;
        }

        .status-late {
            color: #dc3545;
        }

        .status-present {
            color: #198754;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Attendance System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] == 'student'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=student_dashboard">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=attendance_history">Attendance History</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=view_excuses">My Excuse Letters</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=admin_dashboard">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=manage_courses">Manage Courses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=view_attendance">View Attendance</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="index.php?page=manage_excuses">Manage Excuse Letters</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <span class="nav-link">Welcome,
                                <?php
                                if ($_SESSION['role'] == 'student') {
                                    echo $student_info['first_name'] . ' ' . $student_info['last_name'];
                                } else {
                                    echo 'Admin';
                                }
                                ?>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=register">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php
        switch ($page) {
            case 'home':
                include 'views/home.php';
                break;
            case 'register':
                include 'views/register.php';
                break;
            case 'login':
                include 'views/login.php';
                break;
            case 'student_dashboard':
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'student') {
                    include 'views/student_dashboard.php';
                } else {
                    include 'views/access_denied.php';
                }
                break;
            case 'attendance_history':
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'student') {
                    include 'views/attendance_history.php';
                } else {
                    include 'views/access_denied.php';
                }
                break;
            case 'admin_dashboard':
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                    include 'views/admin_dashboard.php';
                } else {
                    include 'views/access_denied.php';
                }
                break;
            case 'manage_courses':
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                    include 'views/manage_courses.php';
                } else {
                    include 'views/access_denied.php';
                }
                break;
            case 'view_attendance':
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                    include 'views/view_attendance.php';
                } else {
                    include 'views/access_denied.php';
                }
                break;
            case 'submit_excuse':
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'student') {
                    include 'views/submit_excuse.php';
                } else {
                    include 'views/access_denied.php';
                }
                break;
            case 'view_excuses':
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'student') {
                    include 'views/view_excuses.php';
                } else {
                    include 'views/access_denied.php';
                }
                break;
            case 'manage_excuses':
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                    include 'views/manage_excuses.php';
                } else {
                    include 'views/access_denied.php';
                }
                break;
            default:
                include 'views/home.php';
                break;
        }
        ?>
    </div>

    <footer class="bg-light text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">Attendance System &copy; <?php echo date('Y'); ?></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>