<?php include __DIR__ . '/includes/header.php'; ?>
<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>

<?php $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php'; ?>

<section class="max-w-md mx-auto">
  <h1 class="text-2xl font-bold mb-4">Login</h1>
  <form class="space-y-3" onsubmit="return false;">
    <label class="grid gap-1">
      <span class="text-sm text-gray-600">Email</span>
      <input id="email" type="email" class="border rounded px-3 py-2" required>
    </label>
    <label class="grid gap-1">
      <span class="text-sm text-gray-600">Password</span>
      <input id="password" type="password" class="border rounded px-3 py-2" required>
    </label>
    <div id="err" class="hidden text-sm text-red-600"></div>
    <button id="loginBtn" class="bg-blue-600 text-white rounded px-4 py-2">Login</button>
    <p class="text-sm text-gray-600">No account? <a class="text-blue-600 hover:underline" href="register.php?redirect=<?php echo urlencode($redirect); ?>">Register</a></p>
  </form>
</section>

<script>
  (function(){
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const btn = document.getElementById('loginBtn');
    const err = document.getElementById('err');
    
    btn.addEventListener('click', async function(){
      err.classList.add('hidden');
      
      // Basic validation
      if (!email.value.trim() || !password.value) {
        err.textContent = 'Please enter both email and password';
        err.classList.remove('hidden');
        return;
      }
      
      try {
        const response = await fetch('api/auth.php?action=login', { 
          method: 'POST', 
          headers: { 'Content-Type': 'application/json' }, 
          body: JSON.stringify({ 
            email: email.value.trim(), 
            password: password.value 
          }) 
        });
        
        const data = await response.json();
        
        if (!response.ok) {
          throw new Error(data && data.error ? data.error : 'Login failed');
        }
        
        // Success - redirect
        location.href = '<?php echo $redirect; ?>';
        
      } catch(e){
        console.error('Login error:', e);
        err.textContent = e.message || 'Login failed';
        err.classList.remove('hidden');
      }
    });
  })();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>



