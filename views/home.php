<div class="jumbotron bg-light p-5 rounded">
    <h1 class="display-4">Welcome to the Attendance System</h1>
    <p class="lead">This system allows students to file their attendance and view their attendance history. Admins can manage courses and view attendance reports.</p>
    <hr class="my-4">
    <?php if (!isset($_SESSION['user_id'])): ?>
        <p>Please login or register to get started.</p>
        <a class="btn btn-primary btn-lg me-2" href="index.php?page=login" role="button">Login</a>
        <a class="btn btn-outline-primary btn-lg" href="index.php?page=register" role="button">Register</a>
    <?php else: ?>
        <p>Welcome back! Use the navigation menu to access your dashboard.</p>
    <?php endif; ?>
</div>