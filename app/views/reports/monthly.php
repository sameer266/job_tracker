<?php
$monthly_stats = $data['monthly_stats'] ?? [];
?>

<div class="max-w-7xl mx-auto p-6">

  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-2xl font-semibold text-black">
      <i class="fas fa-calendar mr-3"></i>Monthly Report
    </h1>
    <p class="text-sm text-gray-500 mt-2">Track your application progress month by month</p>
  </div>

  <!-- Monthly Table -->
  <div class="border border-gray-800 rounded p-4">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="border-b border-gray-800">
          <tr>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Month</th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">Total</th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">
              <span class="text-green-600">Selected</span>
            </th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">
              <span class="text-blue-600">Interview</span>
            </th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">
              <span class="text-yellow-600">Applied</span>
            </th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">
              <span class="text-red-600">Rejected</span>
            </th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">Success Rate</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
          <?php if (!empty($monthly_stats)): ?>
            <?php foreach ($monthly_stats as $month): ?>
              <?php 
                $success_rate = $month['total_applications'] > 0 
                  ? round(($month['selected'] / $month['total_applications']) * 100, 2) 
                  : 0;
                $monthName = DateTime::createFromFormat('Y-m', $month['month'])->format('F Y');
              ?>
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium text-black">
                  <?= htmlspecialchars($monthName) ?>
                </td>
                <td class="px-6 py-4 text-center text-black font-semibold">
                  <?= $month['total_applications'] ?>
                </td>
                <td class="px-6 py-4 text-center">
                  <span class="px-3 py-1 text-sm font-medium bg-green-100 text-green-800 rounded">
                    <?= $month['selected'] ?>
                  </span>
                </td>
                <td class="px-6 py-4 text-center">
                  <span class="px-3 py-1 text-sm font-medium bg-blue-100 text-blue-800 rounded">
                    <?= $month['interview'] ?>
                  </span>
                </td>
                <td class="px-6 py-4 text-center">
                  <span class="px-3 py-1 text-sm font-medium bg-yellow-100 text-yellow-800 rounded">
                    <?= $month['applied'] ?>
                  </span>
                </td>
                <td class="px-6 py-4 text-center">
                  <span class="px-3 py-1 text-sm font-medium bg-red-100 text-red-800 rounded">
                    <?= $month['rejected'] ?>
                  </span>
                </td>
                <td class="px-6 py-4 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <div class="w-12 bg-gray-200 rounded-full h-2">
                      <div class="bg-black h-2 rounded-full" style="width: <?= $success_rate ?>%"></div>
                    </div>
                    <span class="text-sm font-medium text-black whitespace-nowrap"><?= $success_rate ?>%</span>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-chart-bar text-4xl mb-3 block text-gray-300"></i>
                <p class="text-lg font-medium">No data available</p>
                <p class="text-sm mt-1">Start adding job applications to see monthly statistics</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Monthly Trend Chart -->
  <div class="border border-gray-800 rounded p-6 mt-6">
    <h2 class="text-lg font-semibold text-black mb-6">Monthly Trend</h2>
    <?php if (!empty($monthly_stats)): ?>
      <canvas id="monthlyChart"></canvas>
    <?php else: ?>
      <p class="text-gray-500 text-center py-8">No data available</p>
    <?php endif; ?>
  </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
  <?php if (!empty($monthly_stats)): ?>
    const monthlyData = <?= json_encode($monthly_stats) ?>;
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: monthlyData.map(m => {
          const date = new Date(m.month + '-01');
          return date.toLocaleDateString('en-US', {month: 'short', year: '2-digit'});
        }),
        datasets: [
          {
            label: 'Selected',
            data: monthlyData.map(m => m.selected),
            backgroundColor: '#10b981',
            borderColor: '#10b981',
            borderWidth: 1
          },
          {
            label: 'Interview',
            data: monthlyData.map(m => m.interview),
            backgroundColor: '#3b82f6',
            borderColor: '#3b82f6',
            borderWidth: 1
          },
          {
            label: 'Applied',
            data: monthlyData.map(m => m.applied),
            backgroundColor: '#eab308',
            borderColor: '#eab308',
            borderWidth: 1
          },
          {
            label: 'Rejected',
            data: monthlyData.map(m => m.rejected),
            backgroundColor: '#ef4444',
            borderColor: '#ef4444',
            borderWidth: 1
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            display: true,
            labels: {
              usePointStyle: true,
              color: '#000000',
              padding: 15
            }
          }
        },
        scales: {
          x: {
            stacked: false,
            grid: {
              display: false
            },
            ticks: {
              color: '#666666'
            }
          },
          y: {
            stacked: false,
            beginAtZero: true,
            grid: {
              color: '#f0f0f0'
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
