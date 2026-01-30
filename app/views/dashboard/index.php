<?php

$total_jobs = $data['total_jobs'] ?? 0;
$pending_jobs = $data['pending_jobs'] ?? 0;
$interview_jobs = $data['interview_jobs'] ?? 0;
$accepted_jobs = $data['accepted_jobs'] ?? 0;
$rejected_jobs = $data['rejected_jobs'] ?? 0;

$followup_jobs = $data['followup_jobs'] ?? 0;
$jobs_last_30_days_labels = $data['jobs_last_30_days_labels'] ?? [];
$jobs_last_30_days_data = $data['job_last_30_days_data'] ?? [];
$messages = $data['messages'] ?? [];
?>

<div class="max-w-7xl mx-auto p-4 sm:p-6">



  <div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Job Tracker Dashboard</h1>
    <p class="text-sm text-gray-500 mt-1">Overview of job applications and follow-ups</p>
  </div>


  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">


    <div class="bg-white border border-gray-200 rounded-lg p-5">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
          <i class="fas fa-briefcase text-gray-900"></i>
        </div>
        <h3 class="font-semibold text-gray-900">Jobs Applied</h3>
      </div>
      <div class="space-y-1">
        <p class="text-sm text-gray-600">Total: <span class="font-semibold text-gray-900"><?= $total_jobs ?></span></p>
        <p class="text-sm text-gray-600">Pending: <span class="font-semibold text-gray-900"><?= $pending_jobs ?></span></p>
        <p class="text-sm text-gray-600">Interviews: <span class="font-semibold text-gray-900"><?= $interview_jobs ?></span></p>
        <p class="text-sm text-gray-600">Accepted: <span class="font-semibold text-gray-900"><?= $accepted_jobs ?></span></p>
        <p class="text-sm text-gray-600">Rejected: <span class="font-semibold text-gray-900"><?= $rejected_jobs ?></span></p>
      </div>
    </div>

    <!-- Follow-ups -->
    <div class="bg-white border border-gray-200 rounded-lg p-5">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
          <i class="fas fa-clock text-gray-900"></i>
        </div>
        <h3 class="font-semibold text-gray-900">Follow-Ups</h3>
      </div>
      <div class="space-y-1">
        <p class="text-sm text-gray-600">Pending Follow-ups: <span class="font-semibold text-gray-900"><?= $followup_jobs ?></span></p>
      </div>
    </div>

    <!-- Placeholder for future metrics -->
    <div class="bg-white border border-gray-200 rounded-lg p-5">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
          <i class="fas fa-chart-line text-gray-900"></i>
        </div>
        <h3 class="font-semibold text-gray-900">Analytics</h3>
      </div>
      <p class="text-sm text-gray-600">Track application trends over time.</p>
    </div>

  </div>

  <!-- Charts Section -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">

    <!-- Job Status Chart -->
    <div class="bg-white border border-gray-200 rounded-lg p-5">
      <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
        <i class="fas fa-briefcase text-gray-600"></i> Job Status
      </h3>
      <canvas id="jobStatusChart" class="w-full h-64 sm:h-72"></canvas>
    </div>

    <!-- Follow-up Chart -->
    <div class="bg-white border border-gray-200 rounded-lg p-5">
      <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
        <i class="fas fa-clock text-gray-600"></i> Follow-Ups
      </h3>
      <canvas id="followupChart" class="w-full h-64 sm:h-72"></canvas>
    </div>

    <!-- Jobs in Last 30 Days -->
    <div class="bg-white border border-gray-200 rounded-lg p-5 col-span-1 lg:col-span-2">
      <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
        <i class="fas fa-calendar-alt text-gray-600"></i> Jobs Applied (Last 30 Days)
      </h3>
      <canvas id="jobsLast30DaysChart" class="w-full h-72"></canvas>
    </div>

  </div>

</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const totalJobs = <?= $total_jobs ?>;
const pendingJobs = <?= $pending_jobs ?>;
const interviewJobs = <?= $interview_jobs ?>;
const acceptedJobs = <?= $accepted_jobs ?>;
const rejectedJobs = <?= $rejected_jobs ?>;
const followupJobs = <?= $followup_jobs ?>;
const jobsLast30Labels = <?= json_encode($jobs_last_30_days_labels) ?>;
const jobsLast30Data = <?= json_encode($jobs_last_30_days_data) ?>;

// Job Status Pie Chart
new Chart(document.getElementById('jobStatusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pending','Interview','Accepted','Rejected'],
        datasets: [{
            data: [pendingJobs, interviewJobs, acceptedJobs, rejectedJobs],
            backgroundColor: ['#f59e0b','#3b82f6','#10b981','#ef4444'],
            hoverOffset: 10
        }]
    },
    options: { cutout: '70%', plugins: { legend: { position: 'bottom' } } }
});

// Follow-Up Chart (Bar)
new Chart(document.getElementById('followupChart'), {
    type: 'bar',
    data: {
        labels: ['Follow-Ups'],
        datasets: [{
            label: 'Pending',
            data: [followupJobs],
            backgroundColor: ['#3b82f6'],
            borderRadius: 6
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

// Jobs Last 30 Days Line Chart
const ctx = document.getElementById('jobsLast30DaysChart').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(59,130,246,0.5)');
gradient.addColorStop(1, 'rgba(59,130,246,0)');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: jobsLast30Labels,
        datasets: [{
            label: 'Jobs Applied',
            data: jobsLast30Data,
            fill: true,
            borderColor: '#3b82f6',
            backgroundColor: gradient,
            tension: 0.3,
            pointBackgroundColor: '#3b82f6',
            pointRadius: 4
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false }, title: { display: true, text: 'Jobs Applied (Last 30 Days)' } }, scales: { y: { beginAtZero: true }, x: {} } }
});
</script>


