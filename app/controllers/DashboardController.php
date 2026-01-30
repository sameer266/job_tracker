<?php 

class DashboardController extends Controller{

public function index(){

    if(!isset($_SESSION['user_id'])){
        header('Location:'.BASE_URL);
        exit();

    }


    $jobModel = $this->model('Job');

    $jobs_last_30_days=$jobModel->jobsLast30Days();

    $jobs_last_30_days_labels=[];
    $jobs_last_30_days_data=[];
    foreach($jobs_last_30_days as $jobs){
    $jobs_last_30_days_labels[]=$jobs['date'];
    $jobs_last_30_days_data[]=$jobs['count'];


    }

    $data = [
    'messages'=> [
        ['type'=>'success' ,'text'=>'Logged in successfully']

    ],
    'total_jobs'=>$jobModel->countJobs(),
    'pending_jobs'=>$jobModel->countJobsByStatus('applied'),
    'interview_jobs'=>$jobModel->countJobsByStatus('interview scheduled'),
    'accepted_jobs'=>$jobModel->countJobsByStatus('selected'),
    'rejected_jobs'=>$jobModel->countJobsByStatus('rejected'),
    'followup_jobs'=>$jobModel->countFollowUps(),
    'jobs_last_30_days_lables'=>$jobs_last_30_days_labels,
    'job_last_30_days_data'=>$jobs_last_30_days_data


    ];

    $this->view('dashboard/index',$data);


}


}