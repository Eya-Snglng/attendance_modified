<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Student Dashboard</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title">File Attendance</h5>
                                <p class="card-text">Record your attendance for today</p>
                                <form method="POST" action="">
                                    <button type="submit" name="file_attendance" class="btn btn-primary">File Attendance</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title">View History</h5>
                                <p class="card-text">Check your attendance history</p>
                                <a href="index.php?page=attendance_history" class="btn btn-outline-primary">View History</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title">Excuse Letters</h5>
                                <p class="card-text">Submit or view excuse letters</p>
                                <a href="index.php?page=submit_excuse" class="btn btn-success mb-2">Submit Excuse</a>
                                <a href="index.php?page=view_excuses" class="btn btn-outline-success">View My Excuses</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Student Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> <?php echo $student_info['first_name'] . ' ' . $student_info['last_name']; ?></p>
                <p><strong>Course:</strong> <?php echo $student_info['course_name']; ?></p>
                <p><strong>Year Level:</strong> <?php echo $student_info['year_level']; ?></p>
                <p><strong>Username:</strong> <?php echo $_SESSION['username'] ?? ''; ?></p>
            </div>
        </div>
    </div>
</div>