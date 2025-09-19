<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-0">Submit Excuse Letter</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="date_of_absence" class="form-label">Date of Absence</label>
                <input type="date" class="form-control" id="date_of_absence" name="date_of_absence"
                    max="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="mb-3">
                <label for="reason" class="form-label">Reason for Absence</label>
                <textarea class="form-control" id="reason" name="reason" rows="4"
                    placeholder="Please explain the reason for your absence..." required></textarea>
            </div>

            <button type="submit" name="submit_excuse" class="btn btn-primary">Submit Excuse Letter</button>
            <a href="index.php?page=view_excuses" class="btn btn-outline-secondary">View My Submissions</a>
        </form>
    </div>
</div>