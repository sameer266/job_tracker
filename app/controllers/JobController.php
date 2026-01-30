<?php

class JobController extends Controller
{


    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');

        $data['jobs'] = $jobModel->getAllJobs();
        $this->view('jobs/list', $data);
    }


    public function add()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $company = $_POST['company'];
            $role = $_POST['role'];
            $hrEmail = $_POST['hr_email'] ?? '';
            $appliedDate = $_POST['applied_date'];
            $followUpDays = $_POST['follow_up_days'];
            $status = $_POST['status'] ?? 'Applied';

            $jobModel = $this->model('Job');
            $jobId = $jobModel->addJobsWithStatus($company, $role, $appliedDate, $hrEmail, $followUpDays, $status);

            // If interview scheduled status and interview datetime provided
            if ($status === 'Interview Scheduled' && !empty($_POST['interview_datetime'])) {
                $interviewModel = $this->model('Interview');
                $interviewModel->addInterview($jobId, $_POST['interview_datetime']);
            }

            header('Location: ' . BASE_URL . '/job/index');
            exit();
        } else {

            $this->view(
                'jobs/add',
                [
                    [
                        'type' => 'success',
                        'text' => 'Job Added Successfully'
                    ]
                ]
            );
        }
    }



    public function edit($id)
    {

        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $company = $_POST['company'];
            $role = $_POST['role'];
            $hrEmail = $_POST['hr_email'];
            $appliedDate = $_POST['applied_date'];
            $followUpDays = $_POST['follow_up_days'];
            $status = $_POST['status'];
            $jobModel = $this->model('Job');

            $jobModel->editJob($id, $company, $role, $appliedDate, $hrEmail, $followUpDays, $status);
            header('Location:'.BASE_URL.'/job/index');
        } else {
           
            $jobModel=$this->model('Job');
            $job=$jobModel->getJobWithInterview($id);
            $this->view('jobs/edit',['job' => $job]);
        }
    }


    public function delete(){
    if(!isset($_SESSION['user_id'])){

        header('Location:'.BASE_URL);
    }

    if(isset($_GET['id'])){
        $job_id=$_GET['id'];

        $jobModel=$this->model('Job');
        $jobModel->deleteJob($job_id);
        header('Location:'.BASE_URL.'/job/index' );
        exit();

    }

   

    
    }

    public function accepted() {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');
        $data['jobs'] = $jobModel->getJobsByStatus('Selected');
        $data['status'] = 'Selected';
        $data['status_label'] = 'Selected Applications';
        $this->view('jobs/applications', $data);
    }

    public function rejected() {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');
        $data['jobs'] = $jobModel->getJobsByStatus('Rejected');
        $data['status'] = 'Rejected';
        $data['status_label'] = 'Rejected Applications';
        $this->view('jobs/applications', $data);
    }

    public function pending() {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');
        $data['jobs'] = $jobModel->getJobsByStatus('Applied');
        $data['status'] = 'Applied';
        $data['status_label'] = 'Applied (Pending)';
        $this->view('jobs/applications', $data);
    }

    public function interview() {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');
        $data['jobs'] = $jobModel->getJobsByStatus('Interview Scheduled');
        $data['status'] = 'Interview Scheduled';
        $data['status_label'] = 'Interview Scheduled';
        $this->view('jobs/applications', $data);
    }

    public function followups() {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');
        $data['jobs'] = $jobModel->getFollowUps();
        $this->view('jobs/followups', $data);
    }

    public function updateStatus() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit();
        }

        $jobId = $_POST['id'] ?? null;
        $newStatus = $_POST['status'] ?? null;

        if (!$jobId || !$newStatus) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit();
        }

        // Validate status
        $validStatuses = ['Applied', 'Interview Scheduled', 'Selected', 'Rejected'];
        if (!in_array($newStatus, $validStatuses)) {
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            exit();
        }

        $jobModel = $this->model('Job');
        
        // Check if job belongs to current user (security check)
        $job = $jobModel->getJobById($jobId);
        if (!$job || $job['user_id'] != $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
            exit();
        }

        // Update status
        $result = $jobModel->updateJobStatus($jobId, $newStatus);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        }
        exit();
    }
}
