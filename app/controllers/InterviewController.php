<?php

class InterviewController extends Controller
{
    // List all interviews
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $interviewModel = $this->model('Interview');

        $data['interviews'] = $interviewModel->getAllInterviews();
        $data['upcomingCount'] = count($interviewModel->getUpcomingInterviews());
        $data['totalCount'] = $interviewModel->countInterviews();

        $this->view('interviews/list', $data);
    }

    // Show add interview form
    public function add($job_id = null)
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $job_id = $_POST['job_id'];
            $interview_datetime = $_POST['interview_datetime'];

            $interviewModel = $this->model('Interview');
            $result = $interviewModel->addInterview($job_id, $interview_datetime);

            if ($result) {
                header('Location: ' . BASE_URL . '/interview/index');
                exit();
            }
        }

        $jobModel = $this->model('Job');
        $data['jobs'] = $jobModel->getAllJobs();
        $data['selected_job_id'] = $job_id;

        $this->view('interviews/add', $data);
    }

    // Show edit interview form
    public function edit($id)
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $interview_datetime = $_POST['interview_datetime'];

            $interviewModel = $this->model('Interview');
            $result = $interviewModel->updateInterview($id, $interview_datetime);

            if ($result) {
                header('Location: ' . BASE_URL . '/interview/index');
                exit();
            }
        }

        $interviewModel = $this->model('Interview');
        $interview = $interviewModel->getInterviewById($id);

        if (!$interview) {
            header('Location: ' . BASE_URL . '/interview/index');
            exit();
        }

        $data['interview'] = $interview;
        $this->view('interviews/edit', $data);
    }

    // Delete interview
    public function delete()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $interviewModel = $this->model('Interview');
            $interview = $interviewModel->getInterviewById($id);

            if ($interview) {
                $interviewModel->deleteInterview($id);
            }
        }

        header('Location: ' . BASE_URL . '/interview/index');
        exit();
    }

    // Get upcoming interviews
    public function upcoming()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $interviewModel = $this->model('Interview');
        $data['interviews'] = $interviewModel->getUpcomingInterviews();
        $data['upcomingCount'] = count($data['interviews']);

        $this->view('interviews/upcoming', $data);
    }

    // API: Get interviews by job ID (for AJAX)
    public function getByJobId()
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit();
        }

        $job_id = $_GET['job_id'] ?? null;

        if (!$job_id) {
            echo json_encode(['success' => false, 'message' => 'Missing job_id']);
            exit();
        }

        $interviewModel = $this->model('Interview');
        $interviews = $interviewModel->getInterviewsByJobId($job_id);

        echo json_encode([
            'success' => true,
            'interviews' => $interviews
        ]);
        exit();
    }

    // API: Quick add interview from job view
    public function quickAdd()
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit();
        }

        $job_id = $_POST['job_id'] ?? null;
        $interview_datetime = $_POST['interview_datetime'] ?? null;

        if (!$job_id || !$interview_datetime) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit();
        }

        $interviewModel = $this->model('Interview');
        $result = $interviewModel->addInterview($job_id, $interview_datetime);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Interview added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add interview']);
        }
        exit();
    }
}
