<?php
require_once 'User.php';

class Student extends User
{
    private $student_table = "students";
    public $first_name;
    public $last_name;
    public $course_id;
    public $year_level;

    public function __construct($db)
    {
        parent::__construct($db);
        $this->role = "student";
    }

    public function registerStudent()
    {
        if (parent::register()) {
            $query = "INSERT INTO " . $this->student_table . " SET user_id=:user_id, first_name=:first_name, last_name=:last_name, course_id=:course_id, year_level=:year_level";
            $stmt = $this->db->prepare($query);

            $this->first_name = htmlspecialchars(strip_tags($this->first_name));
            $this->last_name = htmlspecialchars(strip_tags($this->last_name));
            $this->course_id = htmlspecialchars(strip_tags($this->course_id));
            $this->year_level = htmlspecialchars(strip_tags($this->year_level));

            $stmt->bindParam(":user_id", $this->id);
            $stmt->bindParam(":first_name", $this->first_name);
            $stmt->bindParam(":last_name", $this->last_name);
            $stmt->bindParam(":course_id", $this->course_id);
            $stmt->bindParam(":year_level", $this->year_level);

            if ($stmt->execute()) {
                return true;
            }
        }
        return false;
    }

    public function getStudentByUserId()
    {
        $query = "SELECT s.*, c.name as course_name FROM " . $this->student_table . " s 
                  LEFT JOIN courses c ON s.course_id = c.id 
                  WHERE s.user_id = ? LIMIT 0,1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->course_id = $row['course_id'];
            $this->year_level = $row['year_level'];
            return $row;
        }
        return false;
    }

    public function fileAttendance()
    {
        $current_time = date('Y-m-d H:i:s');
        $late_threshold = date('Y-m-d') . ' 08:30:00'; // Consider late after 8:30 AM

        $status = ($current_time > $late_threshold) ? 'late' : 'present';

        $query = "INSERT INTO attendance SET student_id=:student_id, time_in=:time_in, status=:status";
        $stmt = $this->db->prepare($query);

        $student_info = $this->getStudentByUserId();
        $stmt->bindParam(":student_id", $student_info['id']);
        $stmt->bindParam(":time_in", $current_time);
        $stmt->bindParam(":status", $status);

        return $stmt->execute();
    }

    public function getAttendanceHistory()
    {
        $student_info = $this->getStudentByUserId();

        $query = "SELECT * FROM attendance WHERE student_id = ? ORDER BY time_in DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $student_info['id']);
        $stmt->execute();

        return $stmt;
    }

    public function submitExcuseLetter($date_of_absence, $reason)
    {
        $query = "INSERT INTO excuse_letters SET student_id=:student_id, date_of_absence=:date_of_absence, reason=:reason";
        $stmt = $this->db->prepare($query);

        $student_info = $this->getStudentByUserId();
        $date_of_absence = htmlspecialchars(strip_tags($date_of_absence));
        $reason = htmlspecialchars(strip_tags($reason));

        $stmt->bindParam(":student_id", $student_info['id']);
        $stmt->bindParam(":date_of_absence", $date_of_absence);
        $stmt->bindParam(":reason", $reason);

        return $stmt->execute();
    }

    public function getExcuseLetters()
    {
        $student_info = $this->getStudentByUserId();

        $query = "SELECT el.*, 
                         CONCAT(s.first_name, ' ', s.last_name) as student_name,
                         c.name as course_name
                  FROM excuse_letters el
                  JOIN students s ON el.student_id = s.id
                  JOIN courses c ON s.course_id = c.id
                  WHERE el.student_id = ? 
                  ORDER BY el.created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $student_info['id']);
        $stmt->execute();

        return $stmt;
    }
}
