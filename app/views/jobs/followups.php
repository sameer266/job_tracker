<?php
$jobs = $data['jobs'] ?? [];
?>

<div class="max-w-7xl mx-auto p-6">

  <!-- Header -->
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-semibold text-black">
        <i class="fas fa-bell mr-3"></i>Follow-ups
      </h1>
      <p class="text-sm text-gray-500 mt-2">Applications due for follow-up: <span class="font-medium text-black"><?= count($jobs) ?></span></p>
    </div>

    <a href="<?= BASE_URL ?>/job/add"
       class="border border-black px-4 py-2 text-sm text-black hover:bg-black hover:text-white transition">
      + Add Job
    </a>
  </div>

  <!-- Table -->
  <div class="border border-gray-800 rounded p-4">
    <div class="overflow-x-auto">
      <table id="jobsTable" class="w-full text-sm">
        <thead class="border-b border-gray-800">
          <tr>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Company</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Position</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Applied</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Follow-up Date</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Status</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">HR Email</th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">Days Overdue</th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
          <?php if (!empty($jobs)): ?>
            <?php foreach ($jobs as $job): ?>
              <?php 
                $followUpDate = new DateTime($job['follow_up_date'] ?? date('Y-m-d'));
                $today = new DateTime();
                $daysOverdue = $today->diff($followUpDate)->days;
                $isOverdue = $today > $followUpDate;
              ?>
              <tr class="hover:bg-gray-50 transition <?= $isOverdue ? 'bg-red-50' : '' ?>">
                <td class="px-6 py-4 font-medium text-black">
                  <?= htmlspecialchars($job['company_name'] ?? '') ?>
                </td>

                <td class="px-6 py-4 text-gray-700">
                  <?= htmlspecialchars($job['job_role'] ?? '') ?>
                </td>

                <td class="px-6 py-4 text-gray-600">
                  <?= date('d M Y', strtotime($job['applied_date'] ?? '')) ?>
                </td>

                <td class="px-6 py-4 text-gray-600">
                  <?= date('d M Y', strtotime($job['follow_up_date'] ?? '')) ?>
                </td>

                <td class="px-6 py-4">
                  <span class="px-3 py-1 text-xs font-medium rounded
                    <?php 
                      if ($job['status'] === 'Applied') {
                        echo 'bg-yellow-100 text-yellow-800';
                      } else if ($job['status'] === 'Interview Scheduled') {
                        echo 'bg-blue-100 text-blue-800';
                      } else {
                        echo 'bg-gray-100 text-gray-800';
                      }
                    ?>
                  ">
                    <?= htmlspecialchars($job['status'] ?? 'Applied') ?>
                  </span>
                </td>

                <td class="px-6 py-4 text-gray-600">
                  <?= htmlspecialchars($job['hr_email'] ?? '') ?>
                </td>

                <td class="px-6 py-4 text-center">
                  <?php if ($isOverdue): ?>
                    <span class="px-3 py-1 text-xs font-medium bg-red-600 text-white rounded">
                      <?= $daysOverdue ?> Days
                    </span>
                  <?php else: ?>
                    <span class="text-gray-600">—</span>
                  <?php endif; ?>
                </td>

                <td class="px-6 py-4 text-center space-x-4">
                  <a href="<?= BASE_URL ?>/job/edit/<?= $job['id'] ?>"
                   class="text-black hover:text-gray-600">
                  <i class="fas fa-edit"></i>
                  </a>

                  <button onclick="deleteJob(<?= $job['id'] ?>)"
                      class="text-black hover:text-gray-600">
                  <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
      
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- DataTables -->
<script>
$(document).ready(function () {
  $('#jobsTable').DataTable({
    pageLength: 10,
    language: {
      search: 'Search:',
      lengthMenu: 'Show _MENU_',
      info: '_START_–_END_ of _TOTAL_',
      infoEmpty: 'No entries'
    },
    columnDefs: [
      { orderable: false, targets: 7 }
    ]
  });
});

function deleteJob(id) {
  Swal.fire({
    title: 'Delete Job?',
    text: 'Are you sure you want to delete this job application?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#000000',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '<?= BASE_URL ?>/job/delete?id=' + id;
    }
  });
}
</script>
