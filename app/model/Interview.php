<?php 

class Interview extends Model {

    protected $table = "interviews";

    // Get all interviews for logged-in user
    public function getAllInterviews() {
        $user_id = $_SESSION['user_id'];
        $query = "
            SELECT i.*, j.company_name, j.job_role, j.applied_date
            FROM {$this->table} i
            JOIN jobs j ON i.job_id = j.id
            WHERE j.user_id = ?
            ORDER BY i.interview_datetime DESC
        ";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get interview by ID
    public function getInterviewById($id) {
        $stmt = $this->db->prepare("
            SELECT i.*, j.company_name, j.job_role, j.applied_date
            FROM {$this->table} i
            JOIN jobs j ON i.job_id = j.id
            WHERE i.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_assoc();
    }

    // Get interviews for a specific job
    public function getInterviewsByJobId($job_id) {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE job_id = ?
            ORDER BY interview_datetime DESC
        ");
        $stmt->bind_param("i", $job_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Create interview
    public function addInterview($job_id, $interview_datetime) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (job_id, interview_datetime, reminder_sent_day, reminder_sent_hour, created_at)
            VALUES (?, ?, 0, 0, NOW())
        ");
        $stmt->bind_param("is", $job_id, $interview_datetime);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Update interview
    public function updateInterview($id, $interview_datetime) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET interview_datetime = ?
            WHERE id = ?
        ");
        $stmt->bind_param("si", $interview_datetime, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Delete interview
    public function deleteInterview($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Update reminder status (day)
    public function updateReminderSentDay($id) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET reminder_sent_day = 1
            WHERE id = ?
        ");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Update reminder status (hour)
    public function updateReminderSentHour($id) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET reminder_sent_hour = 1
            WHERE id = ?
        ");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Get upcoming interviews (next 7 days)
    public function getUpcomingInterviews() {
        $user_id = $_SESSION['user_id'];
        $today = date('Y-m-d');
        $nextWeek = date('Y-m-d', strtotime('+7 days'));
        
        $query = "
            SELECT i.*, j.company_name, j.job_role, j.applied_date
            FROM {$this->table} i
            JOIN jobs j ON i.job_id = j.id
            WHERE j.user_id = ? AND DATE(i.interview_datetime) BETWEEN ? AND ?
            ORDER BY i.interview_datetime ASC
        ";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iss", $user_id, $today, $nextWeek);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Count total interviews
    public function countInterviews() {
        $user_id = $_SESSION['user_id'];
        $query = "
            SELECT COUNT(*) as total
            FROM {$this->table} i
            JOIN jobs j ON i.job_id = j.id
            WHERE j.user_id = ?
        ";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }

    // Get interviews scheduled for today
    public function getInterviewsForToday() {
        $user_id = $_SESSION['user_id'];
        $today = date('Y-m-d');
        
        $query = "
            SELECT i.*, j.company_name, j.job_role
            FROM {$this->table} i
            JOIN jobs j ON i.job_id = j.id
            WHERE j.user_id = ? AND DATE(i.interview_datetime) = ?
            ORDER BY i.interview_datetime ASC
        ";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("is", $user_id, $today);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_all(MYSQLI_ASSOC);
    }


   
    
}
