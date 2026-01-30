<?php
$messages = $data['messages'] ?? [];
?>

<div class="max-w-7xl mx-auto p-6">

  <!-- Page Header -->
  <div class="mb-8">
    <a href="<?= BASE_URL ?>/jobs/list"
       class="text-sm text-gray-600 hover:text-black inline-flex items-center gap-1 mb-4">
      <i class="fas fa-arrow-left"></i>
      Back to Jobs
    </a>
    <h1 class="text-2xl font-semibold text-black">Add New Job Application</h1>
    <p class="text-sm text-gray-500">Fill in the details of your job application</p>
  </div>

  <!-- Messages Display -->
  <?php if (!empty($messages)): ?>
    <div class="mb-6 space-y-4">
      <?php foreach ($messages as $msg): ?>
        <div class="p-4 border <?= $msg['type'] === 'success' ? 'bg-green-50 border-green-200 text-green-800' : 'bg-red-50 border-red-200 text-red-800' ?>" role="alert">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <?php if ($msg['type'] === 'success'): ?>
                <i class="fas fa-check-circle text-lg mr-3"></i>
              <?php else: ?>
                <i class="fas fa-exclamation-circle text-lg mr-3"></i>
              <?php endif; ?>
            </div>
            <div>
              <h3 class="font-medium"><?= ucfirst($msg['type']) ?></h3>
              <p class="text-sm mt-1"><?= htmlspecialchars($msg['text']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Form Card -->
  <div class="border border-gray-800 rounded p-6">
    
    <form action="<?= BASE_URL ?>/job/add" method="POST" class="space-y-6">
      
      <!-- Company Name -->
      <div>
        <label for="company" class="block text-sm font-medium text-black mb-2">
          Company Name <span class="text-red-500">*</span>
        </label>
        <input type="text" id="company" name="company" required 
               class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black"
               placeholder="Enter company name">
      </div>

      <!-- Position/Role -->
      <div>
        <label for="role" class="block text-sm font-medium text-black mb-2">
          Position/Role <span class="text-red-500">*</span>
        </label>
        <input type="text" id="role" name="role" required
               class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black"
               placeholder="Enter job position">
      </div>

      <!-- Applied Date -->
      <div>
        <label for="applied_date" class="block text-sm font-medium text-black mb-2">
          Applied Date <span class="text-red-500">*</span>
        </label>
        <input type="date" id="applied_date" name="applied_date" required
               class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black"
               value="<?= date('Y-m-d') ?>">
      </div>

      <!-- HR Email -->
      <div>
        <label for="hr_email" class="block text-sm font-medium text-black mb-2">
          HR Email
        </label>
        <input type="email" id="hr_email" name="hr_email"
               class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black"
               placeholder="Enter HR email address (optional)">
      </div>

      <!-- Follow-up Days -->
      <div>
        <label for="follow_up_days" class="block text-sm font-medium text-black mb-2">
          Follow-up Days <span class="text-red-500">*</span>
        </label>
        <input type="number" id="follow_up_days" name="follow_up_days" required min="1" max="365"
               class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black"
               placeholder="Enter number of days to follow up"
               value="7">
        <p class="text-xs text-gray-500 mt-1">How many days before follow-up is needed? (Default: 7 days)</p>
      </div>

      <!-- Status -->
      <div>
        <label for="status" class="block text-sm font-medium text-black mb-2">
          Initial Status
        </label>
        <select id="status" name="status"
                class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black">
          <option value="Applied" selected>Applied</option>
          <option value="Interview Scheduled">Interview Scheduled</option>
          <option value="Selected">Selected</option>
          <option value="Rejected">Rejected</option>
        </select>
        <p class="text-xs text-gray-500 mt-1">Default status is "Applied"</p>
      </div>

      <!-- Interview DateTime (Conditional) -->
      <div id="interview_datetime_field" class="hidden">
        <label for="interview_datetime" class="block text-sm font-medium text-black mb-2">
          Interview Date & Time
        </label>
        <input type="datetime-local" id="interview_datetime" name="interview_datetime"
               class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black">
        <p class="text-xs text-gray-500 mt-1">Schedule interview (optional)</p>
      </div>

      <!-- Form Actions -->
      <div class="flex gap-4 pt-6 border-t border-gray-800">
        <button type="submit" class="flex-1 border border-black px-4 py-2 text-sm text-black hover:bg-black hover:text-white transition">
          Save Job Application
        </button>
        <a href="<?= BASE_URL ?>/job/index" class="flex-1 border border-gray-800 px-4 py-2 text-sm text-gray-700 hover:bg-gray-800 hover:text-white transition text-center">
          Cancel
        </a>
      </div>

    </form>

  </div>

</div>

<script>
$(document).ready(function() {
  // Toggle interview datetime field based on status
  $('#status').change(function() {
    if ($(this).val() === 'Interview Scheduled') {
      $('#interview_datetime_field').removeClass('hidden');
    } else {
      $('#interview_datetime_field').addClass('hidden');
      $('#interview_datetime').val('');
    }
  });

  // Check initial state
  if ($('#status').val() === 'Interview Scheduled') {
    $('#interview_datetime_field').removeClass('hidden');
  }
});
</script>