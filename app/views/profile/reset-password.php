<?php
$messages = $data['messages'] ?? [];
?>

<div class="max-w-4xl mx-auto p-6">

  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-3xl font-semibold text-black">Change Password</h1>
    <p class="text-sm text-gray-500 mt-2">Update your account password</p>
  </div>



  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Sidebar Navigation -->
    <div class="lg:col-span-1">
      <div class="border border-gray-200 rounded-lg overflow-hidden">
        <div class="bg-gray-50 px-4 py-3 border-b">
          <h3 class="font-semibold text-black text-sm uppercase">Account</h3>
        </div>
        <nav class="divide-y">
          <a href="<?= BASE_URL ?>/profile/index" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
            <i class="fas fa-user mr-2"></i> Profile
          </a>
          <a href="<?= BASE_URL ?>/profile/resetPasswored" class="block px-4 py-3 text-sm text-black font-medium bg-gray-100 hover:bg-gray-200">
            <i class="fas fa-lock mr-2"></i> Change Password
          </a>
     
        </nav>
      </div>
    </div>

    <!-- Password Reset Form -->
    <div class="lg:col-span-2">
      <div class="border border-gray-800 rounded p-6">

        <h2 class="text-xl font-semibold text-black mb-6">Update Your Password</h2>

        <form action="<?= BASE_URL ?>/profile/updatePassword" method="POST" class="space-y-6">

          <!-- Current Password -->
          <div>
            <label for="current_password" class="block text-sm font-medium text-black mb-2">
              Current Password <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <input type="password" id="current_password" name="current_password" required
                     class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black pr-10"
                     placeholder="Enter your current password">
              <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600 hover:text-gray-900"
                      onclick="togglePasswordVisibility('current_password')">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <!-- New Password -->
          <div>
            <label for="new_password" class="block text-sm font-medium text-black mb-2">
              New Password <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <input type="password" id="new_password" name="new_password" required
                     class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black pr-10"
                     placeholder="Enter your new password"
                     onchange="checkPasswordStrength()">
              <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600 hover:text-gray-900"
                      onclick="togglePasswordVisibility('new_password')">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <p class="text-xs text-gray-500 mt-1">Minimum 6 characters</p>
          </div>

          <!-- Password Strength Indicator -->
          <div id="password-strength" class="hidden">
            <div class="flex items-center gap-2 mb-2">
              <div class="flex-1 h-2 bg-gray-200 rounded overflow-hidden">
                <div id="strength-bar" class="h-full w-0 bg-red-500 transition-all duration-300"></div>
              </div>
              <span id="strength-text" class="text-xs font-medium text-red-600">Weak</span>
            </div>
            <ul class="text-xs text-gray-600 space-y-1">
              <li><i id="req-length" class="fas fa-circle-xmark text-red-500 mr-2"></i>At least 6 characters</li>
              <li><i id="req-uppercase" class="fas fa-circle-xmark text-red-500 mr-2"></i>One uppercase letter</li>
              <li><i id="req-number" class="fas fa-circle-xmark text-red-500 mr-2"></i>One number</li>
            </ul>
          </div>

          <!-- Confirm Password -->
          <div>
            <label for="confirm_password" class="block text-sm font-medium text-black mb-2">
              Confirm New Password <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <input type="password" id="confirm_password" name="confirm_password" required
                     class="w-full px-4 py-2 border border-gray-800 text-sm focus:outline-none focus:border-black pr-10"
                     placeholder="Confirm your new password">
              <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600 hover:text-gray-900"
                      onclick="togglePasswordVisibility('confirm_password')">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <!-- Password Match Check -->
          <div id="password-match" class="hidden">
            <div class="flex items-center gap-2 p-3 rounded text-sm"
                 id="match-status">
            </div>
          </div>


          <!-- Form Actions -->
          <div class="flex gap-4 pt-6 border-t border-gray-800">
            <button type="submit"
                    class="flex-1 border border-black px-4 py-2 text-sm text-black hover:bg-black hover:text-white transition">
              Update Password
            </button>
            <a href="<?= BASE_URL ?>/profile/index"
               class="flex-1 border border-gray-800 px-4 py-2 text-sm text-gray-700 hover:bg-gray-800 hover:text-white transition text-center">
              Cancel
            </a>
          </div>

        </form>

      </div>
    </div>

  </div>

