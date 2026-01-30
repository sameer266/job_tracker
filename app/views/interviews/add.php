<?php
$jobs = $data['jobs'] ?? [];
$selected_job_id = $data['selected_job_id'] ?? null;
?>

<div class="max-w-2xl mx-auto p-6">

  <!-- Header -->
  <div class="mb-8">
    <a href="<?= BASE_URL ?>/interview/index"
       class="text-sm text-gray-600 hover:text-black inline-flex items-center gap-1 mb-4">
      <i class="fas fa-arrow-left"></i>
      Back to Interviews
    </a>
    <h1 class="text-2xl font-semibold text-black">Schedule Interview</h1>
    <p class="text-sm text-gray-500">Add a new interview for a job application</p>
  </div>

  <!-- Form Card -->
  <div class="border border-gray-800 rounded p-6">
    <form action="<?= BASE_URL ?>/interview/add" method="POST" class="space-y-6">

      <!-- Job Selection -->
      <div>
        <label for="job_id" class="block text-sm font-medium text-black mb-2">
          Job Application <span class="text-red-500">*</span>
        </label>
        <select id="job_id" name="job_id" required
                class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black">
          <option value="">-- Select a job application --</option>
          <?php foreach ($jobs as $job): ?>
            <option value="<?= $job['id'] ?>" 
                    <?= ($selected_job_id == $job['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($job['company_name']) ?> - <?= htmlspecialchars($job['job_role']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <p class="text-xs text-gray-500 mt-1">Select the job for which you want to schedule an interview</p>
      </div>

      <!-- Interview Date & Time -->
      <div>
        <label for="interview_datetime" class="block text-sm font-medium text-black mb-2">
          Interview Date & Time <span class="text-red-500">*</span>
        </label>
        <input type="datetime-local" id="interview_datetime" name="interview_datetime" required
               class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black">
        <p class="text-xs text-gray-500 mt-1">When is your interview scheduled?</p>
      </div>

      <!-- Info Box -->
      <div class="bg-blue-50 border border-blue-200 rounded p-4">
        <p class="text-sm text-blue-800">
          <i class="fas fa-info-circle mr-2"></i>
          You can add multiple interviews for the same job application if you have multiple rounds.
        </p>
      </div>

      <!-- Form Actions -->
      <div class="flex gap-4 pt-6 border-t border-gray-800">
        <button type="submit"
                class="flex-1 border border-black px-4 py-2 text-sm text-black hover:bg-black hover:text-white transition">
          Schedule Interview
        </button>
        <a href="<?= BASE_URL ?>/interview/index"
           class="flex-1 border border-gray-800 px-4 py-2 text-sm text-gray-700 hover:bg-gray-800 hover:text-white transition text-center">
          Cancel
        </a>
      </div>

    </form>
  </div>

</div>
