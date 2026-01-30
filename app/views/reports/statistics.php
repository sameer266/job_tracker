<?php
$stats = $data['stats'] ?? [];
$status_data = $data['status_data'] ?? [];
$monthly_data = $data['monthly_data'] ?? [];
?>

<div class="max-w-7xl mx-auto p-6">

  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-2xl font-semibold text-black">
      <i class="fas fa-bar-chart mr-3"></i>Statistics
    </h1>
    <p class="text-sm text-gray-500 mt-2">Comprehensive analytics and insights</p>
  </div>

  <!-- Key Metrics -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    
    <div class="border border-gray-800 rounded p-6">
      <p class="text-sm text-gray-600">Total Applications</p>
      <p class="text-4xl font-bold text-black mt-2"><?= $stats['total'] ?? 0 ?></p>
      <p class="text-xs text-gray-500 mt-2">All time</p>
    </div>

    <div class="border border-green-300 rounded p-6 bg-green-50">
      <p class="text-sm text-green-700">Success Rate</p>
      <p class="text-4xl font-bold text-green-600 mt-2"><?= $stats['success_rate'] ?? 0 ?>%</p>
      <p class="text-xs text-green-600 mt-2"><?= $stats['selected'] ?? 0 ?> of <?= $stats['total'] ?? 0 ?> selected</p>
    </div>

    <div class="border border-blue-300 rounded p-6 bg-blue-50">
      <p class="text-sm text-blue-700">In Progress</p>
      <p class="text-4xl font-bold text-blue-600 mt-2"><?= ($stats['interview'] ?? 0) + ($stats['applied'] ?? 0) ?></p>
      <p class="text-xs text-blue-600 mt-2"><?= $stats['interview'] ?? 0 ?> interviews + <?= $stats['applied'] ?? 0 ?> applied</p>
    </div>

    <div class="border border-red-300 rounded p-6 bg-red-50">
      <p class="text-sm text-red-700">Rejection Rate</p>
      <p class="text-4xl font-bold text-red-600 mt-2"><?= $stats['total'] > 0 ? round(($stats['rejected'] / $stats['total']) * 100, 2) : 0 ?>%</p>
      <p class="text-xs text-red-600 mt-2"><?= $stats['rejected'] ?? 0 ?> rejected</p>
    </div>

  </div>

  <!-- Charts Section -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    <!-- Status Distribution Pie Chart -->
    <div class="border border-gray-800 rounded p-6">
      <h2 class="text-lg font-semibold text-black mb-6">Status Distribution</h2>
      <?php if (!empty($status_data)): ?>
        <canvas id="statusChart"></canvas>
      <?php else: ?>
        <p class="text-gray-500 text-center py-8">No data available</p>
      <?php endif; ?>
    </div>

    <!-- Acceptance vs Rejection -->
    <div class="border border-gray-800 rounded p-6">
      <h2 class="text-lg font-semibold text-black mb-6">Acceptance vs Rejection</h2>
      <?php if ($stats['total'] ?? 0 > 0): ?>
        <canvas id="acceptRejectChart"></canvas>
      <?php else: ?>
        <p class="text-gray-500 text-center py-8">No data available</p>
      <?php endif; ?>
    </div>

  </div>

  <!-- Monthly Growth Chart -->
  <div class="border border-gray-800 rounded p-6 mb-6">
    <h2 class="text-lg font-semibold text-black mb-6">Monthly Growth</h2>
    <?php if (!empty($monthly_data)): ?>
      <canvas id="growthChart"></canvas>
    <?php else: ?>
      <p class="text-gray-500 text-center py-8">No data available</p>
    <?php endif; ?>
  </div>

  <!-- Detailed Statistics Table -->
  <div class="border border-gray-800 rounded p-6">
    <h2 class="text-lg font-semibold text-black mb-6">Detailed Breakdown</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="p-4 bg-green-50 border border-green-200 rounded">
        <p class=\"text-sm text-green-700 font-medium\">Selected</p>
        <p class=\"text-3xl font-bold text-green-600 mt-2\"><?= $stats['selected'] ?? 0 ?></p>
        <p class=\"text-xs text-green-600 mt-1\"><?= $stats['total'] > 0 ? round(($stats['selected'] / $stats['total']) * 100, 1) : 0 ?>%</p>
      </div>
      <div class="p-4 bg-blue-50 border border-blue-200 rounded">
        <p class="text-sm text-blue-700 font-medium">Interview</p>
        <p class="text-3xl font-bold text-blue-600 mt-2"><?= $stats['interview'] ?? 0 ?></p>
        <p class="text-xs text-blue-600 mt-1"><?= $stats['total'] > 0 ? round(($stats['interview'] / $stats['total']) * 100, 1) : 0 ?>%</p>
      </div>
      <div class="p-4 bg-yellow-50 border border-yellow-200 rounded">
        <p class="text-sm text-yellow-700 font-medium">Applied</p>
        <p class="text-3xl font-bold text-yellow-600 mt-2"><?= $stats['applied'] ?? 0 ?></p>
        <p class="text-xs text-yellow-600 mt-1"><?= $stats['total'] > 0 ? round(($stats['applied'] / $stats['total']) * 100, 1) : 0 ?>%</p>
      </div>
      <div class="p-4 bg-red-50 border border-red-200 rounded">
        <p class="text-sm text-red-700 font-medium">Rejected</p>
        <p class="text-3xl font-bold text-red-600 mt-2"><?= $stats['rejected'] ?? 0 ?></p>
        <p class="text-xs text-red-600 mt-1"><?= $stats['total'] > 0 ? round(($stats['rejected'] / $stats['total']) * 100, 1) : 0 ?>%</p>
      </div>
    </div>
  </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
  
  // Status Distribution Pie Chart
  <?php if (!empty($status_data)): ?>
  const statusData = <?= json_encode($status_data) ?>;
  const statusCtx = document.getElementById('statusChart').getContext('2d');
  
  const colors = {
    'Selected': '#10b981',
    'Interview Scheduled': '#3b82f6',
    'Applied': '#eab308',
    'Rejected': '#ef4444'
  };
  
  new Chart(statusCtx, {
    type: 'doughnut',
    data: {
      labels: statusData.map(s => s.status.charAt(0).toUpperCase() + s.status.slice(1)),
      datasets: [{
        data: statusData.map(s => s.count),
        backgroundColor: statusData.map(s => colors[s.status] || '#666666'),
        borderColor: '#ffffff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            usePointStyle: true,
            color: '#000000',
            padding: 15
          }
        }
      }
    }
  });
  <?php endif; ?>

  // Selection vs Rejection
  <?php if ($stats['total'] > 0): ?>
  const acceptRejectCtx = document.getElementById('acceptRejectChart').getContext('2d');
  
  new Chart(acceptRejectCtx, {
    type: 'doughnut',
    data: {
      labels: ['Selected', 'Not Selected'],
      datasets: [{
        data: [<?= $stats['selected'] ?? 0 ?>, (<?= $stats['total'] ?? 0 ?> - <?= $stats['selected'] ?? 0 ?>)],
        backgroundColor: ['#10b981', '#e5e7eb'],
        borderColor: '#ffffff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            usePointStyle: true,
            color: '#000000',
            padding: 15
          }
        }
      }
    }
  });
  <?php endif; ?>

  // Monthly Growth
  <?php if (!empty($monthly_data)): ?>
  const monthlyData = <?= json_encode($monthly_data) ?>;
  const growthCtx = document.getElementById('growthChart').getContext('2d');
  
  new Chart(growthCtx, {
    type: 'line',
    data: {
      labels: monthlyData.map(m => {
        const date = new Date(m.month + '-01');
        return date.toLocaleDateString('en-US', {month: 'short', year: '2-digit'});
      }),
      datasets: [{
        label: 'Total Applications',
        data: monthlyData.map(m => m.total_applications),
        borderColor: '#000000',
        backgroundColor: 'rgba(0, 0, 0, 0.05)',
        tension: 0.3,
        fill: true,
        pointRadius: 4,
        pointBackgroundColor: '#000000'
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          labels: {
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
