<?php

?>
<aside id="sidebar"
  class="bg-white border-r border-gray-300 w-[240px] fixed inset-y-0 left-0 transform transition-transform duration-300 md:translate-x-0 -translate-x-full z-30 flex flex-col pb-6"
  aria-label="Main navigation">

  <!-- Logo -->
  <div class="px-0 py-0 h-14 flex items-center border-b border-gray-300">
    <a href="<?= BASE_URL ?>/dashboard/index"
      class="flex items-center justify-center w-full h-full text-white hover:text-blue-500 transition"
      aria-label="Dashboard">

      <i class="fa-solid fa-briefcase text-black text-xl"></i>

    </a>
  </div>


  <!-- Navigation -->
  <nav class="flex-grow overflow-y-auto py-2 text-sm">
    <ul class="space-y-0 px-1">

      <!-- Dashboard -->
      <li>
        <a href="<?= BASE_URL ?>/dashboard/index"
          class="sidebar-link-base flex items-center px-3 py-2 rounded font-medium transition-all duration-200 text-gray-700 hover:bg-gray-100">
          <i class="fas fa-tachometer-alt w-5 text-center mr-3 text-gray-600"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <!-- Jobs Section -->
      <li>
        <button class="dropdown-toggle w-full flex items-center justify-between px-3 py-2 rounded font-medium transition-all duration-200 text-gray-700 hover:bg-gray-100 group"
          aria-expanded="false" aria-controls="jobs-submenu">
          <span class="flex items-center">
            <i class="fas fa-briefcase w-5 text-center mr-3 text-gray-600"></i>
            <span>Jobs</span>
          </span>
          <i class="fas fa-chevron-right w-4 transform transition-transform duration-200 group-aria-expanded:rotate-90 text-gray-500"></i>
        </button>
        <ul id="jobs-submenu" class="submenu hidden space-y-0 pl-4 mt-0">
          <li>
            <a href="<?= BASE_URL ?>/job/index"
              class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs">
              <i class="fas fa-list w-4 text-center mr-2 text-gray-500"></i>
              All Jobs
            </a>
          </li>
          <li>
            <a href="<?= BASE_URL ?>/job/add"
              class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs">
              <i class="fas fa-plus w-4 text-center mr-2 text-gray-500"></i>
              Add Job
            </a>
          </li>
          <li>
            <a href="<?= BASE_URL ?>/job/pending"
              class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs">
              <i class="fas fa-clock w-4 text-center mr-2 text-gray-500"></i>
              Pending
            </a>
          </li>
          <li>
            <a href="<?= BASE_URL ?>/job/interview"
              class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs">
              <i class="fas fa-calendar-check w-4 text-center mr-2 text-gray-500"></i>
              Interviews
            </a>
          </li>
        </ul>
      </li>

      <!-- Applications Section -->
      <li>
        <button class="dropdown-toggle w-full flex items-center justify-between px-3 py-2 rounded font-medium transition-all duration-200 text-gray-700 hover:bg-gray-100 group"
          aria-expanded="false" aria-controls="applications-submenu">
          <span class="flex items-center">
            <i class="fas fa-file-alt w-5 text-center mr-3 text-gray-600"></i>
            <span>Applications</span>
          </span>
          <i class="fas fa-chevron-right w-4 transform transition-transform duration-200 group-aria-expanded:rotate-90 text-gray-500"></i>
        </button>
        <ul id="applications-submenu" class="submenu hidden space-y-0 pl-4 mt-0">
          <?php
            if (isset($_SESSION['user_id']) && isset($GLOBALS['jobModel'])) {
            $jobModel = $GLOBALS['jobModel'];
            $acceptedCount = $jobModel->countJobsByStatus('selected') ?? 0;
            $rejectedCount = $jobModel->countJobsByStatus('rejected') ?? 0;
            $pendingCount = $jobModel->countJobsByStatus('applied') ?? 0;
            ?>
            <li>
              <a href="<?= BASE_URL ?>/job/accepted"
                class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs flex items-center justify-between">
                <span class="flex items-center">
                  <i class="fas fa-check-circle w-4 text-center mr-2 text-black"></i>
                  Accepted
                </span>
                <span class="text-xs bg-black text-white px-1.5 py-0.5 rounded">
                  <?php echo $acceptedCount; ?>
                </span>
              </a>
            </li>
            <li>
              <a href="<?= BASE_URL ?>/job/rejected"
                class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs flex items-center justify-between">
                <span class="flex items-center">
                  <i class="fas fa-times-circle w-4 text-center mr-2 text-black"></i>
                  Rejected
                </span>
                <span class="text-xs bg-black text-white px-1.5 py-0.5 rounded">
                  <?php echo $rejectedCount; ?>
                </span>
              </a>
            </li>
            <li>
              <a href="<?= BASE_URL ?>/job/pending"
                class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs flex items-center justify-between">
                <span class="flex items-center">
                  <i class="fas fa-hourglass-end w-4 text-center mr-2 text-black "></i>
                  Pending
                </span>
                <span class="text-xs bg-black text-white px-1.5 py-0.5 rounded">
                  <?php echo $pendingCount; ?>
                </span>
              </a>
            </li>
          <?php } ?>
        </ul>
      </li>

      <!-- Follow-ups -->
      <li>
        <a href="<?= BASE_URL ?>/job/followups"
          class="sidebar-link-base flex items-center justify-between px-3 py-2 rounded font-medium transition-all duration-200 text-gray-700 hover:bg-gray-100">
          <span class="flex items-center">
            <i class="fas fa-bell w-5 text-center mr-3 text-gray-600"></i>
            <span>Follow-Ups</span>
          </span>
          <?php
          if (isset($_SESSION['user_id']) && isset($GLOBALS['jobModel'])) {
            $jobModel = $GLOBALS['jobModel'];
            $followupCount = $jobModel->countFollowUps();
            if ($followupCount > 0) {
          ?>
              <span class="text-xs bg-red-600 text-white px-1.5 py-0.5 rounded font-semibold">
                <?php echo $followupCount; ?>
              </span>
          <?php
            }
          }
          ?>
        </a>
      </li>

      <!-- Interviews Section -->
      <li>
        <a href="<?= BASE_URL ?>/interview/index"
          class="sidebar-link-base flex items-center justify-between px-3 py-2 rounded font-medium transition-all duration-200 text-gray-700 hover:bg-gray-100">
          <span class="flex items-center">
            <i class="fas fa-calendar-alt w-5 text-center mr-3 text-gray-600"></i>
            <span>Interviews</span>
          </span>
          <?php
          if (isset($_SESSION['user_id']) && isset($GLOBALS['interviewModel'])) {
            try {
              $interviewModel = $GLOBALS['interviewModel'];
              $upcomingCount = count($interviewModel->getUpcomingInterviews());
              if ($upcomingCount > 0) {
          ?>
                <span class="text-xs bg-blue-600 text-white px-1.5 py-0.5 rounded font-semibold">
                  <?php echo $upcomingCount; ?>
                </span>
          <?php
              }
            } catch (Exception $e) {
              // Silently handle error if interview model not available
            }
          }
          ?>
        </a>
      </li>

      <!-- Reports Section -->
      <li>
        <button class="dropdown-toggle w-full flex items-center justify-between px-3 py-2 rounded font-medium transition-all duration-200 text-gray-700 hover:bg-gray-100 group"
          aria-expanded="false" aria-controls="reports-submenu">
          <span class="flex items-center">
            <i class="fas fa-chart-line w-5 text-center mr-3 text-gray-600"></i>
            <span>Reports</span>
          </span>
          <i class="fas fa-chevron-right w-4 transform transition-transform duration-200 group-aria-expanded:rotate-90 text-gray-500"></i>
        </button>
        <ul id="reports-submenu" class="submenu hidden space-y-0 pl-4 mt-0">
          <li>
            <a href="<?= BASE_URL ?>/reports/overview"
              class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs">
              <i class="fas fa-chart-pie w-4 text-center mr-2 text-gray-500"></i>
              Overview
            </a>
          </li>
          <!-- <li>
            <a href="<?= BASE_URL ?>/reports/monthly"
              class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs">
              <i class="fas fa-calendar w-4 text-center mr-2 text-gray-500"></i>
              Monthly
            </a>
          </li> -->
          <li>
            <a href="<?= BASE_URL ?>/reports/statistics"
              class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs">
              <i class="fas fa-bar-chart w-4 text-center mr-2 text-gray-500"></i>
              Statistics
            </a>
          </li>
        </ul>
      </li>

      <!-- Settings Section -->
      <li>
        <button class="dropdown-toggle w-full flex items-center justify-between px-3 py-2 rounded font-medium transition-all duration-200 text-gray-700 hover:bg-gray-100 group"
          aria-expanded="false" aria-controls="settings-submenu">
          <span class="flex items-center">
            <i class="fas fa-cog w-5 text-center mr-3 text-gray-600"></i>
            <span>Settings</span>
          </span>
          <i class="fas fa-chevron-right w-4 transform transition-transform duration-200 group-aria-expanded:rotate-90 text-gray-500"></i>
        </button>
        <ul id="settings-submenu" class="submenu hidden space-y-0 pl-4 mt-0">
          <li>
            <a href="<?= BASE_URL ?>/profile/index"
              class="sidebar-link-base block px-3 py-1.5 rounded text-gray-600 hover:bg-gray-100 transition-all duration-200 text-xs">
              <i class="fas fa-user w-4 text-center mr-2 text-gray-500"></i>
              Profile
            </a>
          </li>
        
        </ul>
      </li>

      <!-- Logout -->
      <li class="mt-auto border-t border-gray-300 pt-2 px-0">
        <a href="<?= BASE_URL ?>/auth/logout"
          class="flex items-center px-3 py-2 rounded text-red-600 font-medium hover:bg-red-50 transition-all duration-200">
          <i class="fas fa-sign-out-alt w-5 text-center mr-3"></i>
          Logout
        </a>
      </li>

    </ul>
  </nav>

