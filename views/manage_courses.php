<div class="row">
    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0"><?php echo isset($_GET['edit_course']) ? 'Edit Course' : 'Add New Course'; ?></h4>
            </div>
            <div class="card-body">
                <?php
                $course_data = [];
                if (isset($_GET['edit_course'])) {
                    $admin = new Admin($db);
                    $course_data = $admin->getCourse($_GET['edit_course']);
                }
                ?>
                <form method="POST" action="">
                    <?php if (isset($_GET['edit_course'])): ?>
                        <input type="hidden" name="course_id" value="<?php echo $_GET['edit_course']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="course_name" class="form-label">Course Name</label>
                        <input type="text" class="form-control" id="course_name" name="course_name" required
                            value="<?php echo isset($course_data['name']) ? htmlspecialchars($course_data['name']) : ''; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="course_code" class="form-label">Course Code</label>
                        <input type="text" class="form-control" id="course_code" name="course_code" required
                            value="<?php echo isset($course_data['code']) ? htmlspecialchars($course_data['code']) : ''; ?>">
                    </div>

                    <div class="d-flex">
                        <?php if (isset($_GET['edit_course'])): ?>
                            <button type="submit" name="update_course" class="btn btn-primary me-2">Update Course</button>
                            <a href="index.php?page=manage_courses" class="btn btn-outline-secondary">Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Existing Courses</h4>
            </div>
            <div class="card-body">
                <?php
                $admin = new Admin($db);
                $stmt = $admin->getCourses();

                if ($stmt->rowCount() > 0):
                ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Created By</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td><?php echo $row['code']; ?></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['created_by_name']; ?></td>
                                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="index.php?page=manage_courses&edit_course=<?php echo $row['id']; ?>"
                                                    class="btn btn-sm btn-outline-primary">Edit</a>
                                                <form method="POST" action="" class="d-inline">
                                                    <input type="hidden" name="course_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" name="delete_course" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Are you sure you want to delete this course? This action cannot be undone.');">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">No courses found.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>