<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Register</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="role" class="form-label">I am a:</label>
                        <select class="form-select" id="role" name="role" required onchange="toggleStudentFields()">
                            <option value="">Select Role</option>
                            <option value="student" <?php echo isset($_POST['role']) && $_POST['role'] == 'student' ? 'selected' : ''; ?>>Student</option>
                            <option value="admin" <?php echo isset($_POST['role']) && $_POST['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required
                            value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div id="student-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="course_id" class="form-label">Course</label>
                                    <?php
                                    $course_query = "SELECT * FROM courses ORDER BY name";
                                    $course_stmt = $db->prepare($course_query);
                                    $course_stmt->execute();
                                    ?>
                                    <select class="form-select" id="course_id" name="course_id">
                                        <option value="">Select Course</option>
                                        <?php while ($course = $course_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                            <option value="<?php echo $course['id']; ?>"
                                                <?php echo (isset($_POST['course_id']) && $_POST['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                                                <?php echo $course['name']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="year_level" class="form-label">Year Level</label>
                                    <select class="form-select" id="year_level" name="year_level">
                                        <option value="">Select Year Level</option>
                                        <option value="1" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == '1') ? 'selected' : ''; ?>>1st Year</option>
                                        <option value="2" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == '2') ? 'selected' : ''; ?>>2nd Year</option>
                                        <option value="3" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == '3') ? 'selected' : ''; ?>>3rd Year</option>
                                        <option value="4" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == '4') ? 'selected' : ''; ?>>4th Year</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" name="register" class="btn btn-primary">Register</button>
                        <a href="index.php?page=login" class="btn btn-link">Already have an account? Login here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Function to toggle student fields based on role selection
    function toggleStudentFields() {
        var roleSelect = document.getElementById('role');
        var studentFields = document.getElementById('student-fields');

        if (roleSelect.value === 'student') {
            studentFields.style.display = 'block';
            // Make student fields required
            document.getElementById('first_name').setAttribute('required', '');
            document.getElementById('last_name').setAttribute('required', '');
            document.getElementById('course_id').setAttribute('required', '');
            document.getElementById('year_level').setAttribute('required', '');
        } else {
            studentFields.style.display = 'none';
            // Remove required attribute from student fields
            document.getElementById('first_name').removeAttribute('required');
            document.getElementById('last_name').removeAttribute('required');
            document.getElementById('course_id').removeAttribute('required');
            document.getElementById('year_level').removeAttribute('required');
        }
    }

    // Call the function on page load to set initial state
    document.addEventListener('DOMContentLoaded', function() {
        toggleStudentFields();
    });
</script>