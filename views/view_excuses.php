<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">My Excuse Letters</h4>
        <a href="index.php?page=submit_excuse" class="btn btn-sm btn-primary">Submit New Excuse</a>
    </div>
    <div class="card-body">
        <?php
        $student = new Student($db);
        $student->id = $_SESSION['user_id'];
        $stmt = $student->getExcuseLetters();

        if ($stmt->rowCount() > 0):
        ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date of Absence</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Submitted On</th>
                            <th>Admin Response</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo date('M j, Y', strtotime($row['date_of_absence'])); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($row['reason'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php
                                                            echo $row['status'] == 'approved' ? 'success' : ($row['status'] == 'rejected' ? 'danger' : 'warning'); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></td>
                                <td><?php echo $row['admin_notes'] ? nl2br(htmlspecialchars($row['admin_notes'])) : '--'; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                No excuse letters submitted yet.
                <a href="index.php?page=submit_excuse" class="alert-link">Submit your first excuse letter</a>.
            </div>
        <?php endif; ?>
    </div>
</div>