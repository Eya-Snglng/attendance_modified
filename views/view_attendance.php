<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-0">View Attendance by Course and Year Level</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="" class="row g-3 mb-4">
            <input type="hidden" name="page" value="view_attendance">
            <div class="col-md-5">
                <label for="course_filter" class="form-label">Course</label>
                <select class="form-select" id="course_filter" name="course_filter">
                    <option value="">Select Course</option>
                    <?php
                    $course_query = "SELECT * FROM courses ORDER BY name";
                    $course_stmt = $db->prepare($course_query);
                    $course_stmt->execute();

                    while ($course = $course_stmt->fetch(PDO::FETCH_ASSOC)):
                        $selected = (isset($_GET['course_filter']) && $_GET['course_filter'] == $course['id']) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $course['id']; ?>" <?php echo $selected; ?>>
                            <?php echo $course['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label for="year_filter" class="form-label">Year Level</label>
                <select class="form-select" id="year_filter" name="year_filter">
                    <option value="">Select Year Level</option>
                    <option value="1" <?php echo (isset($_GET['year_filter']) && $_GET['year_filter'] == '1') ? 'selected' : ''; ?>>1st Year</option>
                    <option value="2" <?php echo (isset($_GET['year_filter']) && $_GET['year_filter'] == '2') ? 'selected' : ''; ?>>2nd Year</option>
                    <option value="3" <?php echo (isset($_GET['year_filter']) && $_GET['year_filter'] == '3') ? 'selected' : ''; ?>>3rd Year</option>
                    <option value="4" <?php echo (isset($_GET['year_filter']) && $_GET['year_filter'] == '4') ? 'selected' : ''; ?>>4th Year</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>

        <?php
        if (isset($_GET['course_filter']) && isset($_GET['year_filter']) && !empty($_GET['course_filter']) && !empty($_GET['year_filter'])):
            $admin = new Admin($db);
            $stmt = $admin->getAttendanceByCourseAndYear($_GET['course_filter'], $_GET['year_filter']);

            if ($stmt->rowCount() > 0):
        ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                    <td><?php echo $row['course_name']; ?></td>
                                    <td><?php echo date('M j, Y g:i A', strtotime($row['time_in'])); ?></td>
                                    <td><?php echo $row['time_out'] ? date('M j, Y g:i A', strtotime($row['time_out'])) : 'N/A'; ?></td>
                                    <td>
                                        <span class="<?php echo $row['status'] == 'late' ? 'status-late' : 'status-present'; ?>">
                                            <i class="bi bi-<?php echo $row['status'] == 'late' ? 'clock-history' : 'check-circle'; ?>"></i>
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No attendance records found for the selected criteria.</div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">Please select a course and year level to view attendance.</div>
        <?php endif; ?>
    </div>
</div>