</aside>

<!-- Mobile overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:hidden"></div>

<script>
$(function () {

  const $sidebar = $('#sidebar');
  const $overlay = $('#sidebar-overlay');
  const $menuBtn = $('#mobile-menu-button');

  /* =========================
     Mobile sidebar toggle
  ========================== */
  $menuBtn.on('click', function () {
    $sidebar.toggleClass('-translate-x-full');
    $overlay.toggleClass('hidden');
    $('body').toggleClass('overflow-hidden');

    $(this).find('i')
      .toggleClass('fa-bars fa-times');
  });

  $overlay.on('click', function () {
    $sidebar.addClass('-translate-x-full');
    $overlay.addClass('hidden');
    $('body').removeClass('overflow-hidden');

    $menuBtn.find('i')
      .removeClass('fa-times')
      .addClass('fa-bars');
  });

  /* =========================
     Dropdown toggle
  ========================== */
  $('.dropdown-toggle').on('click', function (e) {
    e.preventDefault();

    const $submenu = $(this).next('.submenu');
    const $icon = $(this).find('.fa-chevron-right');

    $submenu.slideToggle(150);
    $icon.toggleClass('rotate-90');
  });

  /* =========================
     Active link detection
     (GRAY ACTIVE STYLE)
  ========================== */
  const currentPath = window.location.pathname;

  $('.sidebar-link-base').each(function () {
    const href = $(this).attr('href');
    if (!href) return;

    const cleanHref = href.replace(/.*\/jobtracker\/public/, '');

    if (currentPath.includes(cleanHref)) {

      // Active link style (GRAY)
      $(this)
        .addClass('bg-gray-200 text-gray-900 font-semibold')
        .removeClass('text-gray-700 hover:bg-gray-100');

      // Open parent submenu
      const $submenu = $(this).closest('.submenu');
      if ($submenu.length) {
        $submenu.show();

        const $toggle = $submenu.prev('.dropdown-toggle');
        $toggle
          .addClass('bg-gray-200 text-gray-900')
          .find('.fa-chevron-right')
          .addClass('rotate-90');
      }
    }
  });

});
</script>
