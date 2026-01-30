<?php

class Job extends Model
{

    protected $table = "jobs";


    public function getAllJobs()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getJobById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_assoc();
    }

    //add jobs  
    public function addJobs($company, $role, $appliedDate, $hrEmail, $followUpDays)
    {

        $user_id = $_SESSION['user_id'];
        $followUpDate = date('Y-m-d', strtotime("+$followUpDays days", strtotime($appliedDate)));
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (user_id, company_name, job_role, applied_date, hr_email, follow_up_days, follow_up_date, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Applied', NOW())
        ");
        $stmt->bind_param("isssssi", $user_id, $company, $role, $appliedDate, $hrEmail, $followUpDays, $followUpDate);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Add job with specific status
    public function addJobsWithStatus($company, $role, $appliedDate, $hrEmail, $followUpDays, $status)
    {
        $user_id = $_SESSION['user_id'];
        $followUpDate = date('Y-m-d', strtotime("+$followUpDays days", strtotime($appliedDate)));

        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (user_id, company_name, job_role, applied_date, hr_email, follow_up_days, follow_up_date, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->bind_param("isssssss", $user_id, $company, $role, $appliedDate, $hrEmail, $followUpDays, $followUpDate, $status);
        $result = $stmt->execute();

        if ($result) {
            $jobId = $this->db->insert_id;
            $stmt->close();
            return $jobId;
        }
        $stmt->close();
        return false;
    }

    public function editJob($id, $company, $role, $appliedDate, $hrEmail, $followUpDays, $status)
    {
        $followUpDate = date('Y-m-d', strtotime("+$followUpDays days", strtotime($appliedDate)));
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET company_name = ?, job_role = ?, applied_date = ?, hr_email = ?, follow_up_days = ?, follow_up_date = ?, status = ? 
            WHERE id = ?
        ");
        $stmt->bind_param("ssssissi", $company, $role, $appliedDate, $hrEmail, $followUpDays, $followUpDate, $status, $id);
        return $stmt->execute();
    }

    public function deleteJob($id)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Count all jobs
    public function countJobs()
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = " . $_SESSION['user_id'];
        $result = $this->db->query($query);
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    // Count jobs by status
    public function countJobsByStatus($status)
    {
        // Use prepared statements to prevent SQL injection
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE status = ? and user_id = ?");
        $stmt->bind_param("si", $status, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }

    // Get jobs by status
    public function getJobsByStatus($status)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE status = ? AND user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("si", $status, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Count follow-ups for today or earlier with Applied/Interview Scheduled status
    public function countFollowUps()
    {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total 
            FROM {$this->table} 
            WHERE follow_up_date <= ? 
            AND status IN ('Applied', 'Interview Scheduled') AND user_id = ?
        ");
        $stmt->bind_param("si", $today, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }

    // Get all follow-ups for today or earlier with Applied/Interview Scheduled status
    public function getFollowUps()
    {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("
            SELECT * 
            FROM {$this->table} 
            WHERE follow_up_date <= ? 
            AND status IN ('Applied', 'Interview Scheduled')
            AND user_id = ?
            ORDER BY follow_up_date ASC
        ");
        $stmt->bind_param("si", $today, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get jobs created in the last 30 days, grouped by day
    public function jobsLast30Days()
    {
        $query = "
            SELECT DATE(created_at) as date, COUNT(*) as count 
            FROM {$this->table} 
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            AND user_id = " . $_SESSION['user_id'] . "
            GROUP BY DATE(created_at)
            ORDER BY DATE(created_at) ASC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get overview statistics
    public function getOverviewStats()
    {
        $stats = [];

        $stats['total'] = $this->countJobs();

        $stats['selected'] = $this->countJobsByStatus('Selected');
        $stats['rejected'] = $this->countJobsByStatus('Rejected');
        $stats['applied'] = $this->countJobsByStatus('Applied');
        $stats['interview'] = $this->countJobsByStatus('Interview Scheduled');
        $stats['followups'] = $this->countFollowUps();
        $stats['success_rate'] = $stats['total'] > 0 ? round(($stats['selected'] / $stats['total']) * 100, 2) : 0;

        return $stats;
    }

    // Get monthly statistics
    public function getMonthlyStats()
    {
        $query = "
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as total_applications,
                SUM(CASE WHEN status = 'Selected' THEN 1 ELSE 0 END) as selected,
                SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = 'Applied' THEN 1 ELSE 0 END) as applied,
                SUM(CASE WHEN status = 'Interview Scheduled' THEN 1 ELSE 0 END) as interview
            FROM {$this->table}
            WHERE user_id = " . $_SESSION['user_id'] . "
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month DESC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get statistics by status
    public function getStatisticsByStatus()
    {
        $query = "
            SELECT 
                status,
                COUNT(*) as count
            FROM {$this->table}
            WHERE user_id = " . $_SESSION['user_id'] . "
            GROUP BY status
            ORDER BY count DESC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get job with interview details
    public function getJobWithInterview($id)
    {
        $stmt = $this->db->prepare("
            SELECT j.*, i.interview_datetime, i.reminder_sent_day, i.reminder_sent_hour
            FROM {$this->table} j
            LEFT JOIN interviews i ON j.id = i.job_id
            WHERE j.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result->fetch_assoc();
    }

    // Update job status
    public function updateJobStatus($id, $status)
    {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET status = ? 
            WHERE id = ?
        ");
        $stmt->bind_param("si", $status, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
