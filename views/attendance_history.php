<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">Attendance History</h4>
        <a href="index.php?page=student_dashboard" class="btn btn-sm btn-outline-primary">Back to Dashboard</a>
    </div>
    <div class="card-body">
        <?php
        $student = new Student($db);
        $student->id = $_SESSION['user_id'];
        $stmt = $student->getAttendanceHistory();

        if ($stmt->rowCount() > 0):
        ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo date('M j, Y', strtotime($row['time_in'])); ?></td>
                                <td><?php echo date('g:i A', strtotime($row['time_in'])); ?></td>
                                <td><?php echo $row['time_out'] ? date('g:i A', strtotime($row['time_out'])) : 'N/A'; ?></td>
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
            <div class="alert alert-info">No attendance records found.</div>
        <?php endif; ?>
    </div>
</div>