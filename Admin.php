<?php
require_once 'User.php';

class Admin extends User
{
    private $course_table = "courses";

    public function __construct($db)
    {
        parent::__construct($db);
        $this->role = "admin";
    }

    public function registerAdmin()
    {
        return parent::register();
    }

    public function addCourse($name, $code)
    {
        $query = "INSERT INTO " . $this->course_table . " SET name=:name, code=:code, created_by=:created_by";
        $stmt = $this->db->prepare($query);

        $name = htmlspecialchars(strip_tags($name));
        $code = htmlspecialchars(strip_tags($code));

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":code", $code);
        $stmt->bindParam(":created_by", $this->id);

        return $stmt->execute();
    }

    public function updateCourse($id, $name, $code)
    {
        $query = "UPDATE " . $this->course_table . " SET name=:name, code=:code WHERE id=:id";
        $stmt = $this->db->prepare($query);

        $name = htmlspecialchars(strip_tags($name));
        $code = htmlspecialchars(strip_tags($code));
        $id = htmlspecialchars(strip_tags($id));

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":code", $code);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function getCourse($id)
    {
        $query = "SELECT * FROM " . $this->course_table . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function deleteCourse($id)
    {
        $check_query = "SELECT COUNT(*) as student_count FROM students WHERE course_id = ?";
        $check_stmt = $this->db->prepare($check_query);
        $check_stmt->bindParam(1, $id);
        $check_stmt->execute();
        $result = $check_stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['student_count'] > 0) {
            return false;
        }

        $query = "DELETE FROM " . $this->course_table . " WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $id);

        return $stmt->execute();
    }

    public function getCourses()
    {
        $query = "SELECT c.*, u.username as created_by_name FROM " . $this->course_table . " c 
                  LEFT JOIN users u ON c.created_by = u.id 
                  ORDER BY c.name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function getAttendanceByCourseAndYear($course_id, $year_level)
    {
        $query = "SELECT a.*, s.first_name, s.last_name, c.name as course_name 
                  FROM attendance a 
                  JOIN students s ON a.student_id = s.id 
                  JOIN courses c ON s.course_id = c.id 
                  WHERE s.course_id = ? AND s.year_level = ? 
                  ORDER BY a.time_in DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(1, $course_id);
        $stmt->bindParam(2, $year_level);
        $stmt->execute();

        return $stmt;
    }

    public function getExcuseLetters($course_filter = null, $status_filter = null)
    {
        $query = "SELECT el.*, 
                         CONCAT(s.first_name, ' ', s.last_name) as student_name,
                         c.name as course_name,
                         c.id as course_id,
                         s.year_level
                  FROM excuse_letters el
                  JOIN students s ON el.student_id = s.id
                  JOIN courses c ON s.course_id = c.id
                  WHERE 1=1";

        $params = [];

        if ($course_filter) {
            $query .= " AND s.course_id = ?";
            $params[] = $course_filter;
        }

        if ($status_filter) {
            $query .= " AND el.status = ?";
            $params[] = $status_filter;
        }

        $query .= " ORDER BY el.created_at DESC";

        $stmt = $this->db->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue(($key + 1), $value);
        }

        $stmt->execute();
        return $stmt;
    }

    public function updateExcuseLetterStatus($letter_id, $status, $admin_notes = null)
    {
        $query = "UPDATE excuse_letters 
                  SET status = :status, 
                      admin_notes = :admin_notes,
                      reviewed_at = NOW(),
                      reviewed_by = :reviewed_by
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        $status = htmlspecialchars(strip_tags($status));
        $admin_notes = htmlspecialchars(strip_tags($admin_notes));

        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":admin_notes", $admin_notes);
        $stmt->bindParam(":reviewed_by", $this->id);
        $stmt->bindParam(":id", $letter_id);

        return $stmt->execute();
    }
}
