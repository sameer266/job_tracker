<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Admin Panel</title>

  <!-- Google Fonts - Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <!-- jQuery -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!--   Chart js -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.css">


  <!-- Data Tables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

  <style>
    /* Custom Scrollbar Styles */
    * {
      scrollbar-width: thin;
      scrollbar-color: #1f2937 #f3f4f6;
    }

    *::-webkit-scrollbar {
      width: 10px;
      height: 10px;
    }

    *::-webkit-scrollbar-track {
      background: #f3f4f6;
      border-radius: 5px;
    }

    *::-webkit-scrollbar-thumb {
      background: #1f2937;
      border-radius: 5px;
      border: 2px solid #f3f4f6;
    }

    *::-webkit-scrollbar-thumb:hover {
      background: #111827;
    }

    *::-webkit-scrollbar-track:horizontal {
      background: #f3f4f6;
    }

    *::-webkit-scrollbar-thumb:horizontal {
      background: #1f2937;
    }

    body {
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      text-rendering: optimizeLegibility;
    }
  </style>

</head>

<body class="flex flex-col min-h-screen font-sans">

  <!-- Include Navbar -->
  <?php if (file_exists(__DIR__ . '/../layouts/navbar.php')) include __DIR__ . '/../layouts/navbar.php'; ?>

  <div class="flex flex-1">
    <!-- Include Sidebar -->
    <?php if (file_exists(__DIR__ . '/../layouts/sidebar.php')) include __DIR__ . '/../layouts/sidebar.php'; ?>

    <main id="content" class="flex-1 ml-0 md:ml-64 mt-8 pt-16 px-4 md:px-8 overflow-y-auto min-h-screen transition-all duration-300">
      <!-- PAGE CONTENT -->
      <?php if (isset($content)) require $content; ?>
    </main>
  </div>

  <div id="overlay" class="overlay"></div>


  <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
  <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js"></script>

<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js"></script>

<script>
  // ========================
  // Firebase config
  // ========================
  const firebaseConfig = {
    apiKey: "AIzaSyDTM5MnJ-gtG6A90fLyyb7yxCO2u8fhXPU",
    authDomain: "sameer-baiju.firebaseapp.com",
    projectId: "sameer-baiju",
    storageBucket: "sameer-baiju.firebasestorage.app",
    messagingSenderId: "1071374841137",
    appId: "1:1071374841137:web:ddcdbe64416f9ebab36c10"
  };

  // Your VAPID key (directly here)
  const VAPID_KEY = "BE9RAbP_BE_pUkxoUTLlLwlF_rpvhY1APbXqVxahiYNLC8M2-SWfmpa7qWAhGF7R3DLX2RMQIaZCxFyYvJwcaEY";

  // Initialize Firebase
  firebase.initializeApp(firebaseConfig);
  const messaging = firebase.messaging();

  // ========================
  // Register Service Worker
  // ========================
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/jobtracker/public/firebase-messaging-sw.js')
      .then(registration => {
        console.log('[SW] Registered:', registration.scope);

        // Request notification permission
        return Notification.requestPermission().then(permission => {
          if (permission !== 'granted') throw new Error('Notification permission denied');
          console.log('[FCM] Notification permission granted');

          // Get FCM token
          return messaging.getToken({ vapidKey: VAPID_KEY, serviceWorkerRegistration: registration });
        });
      })
      .then(token => {
        console.log('[FCM] Token:', token);

        // Send token to backend
        const userId = <?= isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0 ?>;
        if (!userId) {
          console.warn('[FCM] User not logged in, token not saved');
          return;
        }

        return fetch('/jobtracker/public/notification/saveToken', {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: "token=" + encodeURIComponent(token) + "&user_id=" + userId
        });
      })
      .then(res => res.json())
      .then(data => console.log('[FCM] Save token response:', data))
      .catch(err => console.error('[FCM] Error:', err));
  }

  // ========================
  // Handle foreground messages
  // ========================
  messaging.onMessage(payload => {
    console.log('[FCM] Foreground message:', payload);

    const title = payload.notification?.title || 'Notification';
const options = {
  body: payload.notification?.body || '',
  icon: '/jobtracker/public/job-icon.webp',    
  badge: '/jobtracker/public/job-icon.webp',   
  data: payload.data || {},
  requireInteraction: true
};

    if (Notification.permission === 'granted') {
      new Notification(title, options);
    }
  });
</script>




  <script>
    $(document).ready(function() {
      $("#toggle-sidebar").on("click", function() {
        $("#sidebar").toggleClass("active");
        $("#overlay").toggleClass("active");
      });
      $("#overlay").on("click", function() {
        $("#sidebar").removeClass("active");
        $(this).removeClass("active");
      });

      const currentPath = window.location.pathname;
      $(".sidebar-link-base").each(function() {
        const linkPath = $(this).attr("href");
        if (currentPath === linkPath || (currentPath.startsWith(linkPath) && linkPath !== "/")) {
          $(this).addClass("sidebar-active");
          $(this).closest(".submenu").addClass("active").prev(".dropdown-toggle").addClass("sidebar-active");
        }
      });

      $(window).resize(function() {
        if ($(window).width() > 768) {
          $("#sidebar").removeClass("active");
          $("#overlay").removeClass("active");
        }
      });
    });
  </script>

  <!-- SweetAlert2  Messages -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      <?php if (!empty($messages)) : ?>
        <?php foreach ($messages as $message) : ?>
          Swal.fire({
            icon: "<?= $message['type'] ?? 'info'; ?>",
            title: "<?= addslashes($message['text']); ?>",
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
          });
        <?php endforeach; ?>
      <?php endif; ?>
    });
  </script>



</body>

</html>