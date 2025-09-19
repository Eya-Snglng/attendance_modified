<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">Admin Dashboard</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h5 class="card-title">Courses</h5>
                                <?php
                                $course_count = $db->query("SELECT COUNT(*) FROM courses")->fetchColumn();
                                ?>
                                <h2><?php echo $course_count; ?></h2>
                                <a href="index.php?page=manage_courses" class="btn btn-light btn-sm">Manage Courses</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h5 class="card-title">Students</h5>
                                <?php
                                $student_count = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
                                ?>
                                <h2><?php echo $student_count; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h5 class="card-title">Attendance Records</h5>
                                <?php
                                $attendance_count = $db->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
                                ?>
                                <h2><?php echo $attendance_count; ?></h2>
                                <a href="index.php?page=view_attendance" class="btn btn-light btn-sm">View Attendance</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body text-center">
                                <h5 class="card-title">Today's Attendance</h5>
                                <?php
                                $today = date('Y-m-d');
                                $today_count = $db->query("SELECT COUNT(*) FROM attendance WHERE DATE(time_in) = '$today'")->fetchColumn();
                                ?>
                                <h2><?php echo $today_count; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="index.php?page=manage_courses" class="btn btn-primary">Manage Courses</a>
                                    <a href="index.php?page=view_attendance" class="btn btn-outline-primary">View Attendance Reports</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $recent_query = "SELECT a.time_in, s.first_name, s.last_name, c.name as course_name 
                                                FROM attendance a 
                                                JOIN students s ON a.student_id = s.id 
                                                JOIN courses c ON s.course_id = c.id 
                                                ORDER BY a.time_in DESC LIMIT 5";
                                $recent_stmt = $db->prepare($recent_query);
                                $recent_stmt->execute();

                                if ($recent_stmt->rowCount() > 0):
                                ?>
                                    <ul class="list-group list-group-flush">
                                        <?php while ($activity = $recent_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                            <li class="list-group-item">
                                                <div class="d-flex justify-content-between">
                                                    <span>
                                                        <?php echo $activity['first_name'] . ' ' . $activity['last_name']; ?>
                                                        <small class="text-muted">(<?php echo $activity['course_name']; ?>)</small>
                                                    </span>
                                                    <small class="text-muted"><?php echo date('h:i A', strtotime($activity['time_in'])); ?></small>
                                                </div>
                                            </li>
                                        <?php endwhile; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No recent activity</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>