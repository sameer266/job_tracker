<?php
$user = $data['user'] ?? [];
$messages = $data['messages'] ?? [];
?>

<div class="max-w-4xl mx-auto p-6">

  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-3xl font-semibold text-black">Profile Settings</h1>
    <p class="text-sm text-gray-500 mt-2">Manage your account information</p>
  </div>


  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Sidebar Navigation -->
    <div class="lg:col-span-1">
      <div class="border border-gray-200 rounded-lg overflow-hidden">
        <div class="bg-gray-50 px-4 py-3 border-b">
          <h3 class="font-semibold text-black text-sm uppercase">Account</h3>
        </div>
        <nav class="divide-y">
          <a href="<?= BASE_URL ?>/profile/index" class="block px-4 py-3 text-sm text-black font-medium bg-gray-100 hover:bg-gray-200">
            <i class="fas fa-user mr-2"></i> Profile
          </a>
          <a href="<?= BASE_URL ?>/profile/resetPassword" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
            <i class="fas fa-lock mr-2"></i> Change Password
          </a>
     
        </nav>
      </div>
    </div>

    <!-- Profile Form -->
    <div class="lg:col-span-2">
      <div class="border border-gray-800 rounded p-6">

        <h2 class="text-xl font-semibold text-black mb-6">Personal Information</h2>

        <form action="<?= BASE_URL ?>/profile/update" method="POST" class="space-y-6">

          <!-- Full Name -->
          <div>
            <label for="name" class="block text-sm font-medium text-black mb-2">
              Full Name <span class="text-red-500">*</span>
            </label>
            <input type="text" id="name" name="name" required
                   class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black"
                   value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                   placeholder="Enter your full name">
          </div>

          <!-- Email Address -->
          <div>
            <label for="email" class="block text-sm font-medium text-black mb-2">
              Email Address <span class="text-red-500">*</span>
            </label>
            <input type="email" id="email" name="email" required
                   class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black"
                   value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                   placeholder="Enter your email address">
            <p class="text-xs text-gray-500 mt-1">We'll use this for login and notifications</p>
          </div>

          <!-- Account Created -->
          <div>
            <label class="block text-sm font-medium text-black mb-2">
              Account Created
            </label>
            <div class="px-4 py-2 bg-gray-50 border border-gray-200 rounded text-sm text-gray-700">
              <?= date('F d, Y g:i A', strtotime($user['created_at'] ?? '')) ?>
            </div>
          </div>

 

          <!-- Form Actions -->
          <div class="flex gap-4 pt-6 border-t border-gray-800">
            <button type="submit"
                    class="flex-1 border border-black px-4 py-2 text-sm text-black hover:bg-black hover:text-white transition">
              Save Changes
            </button>
            <a href="<?= BASE_URL ?>/dashboard/index"
               class="flex-1 border border-gray-800 px-4 py-2 text-sm text-gray-700 hover:bg-gray-800 hover:text-white transition text-center">
              Cancel
            </a>
          </div>

        </form>

      </div>

 

    </div>

  </div>

</div>
