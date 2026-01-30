<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="google-signin-client_id"
    content="352624263944-608scprf410kp78hnq1t84c114731ptb.apps.googleusercontent.com">

  <title>Job Tracker | Login</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: radial-gradient(circle at top, #111827, #000000);
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4">

  <!-- Card -->
  <div class="w-full max-w-md bg-white/95 backdrop-blur-xl rounded-none shadow-2xl p-10 space-y-8">

    <!-- Header -->
    <div class="text-center space-y-3">
      <div class="w-12 h-12 mx-auto rounded-xl bg-black flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>
      </div>

      <h1 class="text-2xl font-semibold tracking-wide text-gray-900">
        Job Tracker
      </h1>
      <p class="text-xs uppercase tracking-widest text-gray-500">
        Admin Panel
      </p>
    </div>

    <!-- Form -->
    <form action="/jobtracker/public/auth/login" method="POST" class="space-y-6">

      <!-- Email -->
      <div>
        <input type="email" name="email" required
          class="w-full px-0 py-3 bg-transparent border-0 border-b border-gray-300
          focus:border-black focus:ring-0 text-sm placeholder-gray-400"
          placeholder="Email address">
      </div>

      <!-- Password -->
      <div>
        <input type="password" name="password" required
          class="w-full px-0 py-3 bg-transparent border-0 border-b border-gray-300
          focus:border-black focus:ring-0 text-sm placeholder-gray-400"
          placeholder="Password">
      </div>

      <!-- Button -->
      <button type="submit"
        class="w-full py-3 bg-black text-white text-xs tracking-widest uppercase
        hover:bg-gray-900 transition rounded-none">
        Sign In
      </button>

      <!-- Divider -->
      <div class="flex items-center gap-4">
        <div class="flex-1 h-px bg-gray-200"></div>
        <span class="text-xs text-gray-400 uppercase">or</span>
        <div class="flex-1 h-px bg-gray-200"></div>
      </div>

      <!-- Google Login -->
      <a href="/jobtracker/public/auth/googleLogin"
        class="w-full flex items-center justify-center gap-3 py-3 border border-gray-300
        rounded-none hover:bg-gray-50 transition text-sm font-medium text-gray-700">

        <img src="https://www.svgrepo.com/show/475656/google-color.svg"
          class="w-5 h-5" alt="Google">
        Continue with Google
      </a>

    </form>
  </div>

  <!-- Alerts -->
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
            timer: 3000
          });
        <?php endforeach; ?>
      <?php endif; ?>
    });
  </script>

</body>
</html>
