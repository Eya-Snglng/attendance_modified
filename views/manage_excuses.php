<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-0">Manage Excuse Letters</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="" class="row g-3 mb-4">
            <input type="hidden" name="page" value="manage_excuses">
            <div class="col-md-4">
                <label for="course_filter" class="form-label">Course</label>
                <select class="form-select" id="course_filter" name="course_filter">
                    <option value="">All Courses</option>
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
            <div class="col-md-4">
                <label for="status_filter" class="form-label">Status</label>
                <select class="form-select" id="status_filter" name="status_filter">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="approved" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'approved') ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="index.php?page=manage_excuses" class="btn btn-outline-secondary ms-2">Clear</a>
            </div>
        </form>

        <?php
        $course_filter = isset($_GET['course_filter']) ? $_GET['course_filter'] : null;
        $status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : null;

        $admin = new Admin($db);
        $stmt = $admin->getExcuseLetters($course_filter, $status_filter);

        if ($stmt->rowCount() > 0):
        ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Date of Absence</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['student_name']; ?></td>
                                <td><?php echo $row['course_name']; ?></td>
                                <td><?php echo date('M j, Y', strtotime($row['date_of_absence'])); ?></td>
                                <td><?php echo nl2br(htmlspecialchars(substr($row['reason'], 0, 100))); ?><?php echo strlen($row['reason']) > 100 ? '...' : ''; ?></td>
                                <td>
                                    <span class="badge bg-<?php
                                                            echo $row['status'] == 'approved' ? 'success' : ($row['status'] == 'rejected' ? 'danger' : 'warning'); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $row['id']; ?>">
                                            View
                                        </button>
                                        <?php if ($row['status'] == 'pending'): ?>
                                            <form method="POST" action="" class="d-inline">
                                                <input type="hidden" name="letter_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" name="approve_excuse" class="btn btn-sm btn-outline-success">Approve</button>
                                            </form>
                                            <form method="POST" action="" class="d-inline">
                                                <input type="hidden" name="letter_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" name="reject_excuse" class="btn btn-sm btn-outline-danger">Reject</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Modal -->
                                    <div class="modal fade" id="viewModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Excuse Letter Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Student:</strong> <?php echo $row['student_name']; ?></p>
                                                    <p><strong>Course:</strong> <?php echo $row['course_name']; ?></p>
                                                    <p><strong>Date of Absence:</strong> <?php echo date('M j, Y', strtotime($row['date_of_absence'])); ?></p>
                                                    <p><strong>Reason:</strong></p>
                                                    <p><?php echo nl2br(htmlspecialchars($row['reason'])); ?></p>
                                                    <?php if ($row['admin_notes']): ?>
                                                        <p><strong>Admin Response:</strong></p>
                                                        <p><?php echo nl2br(htmlspecialchars($row['admin_notes'])); ?></p>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No excuse letters found matching the criteria.</div>
        <?php endif; ?>
    </div>
</div>