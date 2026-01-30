<?php
$job = $data['job'] ?? [];
?>

<div class="max-w-7xl mx-auto p-6">

  <!-- Header -->
  <div class="mb-8">
    <a href="<?= BASE_URL ?>/job/index"
       class="text-sm text-gray-600 hover:text-black inline-flex items-center gap-1 mb-4">
      <i class="fas fa-arrow-left"></i>
      Back to Jobs
    </a>

    <h1 class="text-2xl font-semibold text-black">Edit Job</h1>
    <p class="text-sm text-gray-500">Update your job application</p>
  </div>

  <!-- Form Card -->
  <div class="border border-gray-800 rounded p-6">

    <form action="<?= BASE_URL ?>/job/edit/<?= $job['id'] ?? '' ?>" method="POST" class="space-y-6">

      <!-- Company -->
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          Company Name <span class="text-red-500">*</span>
        </label>
        <input type="text" name="company" required
               class="w-full px-4 py-2 border border-gray-800 text-sm
                      focus:outline-none focus:border-black"
               value="<?= htmlspecialchars($job['company_name'] ?? '') ?>">
      </div>

      <!-- Role -->
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          Position / Role <span class="text-red-500">*</span>
        </label>
        <input type="text" name="role" required
               class="w-full px-4 py-2 border border-gray-800 text-sm
                      focus:outline-none focus:border-black"
               value="<?= htmlspecialchars($job['job_role'] ?? '') ?>">
      </div>

      <!-- Applied Date -->
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          Applied Date <span class="text-red-500">*</span>
        </label>
        <input type="date" name="applied_date" required
               class="w-full px-4 py-2 border border-gray-800 text-sm
                      focus:outline-none focus:border-black"
               value="<?= $job['applied_date'] ?? '' ?>">
      </div>

      <!-- Status -->
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          Status <span class="text-red-500">*</span>
        </label>
        <select name="status" required
                class="w-full px-4 py-2 border border-gray-800 text-sm
                       focus:outline-none focus:border-black">
          <option value="">Select status</option>
          <option value="Applied" <?= ($job['status'] ?? '') === 'Applied' ? 'selected' : '' ?>>Applied</option>
          <option value="Interview Scheduled" <?= ($job['status'] ?? '') === 'Interview Scheduled' ? 'selected' : '' ?>>Interview Scheduled</option>
          <option value="Selected" <?= ($job['status'] ?? '') === 'Selected' ? 'selected' : '' ?>>Selected</option>
          <option value="Rejected" <?= ($job['status'] ?? '') === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
        </select>
      </div>

      <!-- HR Email -->
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          HR Email
        </label>
        <input type="email" name="hr_email"
               class="w-full px-4 py-2 border border-gray-800 text-sm
                      focus:outline-none focus:border-black"
               value="<?= htmlspecialchars($job['hr_email'] ?? '') ?>">
      </div>

      <!-- Follow Up Days -->
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          Follow-up Days <span class="text-red-500">*</span>
        </label>
        <input type="number" name="follow_up_days" min="1" max="365" required
               class="w-full px-4 py-2 border border-gray-800 text-sm
                      focus:outline-none focus:border-black"
               value="<?= htmlspecialchars($job['follow_up_days'] ?? '7') ?>">
        <p class="text-xs text-gray-500 mt-1">Days before follow-up is needed</p>
      </div>

      <!-- Follow Up Date (Auto-calculated) -->
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          Follow-up Date <span class="text-gray-500">(Auto-calculated)</span>
        </label>
        <input type="date" readonly
               class="w-full px-4 py-2 border border-gray-800 text-sm bg-gray-100
                      focus:outline-none"
               value="<?= $job['follow_up_date'] ?? '' ?>">
        <p class="text-xs text-gray-500 mt-1">Automatically calculated based on applied date and follow-up days</p>
      </div>

      <!-- Interview DateTime -->
      <?php if (!empty($job['interview_datetime'])): ?>
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          Interview Scheduled
        </label>
        <input type="datetime-local" readonly
               class="w-full px-4 py-2 border border-gray-800 text-sm bg-gray-100
                      focus:outline-none"
               value="<?= date('Y-m-d\TH:i', strtotime($job['interview_datetime'])) ?>">
      </div>
      <?php endif; ?>

      <!-- Notes -->
      <div>
        <label class="block text-sm font-medium text-black mb-2">
          Notes
        </label>
        <textarea name="notes" rows="4"
                  class="w-full px-4 py-2 border border-gray-800 text-sm
                         focus:outline-none focus:border-black"><?= htmlspecialchars($job['notes'] ?? '') ?></textarea>
      </div>

      <!-- Actions -->
      <div class="flex gap-4 pt-6 border-t border-gray-800">
        <button type="submit"
          class="flex-1 border border-black px-4 py-2 text-sm text-black
                 hover:bg-black hover:text-white transition">
          Update Job
        </button>

        <a href="<?= BASE_URL ?>/job/list"
           class="flex-1 border border-gray-800 px-4 py-2 text-sm text-gray-700
                  hover:bg-gray-800 hover:text-white transition text-center">
          Cancel
        </a>
      </div>

    </form>

  </div>

  <!-- Interviews Section -->
  <div class="mt-8 border border-gray-800 rounded p-6">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-xl font-semibold text-black">
        <i class="fas fa-calendar mr-2"></i>Interviews for this Job
      </h2>
      <a href="<?= BASE_URL ?>/interview/add?job_id=<?= $job['id'] ?>"
         class="border border-black px-4 py-2 text-sm text-black hover:bg-black hover:text-white transition">
        + Add Interview
      </a>
    </div>

    <!-- Interviews List -->
    <div id="interviewsList" class="space-y-4">
      <p class="text-gray-500 text-sm py-4">Loading interviews...</p>
    </div>
  </div>

