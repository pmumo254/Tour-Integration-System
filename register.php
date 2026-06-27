<?php include __DIR__ . '/includes/header.php'; ?>
<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>

<?php $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php'; ?>

<section class="max-w-md mx-auto">
  <h1 class="text-2xl font-bold mb-4">Register</h1>
  <form class="space-y-3" onsubmit="return false;">
    <div class="mb-4">
      <label class="flex items-center gap-2 mb-2">
        <input type="radio" name="user_type" value="tourist" id="user_type_tourist" checked class="border rounded">
        <span class="text-sm text-gray-600">Tourist</span>
      </label>
      <label class="flex items-center gap-2">
        <input type="radio" name="user_type" value="service_provider" id="user_type_provider" class="border rounded">
        <span class="text-sm text-gray-600">Service Provider</span>
      </label>
    </div>
    
    <label class="grid gap-1">
      <span class="text-sm text-gray-600">Full name</span>
      <input id="full_name" class="border rounded px-3 py-2" required>
    </label>
    
    <div id="company_name_group" class="hidden">
      <label class="grid gap-1">
        <span class="text-sm text-gray-600">Company Name</span>
        <input id="company_name" class="border rounded px-3 py-2">
      </label>
      <label class="grid gap-1">
        <span class="text-sm text-gray-600">Business License</span>
        <input id="business_license" class="border rounded px-3 py-2">
      </label>
      <label class="grid gap-1">
        <span class="text-sm text-gray-600">Tax ID</span>
        <input id="tax_id" class="border rounded px-3 py-2">
      </label>
      <label class="grid gap-1">
        <span class="text-sm text-gray-600">Address</span>
        <textarea id="address" class="border rounded px-3 py-2" rows="2"></textarea>
      </label>
      <label class="grid gap-1">
        <span class="text-sm text-gray-600">City</span>
        <input id="city" class="border rounded px-3 py-2">
      </label>
      <label class="grid gap-1">
        <span class="text-sm text-gray-600">Website (optional)</span>
        <input id="website" type="url" class="border rounded px-3 py-2">
      </label>
      <label class="grid gap-1">
        <span class="text-sm text-gray-600">Description</span>
        <textarea id="description" class="border rounded px-3 py-2" rows="3"></textarea>
      </label>
    </div>
    
    <label class="grid gap-1">
      <span class="text-sm text-gray-600">Email</span>
      <input id="email" type="email" class="border rounded px-3 py-2" required>
    </label>
    <label class="grid gap-1">
      <span class="text-sm text-gray-600">Phone</span>
      <input id="phone" class="border rounded px-3 py-2">
    </label>
    <label class="grid gap-1">
      <span class="text-sm text-gray-600">Password</span>
      <input id="password" type="password" class="border rounded px-3 py-2" required>
    </label>
    <div id="err" class="hidden text-sm text-red-600"></div>
    <button id="registerBtn" class="bg-blue-600 text-white rounded px-4 py-2">Create account</button>
    <p class="text-sm text-gray-600">Have an account? <a class="text-blue-600 hover:underline" href="login.php?redirect=<?php echo urlencode($redirect); ?>">Login</a></p>
  </form>
</section>

<script>
  (function(){
    const fullName = document.getElementById('full_name');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');
    const password = document.getElementById('password');
    const btn = document.getElementById('registerBtn');
    const err = document.getElementById('err');
    const userTypeTourist = document.getElementById('user_type_tourist');
    const userTypeProvider = document.getElementById('user_type_provider');
    const companyNameGroup = document.getElementById('company_name_group');
    
    // Show/hide service provider fields
    function toggleProviderFields() {
      if (userTypeProvider.checked) {
        companyNameGroup.classList.remove('hidden');
      } else {
        companyNameGroup.classList.add('hidden');
      }
    }
    
    userTypeTourist.addEventListener('change', toggleProviderFields);
    userTypeProvider.addEventListener('change', toggleProviderFields);
    
    btn.addEventListener('click', async function(){
      err.classList.add('hidden');
      try {
        const userType = userTypeProvider.checked ? 'service_provider' : 'tourist';
        const payload = {
          full_name: fullName.value.trim(),
          email: email.value.trim(),
          phone: phone.value.trim(),
          password: password.value,
          user_type: userType
        };
        
        if (userType === 'service_provider') {
          payload.company_name = document.getElementById('company_name').value.trim();
          payload.business_license = document.getElementById('business_license').value.trim();
          payload.tax_id = document.getElementById('tax_id').value.trim();
          payload.address = document.getElementById('address').value.trim();
          payload.city = document.getElementById('city').value.trim();
          payload.website = document.getElementById('website').value.trim();
          payload.description = document.getElementById('description').value.trim();
        }
        
        const res = await fetch('api/auth.php?action=register', { 
          method: 'POST', 
          headers: { 'Content-Type': 'application/json' }, 
          body: JSON.stringify(payload) 
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data && data.error ? data.error : 'Registration failed');
        location.href = '<?php echo $redirect; ?>';
      } catch(e){
        err.textContent = e.message || 'Registration failed';
        err.classList.remove('hidden');
      }
    });
  })();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>