</div>

<script>
function togglePasswordVisibility(fieldId) {
  const field = document.getElementById(fieldId);
  const icon = event.target.closest('button').querySelector('i');
  
  if (field.type === 'password') {
    field.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    field.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}

function checkPasswordStrength() {
  const password = document.getElementById('new_password').value;
  const strengthBar = document.getElementById('strength-bar');
  const strengthText = document.getElementById('strength-text');
  const strengthDiv = document.getElementById('password-strength');
  
  if (password.length === 0) {
    strengthDiv.classList.add('hidden');
    return;
  }
  
  strengthDiv.classList.remove('hidden');
  
  let strength = 0;
  let strengthLevel = 'Weak';
  let color = 'bg-red-500';
  
  // Check length
  if (password.length >= 6) {
    strength += 20;
    document.getElementById('req-length').classList.remove('text-red-500');
    document.getElementById('req-length').classList.add('text-green-500');
    document.getElementById('req-length').classList.remove('fa-circle-xmark');
    document.getElementById('req-length').classList.add('fa-circle-check');
  }
  
  // Check uppercase
  if (/[A-Z]/.test(password)) {
    strength += 20;
    document.getElementById('req-uppercase').classList.remove('text-red-500');
    document.getElementById('req-uppercase').classList.add('text-green-500');
    document.getElementById('req-uppercase').classList.remove('fa-circle-xmark');
    document.getElementById('req-uppercase').classList.add('fa-circle-check');
  }
  
  // Check number
  if (/[0-9]/.test(password)) {
    strength += 20;
    document.getElementById('req-number').classList.remove('text-red-500');
    document.getElementById('req-number').classList.add('text-green-500');
    document.getElementById('req-number').classList.remove('fa-circle-xmark');
    document.getElementById('req-number').classList.add('fa-circle-check');
  }
  
  // Check special characters
  if (/[!@#$%^&*]/.test(password)) {
    strength += 20;
  }
  
  // Check length > 12
  if (password.length > 12) {
    strength += 20;
  }
  
  // Determine level
  if (strength < 40) {
    strengthLevel = 'Weak';
    color = 'bg-red-500';
  } else if (strength < 60) {
    strengthLevel = 'Fair';
    color = 'bg-yellow-500';
  } else if (strength < 80) {
    strengthLevel = 'Good';
    color = 'bg-blue-500';
  } else {
    strengthLevel = 'Strong';
    color = 'bg-green-500';
  }
  
  strengthBar.className = `h-full ${color} transition-all duration-300`;
  strengthBar.style.width = strength + '%';
  strengthText.textContent = strengthLevel;
  strengthText.className = 'text-xs font-medium ' + (
    strength < 40 ? 'text-red-600' :
    strength < 60 ? 'text-yellow-600' :
    strength < 80 ? 'text-blue-600' :
    'text-green-600'
  );
  
  // Check password match
  checkPasswordMatch();
}

function checkPasswordMatch() {
  const newPassword = document.getElementById('new_password').value;
  const confirmPassword = document.getElementById('confirm_password').value;
  const matchDiv = document.getElementById('password-match');
  const matchStatus = document.getElementById('match-status');
  
  if (confirmPassword.length === 0) {
    matchDiv.classList.add('hidden');
    return;
  }
  
  matchDiv.classList.remove('hidden');
  
  if (newPassword === confirmPassword) {
    matchStatus.className = 'flex items-center gap-2 p-3 rounded text-sm bg-green-50 border border-green-200 text-green-800';
    matchStatus.innerHTML = '<i class="fas fa-check-circle text-green-600 mr-2"></i>Passwords match!';
  } else {
    matchStatus.className = 'flex items-center gap-2 p-3 rounded text-sm bg-red-50 border border-red-200 text-red-800';
    matchStatus.innerHTML = '<i class="fas fa-times-circle text-red-600 mr-2"></i>Passwords do not match';
  }
}

// Real-time matching check
document.getElementById('confirm_password').addEventListener('input', checkPasswordMatch);
</script>
