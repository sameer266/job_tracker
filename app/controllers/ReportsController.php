<?php

class ReportsController extends Controller
{
    public function overview()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');
        $data['stats'] = $jobModel->getOverviewStats();
        $data['chart_data'] = $jobModel->jobsLast30Days();
        $data['status_data'] = $jobModel->getStatisticsByStatus();
        
        $this->view('reports/overview', $data);
    }

    public function monthly()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');
        $data['monthly_stats'] = $jobModel->getMonthlyStats();
        
        $this->view('reports/monthly', $data);
    }

    public function statistics()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location:' . BASE_URL);
            exit();
        }

        $jobModel = $this->model('Job');
        $data['stats'] = $jobModel->getOverviewStats();
        $data['status_data'] = $jobModel->getStatisticsByStatus();
        $data['monthly_data'] = $jobModel->getMonthlyStats();
        
        $this->view('reports/statistics', $data);
    }
}
