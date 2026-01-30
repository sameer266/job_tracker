<?php
$stats = $data['stats'] ?? [];
$chart_data = $data['chart_data'] ?? [];
$status_data = $data['status_data'] ?? [];
?>

<div class="max-w-7xl mx-auto p-6">

  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-2xl font-semibold text-black">
      <i class="fas fa-chart-pie mr-3"></i>Overview Report
    </h1>
    <p class="text-sm text-gray-500 mt-2">Get a quick snapshot of your job applications</p>
  </div>

  <!-- Stats Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    
    <!-- Total Applications -->
    <div class="border border-gray-800 rounded p-6 hover:shadow-lg transition">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-600">Total Applications</p>
          <p class="text-3xl font-bold text-black mt-2"><?= $stats['total'] ?? 0 ?></p>
        </div>
        <i class="fas fa-briefcase text-4xl text-gray-200"></i>
      </div>
    </div>

    <!-- Selected -->
    <div class="border border-green-300 rounded p-6 hover:shadow-lg transition bg-green-50">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-green-700">Selected</p>
          <p class="text-3xl font-bold text-green-600 mt-2"><?= $stats['selected'] ?? 0 ?></p>
        </div>
        <i class="fas fa-check-circle text-4xl text-green-200"></i>
      </div>
    </div>

    <!-- Interview -->
    <div class="border border-blue-300 rounded p-6 hover:shadow-lg transition bg-blue-50">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-blue-700">Interview</p>
          <p class="text-3xl font-bold text-blue-600 mt-2"><?= $stats['interview'] ?? 0 ?></p>
        </div>
        <i class="fas fa-calendar-check text-4xl text-blue-200"></i>
      </div>
    </div>

    <!-- Applied -->
    <div class="border border-yellow-300 rounded p-6 hover:shadow-lg transition bg-yellow-50">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-yellow-700">Applied</p>
          <p class="text-3xl font-bold text-yellow-600 mt-2"><?= $stats['applied'] ?? 0 ?></p>
        </div>
        <i class="fas fa-hourglass-end text-4xl text-yellow-200"></i>
      </div>
    </div>

    <!-- Rejected -->
    <div class="border border-red-300 rounded p-6 hover:shadow-lg transition bg-red-50">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-red-700">Rejected</p>
          <p class="text-3xl font-bold text-red-600 mt-2"><?= $stats['rejected'] ?? 0 ?></p>
        </div>
        <i class="fas fa-times-circle text-4xl text-red-200"></i>
      </div>
    </div>

  </div>

  <!-- Charts and Data -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Success Rate Card -->
    <div class="border border-gray-800 rounded p-6">
      <h2 class="text-lg font-semibold text-black mb-6">Success Rate</h2>
      <div class="flex items-center justify-between">
        <div>
          <p class="text-5xl font-bold text-black"><?= $stats['success_rate'] ?? 0 ?>%</p>
          <p class="text-sm text-gray-600 mt-2">of applications selected</p>
        </div>
        <div class="text-center">
          <svg class="w-24 h-24" viewBox="0 0 36 36">
            <circle cx="18" cy="18" r="15.915" fill="none" stroke="#e5e7eb" stroke-width="3"/>
            <circle cx="18" cy="18" r="15.915" fill="none" stroke="#000000" stroke-width="3" 
                    stroke-dasharray="<?= ($stats['success_rate'] ?? 0) ?> 100" 
                    stroke-linecap="round" transform="rotate(-90 18 18)"/>
            <text x="18" y="20" text-anchor="middle" font-size="10" font-weight="bold" class="fill-black">
              <?= $stats['success_rate'] ?? 0 ?>%
            </text>
          </svg>
        </div>
      </div>
    </div>

    <!-- Status Distribution -->
    <div class="border border-gray-800 rounded p-6">
      <h2 class="text-lg font-semibold text-black mb-6">Status Distribution</h2>
      <div class="space-y-4">
        <?php if (!empty($status_data)): ?>
          <?php foreach ($status_data as $status): ?>
            <?php 
              $percentage = $stats['total'] > 0 ? round(($status['count'] / $stats['total']) * 100, 1) : 0;
              $color = '';
              switch ($status['status']) {
                case 'Selected':
                  $color = 'bg-green-600';
                  break;
                case 'Rejected':
                  $color = 'bg-red-600';
                  break;
                case 'Interview Scheduled':
                  $color = 'bg-blue-600';
                  break;
                default:
                  $color = 'bg-yellow-600';
              }
            ?>
            <div>
              <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-black capitalize"><?= ucfirst($status['status']) ?></span>
                <span class="text-sm text-gray-600"><?= $percentage ?>%</span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="<?= $color ?> h-2 rounded-full" style="width: <?= $percentage ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- 30-Day Trend Chart -->
  <div class="border border-gray-800 rounded p-6 mt-6">
    <h2 class="text-lg font-semibold text-black mb-6">Applications (Last 30 Days)</h2>
    <?php if (!empty($chart_data)): ?>
      <canvas id="trendChart"></canvas>
    <?php else: ?>
      <p class="text-gray-500 text-center py-8">No data available</p>
    <?php endif; ?>
  </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
  <?php if (!empty($chart_data)): ?>
    const chartData = <?= json_encode($chart_data) ?>;
    const ctx = document.getElementById('trendChart').getContext('2d');
    
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: chartData.map(d => new Date(d.date).toLocaleDateString('en-US', {month: 'short', day: 'numeric'})),
        datasets: [{
          label: 'Applications',
          data: chartData.map(d => d.count),
          borderColor: '#000000',
          backgroundColor: 'rgba(0, 0, 0, 0.05)',
          tension: 0.3,
          fill: true,
          pointRadius: 4,
          pointBackgroundColor: '#000000',
          pointHoverRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            display: true,
            labels: {
              usePointStyle: true,
              color: '#000000'
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: '#f0f0f0'
            },
            ticks: {
              color: '#666666'
            }
          },
          x: {
            grid: {
              display: false
            },
            ticks: {
              color: '#666666'
            }
          }
        }
      }
    });
  <?php endif; ?>
});
</script>
