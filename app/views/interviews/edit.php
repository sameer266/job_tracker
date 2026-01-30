<?php
$interview = $data['interview'] ?? [];
?>

<div class="max-w-2xl mx-auto p-6">

  <!-- Header -->
  <div class="mb-8">
    <a href="<?= BASE_URL ?>/interview/index"
       class="text-sm text-gray-600 hover:text-black inline-flex items-center gap-1 mb-4">
      <i class="fas fa-arrow-left"></i>
      Back to Interviews
    </a>
    <h1 class="text-2xl font-semibold text-black">Edit Interview</h1>
    <p class="text-sm text-gray-500">Update interview details</p>
  </div>

  <!-- Form Card -->
  <div class="border border-gray-800 rounded p-6">
    <form action="<?= BASE_URL ?>/interview/edit/<?= $interview['id'] ?? '' ?>" method="POST" class="space-y-6">

      <!-- Job Info (Read-only) -->
      <div class="bg-gray-50 border border-gray-200 rounded p-4 space-y-3">
        <div>
          <p class="text-xs text-gray-600 uppercase">Company</p>
          <p class="text-lg font-semibold text-black"><?= htmlspecialchars($interview['company_name'] ?? '') ?></p>
        </div>
        <div>
          <p class="text-xs text-gray-600 uppercase">Position</p>
          <p class="text-lg font-semibold text-black"><?= htmlspecialchars($interview['job_role'] ?? '') ?></p>
        </div>
        <div>
          <p class="text-xs text-gray-600 uppercase">Applied Date</p>
          <p class="text-sm text-gray-700"><?= date('d M Y', strtotime($interview['applied_date'] ?? '')) ?></p>
        </div>
      </div>

      <!-- Interview Date & Time -->
      <div>
        <label for="interview_datetime" class="block text-sm font-medium text-black mb-2">
          Interview Date & Time <span class="text-red-500">*</span>
        </label>
        <input type="datetime-local" id="interview_datetime" name="interview_datetime" required
               class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black"
               value="<?= date('Y-m-d\TH:i', strtotime($interview['interview_datetime'] ?? '')) ?>">
        <p class="text-xs text-gray-500 mt-1">Update the interview date and time</p>
      </div>

      <!-- Reminder Status -->
      <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <p class="text-sm font-medium text-black mb-3">Reminder Status</p>
        <div class="space-y-2 text-sm">
          <div class="flex items-center">
            <i class="fas <?= $interview['reminder_sent_day'] ? 'fa-check text-green-600' : 'fa-times text-gray-400' ?> mr-2"></i>
            <span class="text-gray-700">1 day before reminder: <?= $interview['reminder_sent_day'] ? 'Sent' : 'Pending' ?></span>
          </div>
          <div class="flex items-center">
            <i class="fas <?= $interview['reminder_sent_hour'] ? 'fa-check text-green-600' : 'fa-times text-gray-400' ?> mr-2"></i>
            <span class="text-gray-700">1 hour before reminder: <?= $interview['reminder_sent_hour'] ? 'Sent' : 'Pending' ?></span>
          </div>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex gap-4 pt-6 border-t border-gray-800">
        <button type="submit"
                class="flex-1 border border-black px-4 py-2 text-sm text-black hover:bg-black hover:text-white transition">
          Update Interview
        </button>
        <a href="<?= BASE_URL ?>/interview/index"
           class="flex-1 border border-gray-800 px-4 py-2 text-sm text-gray-700 hover:bg-gray-800 hover:text-white transition text-center">
          Cancel
        </a>
      </div>

    </form>
  </div>

</div>
