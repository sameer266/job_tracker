<?php
$jobs = $data['jobs'] ?? [];
$status = $data['status'] ?? '';
$status_label = $data['status_label'] ?? 'Applications';
$status_colors = [
    'Selected' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'badge' => 'bg-green-600 text-white', 'icon' => 'fas fa-check-circle text-green-600'],
    'Rejected' => ['bg' => 'bg-red-50', 'border' => 'border-red-200', 'badge' => 'bg-red-600 text-white', 'icon' => 'fas fa-times-circle text-red-600'],
    'Applied' => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-200', 'badge' => 'bg-yellow-600 text-white', 'icon' => 'fas fa-hourglass-end text-yellow-600'],
    'Interview Scheduled' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'badge' => 'bg-blue-600 text-white', 'icon' => 'fas fa-calendar text-blue-600']
];
$colors = $status_colors[$status] ?? $status_colors['Applied'];
?>

<div class="max-w-7xl mx-auto p-6">

  <!-- Header -->
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-semibold text-black">
        <i class="<?= $colors['icon'] ?> mr-3"></i><?= htmlspecialchars($status_label) ?>
      </h1>
      <p class="text-sm text-gray-500 mt-2">Total: <span class="font-medium text-black"><?= count($jobs) ?></span> applications</p>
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
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">Follow-up Days</th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
          <?php if (!empty($jobs)): ?>
            <?php foreach ($jobs as $job): ?>
              <tr class="hover:bg-gray-50 transition">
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
                  <select class="status-dropdown px-3 py-1 text-xs font-medium border rounded focus:outline-none" 
                          data-job-id="<?= $job['id'] ?>"
                          data-current-status="<?= htmlspecialchars($job['status'] ?? '') ?>">
                    <option value="Applied" <?= ($job['status'] ?? '') === 'Applied' ? 'selected' : '' ?>>Applied</option>
                    <option value="Interview Scheduled" <?= ($job['status'] ?? '') === 'Interview Scheduled' ? 'selected' : '' ?>>Interview Scheduled</option>
                    <option value="Selected" <?= ($job['status'] ?? '') === 'Selected' ? 'selected' : '' ?>>Selected</option>
                    <option value="Rejected" <?= ($job['status'] ?? '') === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                  </select>
                </td>

                <td class="px-6 py-4 text-gray-600">
                  <?= htmlspecialchars($job['hr_email'] ?? '') ?>
                </td>

                <td class="px-6 py-4 text-center text-gray-600">
                  <?= htmlspecialchars($job['follow_up_days'] ?? '—') ?> Days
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
      { orderable: false, targets: 6 }
    ]
  });

  // Status update handler
  $('.status-dropdown').change(function() {
    const jobId = $(this).data('job-id');
    const newStatus = $(this).val();
    const previousStatus = $(this).data('current-status');
    const $select = $(this);

    // If status is "Interview Scheduled", show modal to add interview
    if (newStatus === 'Interview Scheduled') {
      // Get the job row data
      const $row = $select.closest('tr');
      const companyName = $row.find('td').eq(0).text().trim();
      const jobRole = $row.find('td').eq(1).text().trim();

      // Show interview scheduling modal
      showInterviewModal(jobId, companyName, jobRole, newStatus, previousStatus, $select);
    } else {
      // For other statuses, just update normally
      updateJobStatus(jobId, newStatus, previousStatus, $select);
    }
  });

  function updateJobStatus(jobId, newStatus, previousStatus, $select) {
    $.ajax({
      url: '<?= BASE_URL ?>/job/updateStatus',
      method: 'POST',
      data: {
        id: jobId,
        status: newStatus
      },
      success: function(response) {
        if (response.success) {
          $select.data('current-status', newStatus);
          Swal.fire({
            icon: 'success',
            title: 'Status Updated!',
            text: 'Job status has been updated to: ' + newStatus,
            showConfirmButton: false,
            timer: 1500
          });
          setTimeout(() => {
            location.reload();
          }, 1500);
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: response.message || 'Failed to update status'
          });
          $select.val(previousStatus);
        }
      },
      error: function() {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Failed to update status. Please try again.'
        });
        $select.val(previousStatus);
      }
    });
  }

  function showInterviewModal(jobId, companyName, jobRole, newStatus, previousStatus, $select) {
    Swal.fire({
      title: 'Schedule Interview',
      html: `
        <div class="text-left mb-6">
          <p class="text-sm text-gray-600 mb-2"><strong>Company:</strong> ${companyName}</p>
          <p class="text-sm text-gray-600 mb-4"><strong>Position:</strong> ${jobRole}</p>
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium text-left text-black mb-2">Interview Date & Time</label>
          <input type="datetime-local" id="interview_datetime" class="w-full px-3 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black" />
        </div>
      `,
      icon: 'question',
      confirmButtonText: 'Schedule Interview',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#000000',
      showCancelButton: true,
      preConfirm: () => {
        const interviewDatetime = document.getElementById('interview_datetime').value;
        if (!interviewDatetime) {
          Swal.showValidationMessage('Please select interview date and time');
          return false;
        }
        return interviewDatetime;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        addInterviewAndUpdateStatus(jobId, result.value, newStatus, previousStatus, $select);
      } else {
        // Revert status if cancelled
        $select.val(previousStatus);
      }
    });
  }

  function addInterviewAndUpdateStatus(jobId, interviewDatetime, newStatus, previousStatus, $select) {
    $.ajax({
      url: '<?= BASE_URL ?>/interview/quick-add',
      method: 'POST',
      data: {
        job_id: jobId,
        interview_datetime: interviewDatetime
      },
      success: function(response) {
        if (response.success) {
          // Now update the job status
          updateJobStatus(jobId, newStatus, previousStatus, $select);
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: response.message || 'Failed to schedule interview'
          });
          $select.val(previousStatus);
        }
      },
      error: function() {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Failed to schedule interview. Please try again.'
        });
        $select.val(previousStatus);
      }
    });
  }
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
