<?php
$interviews = $data['interviews'] ?? [];
$upcomingCount = $data['upcomingCount'] ?? 0;
$totalCount = $data['totalCount'] ?? 0;
?>

<div class="max-w-7xl mx-auto p-6">

  <!-- Header -->
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-semibold text-black">
        <i class="fas fa-calendar mr-3"></i>Interviews
      </h1>
      <p class="text-sm text-gray-500 mt-2">
        Total: <span class="font-medium text-black"><?= $totalCount ?></span> | 
        Upcoming: <span class="font-medium text-black"><?= $upcomingCount ?></span>
      </p>
    </div>

    <a href="<?= BASE_URL ?>/interview/add"
       class="border border-black px-4 py-2 text-sm text-black hover:bg-black hover:text-white transition">
      + Schedule Interview
    </a>
  </div>

  <!-- Table -->
  <div class="border border-gray-800 rounded p-4">
    <div class="overflow-x-auto">
      <table id="interviewsTable" class="w-full text-sm">
        <thead class="border-b border-gray-800">
          <tr>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Company</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Position</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Applied</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Interview Date & Time</th>
            <th class="px-6 py-3 text-left text-xs uppercase text-gray-600">Status</th>
            <th class="px-6 py-3 text-center text-xs uppercase text-gray-600">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
          <?php if (!empty($interviews)): ?>
            <?php foreach ($interviews as $interview): ?>
              <?php
                $interviewDate = new DateTime($interview['interview_datetime'] ?? '');
                $today = new DateTime();
                $isPast = $today > $interviewDate;
                $isToday = $today->format('Y-m-d') === $interviewDate->format('Y-m-d');
                $daysFromNow = $today->diff($interviewDate)->days;
              ?>
              <tr class="hover:bg-gray-50 transition <?= $isPast ? 'bg-gray-50 opacity-75' : '' ?>">
                <td class="px-6 py-4 font-medium text-black">
                  <?= htmlspecialchars($interview['company_name'] ?? '') ?>
                </td>

                <td class="px-6 py-4 text-gray-700">
                  <?= htmlspecialchars($interview['job_role'] ?? '') ?>
                </td>

                <td class="px-6 py-4 text-gray-600">
                  <?= date('d M Y', strtotime($interview['applied_date'] ?? '')) ?>
                </td>

                <td class="px-6 py-4 text-gray-600">
                  <div class="flex items-center gap-2">
                    <i class="fas fa-calendar-alt text-gray-600"></i>
                    <?= $interviewDate->format('d M Y, g:i A') ?>
                  </div>
                  <?php if (!$isPast): ?>
                    <p class="text-xs text-gray-500 mt-1">
                      <?php if ($isToday): ?>
                        <span class="text-blue-600 font-medium">Today</span>
                      <?php else: ?>
                        In <?= $daysFromNow ?> days
                      <?php endif; ?>
                    </p>
                  <?php else: ?>
                    <p class="text-xs text-gray-500 mt-1">Completed</p>
                  <?php endif; ?>
                </td>

                <td class="px-6 py-4">
                  <div class="space-y-2 text-xs">
                    <div class="flex items-center gap-2">
                      <i class="fas <?= $interview['reminder_sent_day'] ? 'fa-check text-green-600' : 'fa-clock text-gray-400' ?> w-4"></i>
                      <span class="text-gray-700">1 day before: <?= $interview['reminder_sent_day'] ? 'Sent' : 'Pending' ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                      <i class="fas <?= $interview['reminder_sent_hour'] ? 'fa-check text-green-600' : 'fa-clock text-gray-400' ?> w-4"></i>
                      <span class="text-gray-700">1 hour before: <?= $interview['reminder_sent_hour'] ? 'Sent' : 'Pending' ?></span>
                    </div>
                  </div>
                </td>

                <td class="px-6 py-4 text-center space-x-4">
                  <a href="<?= BASE_URL ?>/interview/edit/<?= $interview['id'] ?>"
                     class="text-black hover:text-gray-600 inline-block">
                    <i class="fas fa-edit"></i>
                  </a>

                  <button onclick="deleteInterview(<?= $interview['id'] ?>)"
                          class="text-black hover:text-gray-600 inline-block">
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
  $('#interviewsTable').DataTable({
    pageLength: 10,
    language: {
      search: 'Search:',
      lengthMenu: 'Show _MENU_',
      info: '_START_–_END_ of _TOTAL_',
      infoEmpty: 'No entries'
    },
    columnDefs: [
      { orderable: false, targets: 5 }
    ],
    order: [[3, 'asc']] // Sort by interview date by default
  });
});

function deleteInterview(id) {
  Swal.fire({
    title: 'Cancel Interview?',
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