</div>

<script>
// Load interviews for this job
$(document).ready(function() {
  const jobId = <?= $job['id'] ?? 'null' ?>;
  
  if (jobId) {
    $.ajax({
      url: '<?= BASE_URL ?>/interview/getByJobId?job_id=' + jobId,
      method: 'GET',
      dataType: 'json',
      success: function(response) {
        if (response.success && response.interviews.length > 0) {
          let html = '';
          response.interviews.forEach(function(interview) {
            const interviewDate = new Date(interview.interview_datetime);
            const dateStr = interviewDate.toLocaleString('en-GB', {
              day: '2-digit',
              month: 'short',
              year: 'numeric',
              hour: '2-digit',
              minute: '2-digit'
            });

            const now = new Date();
            const isPast = interviewDate < now;
            const statusBadge = isPast ? 
              '<span class="px-2 py-1 text-xs bg-gray-200 text-gray-800 rounded">Completed</span>' : 
              '<span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">Scheduled</span>';

            html += `
              <div class="border border-gray-200 rounded p-4 flex items-center justify-between hover:bg-gray-50">
                <div>
                  <p class="font-medium text-black">
                    <i class="fas fa-clock text-gray-400 mr-2"></i>${dateStr}
                  </p>
                  <p class="text-sm text-gray-600 mt-1">${statusBadge}</p>
                </div>
                <div class="flex gap-2">
                  <a href="<?= BASE_URL ?>/interview/edit/${interview.id}" 
                     class="px-3 py-1 text-sm border border-black text-black hover:bg-black hover:text-white transition rounded">
                    <i class="fas fa-edit"></i>
                  </a>
                  <button onclick="deleteInterview(${interview.id})" 
                          class="px-3 py-1 text-sm border border-red-400 text-red-600 hover:bg-red-600 hover:text-white transition rounded">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </div>
            `;
          });
          $('#interviewsList').html(html);
        } else {
          $('#interviewsList').html(`
            <p class="text-gray-500 text-sm py-4">
              <i class="fas fa-calendar-alt mr-2"></i>No interviews scheduled for this job yet.
              <a href="<?= BASE_URL ?>/interview/add?job_id=${jobId}" class="text-blue-600 hover:text-blue-800">Add one now</a>
            </p>
          `);
        }
      },
      error: function() {
        $('#interviewsList').html('<p class="text-red-500 text-sm py-4">Error loading interviews</p>');
      }
    });
  }
});

function deleteInterview(id) {
  Swal.fire({
    title: 'Delete Interview?',
    text: 'Are you sure you want to delete this interview?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#000000',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = '<?= BASE_URL ?>/interview/delete?id=' + id;
    }
  });
}
</script>
