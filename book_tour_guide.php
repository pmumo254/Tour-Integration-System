<?php include __DIR__ . '/includes/header.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php?redirect=' . urlencode('book_tour_guide.php?id=' . ($_GET['id'] ?? '')));
  exit;
}

$guideId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($guideId <= 0) {
  http_response_code(400);
  echo '<p>Invalid tour guide.</p>';
  include __DIR__ . '/includes/footer.php';
  exit;
}

$stmt = $pdo->prepare("SELECT tg.*, sp.company_name AS provider_name
                       FROM tour_guides tg
                       JOIN service_providers sp ON sp.id = tg.service_provider_id
                       WHERE tg.id = :id AND tg.is_available = 1");
$stmt->execute([':id' => $guideId]);
$guide = $stmt->fetch();

if (!$guide) {
  http_response_code(404);
  echo '<p>Tour guide not found or not available.</p>';
  include __DIR__ . '/includes/footer.php';
  exit;
}
?>

<section class="grid grid-cols-1 md:grid-cols-3 gap-8">
  <div class="md:col-span-2">
    <h1 class="text-2xl font-bold mb-2">Book: <?php echo htmlspecialchars($guide['full_name']); ?></h1>
    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($guide['provider_name']); ?></p>

    <form id="bookingForm" class="space-y-4" onsubmit="return false;">
      <div>
        <label class="block text-sm font-medium mb-1">Booking Date</label>
        <input id="bookingDate" type="date" class="w-full border rounded px-3 py-2" required>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Start Time</label>
          <input id="startTime" type="time" class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">End Time</label>
          <input id="endTime" type="time" class="w-full border rounded px-3 py-2">
        </div>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Duration (hours)</label>
        <input id="durationHours" type="number" min="1" step="0.5" value="8" class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Location</label>
        <input id="location" class="w-full border rounded px-3 py-2" placeholder="Tour location">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Number of People</label>
        <input id="numPeople" type="number" min="1" value="1" class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Phone</label>
        <input id="phone" class="w-full border rounded px-3 py-2" placeholder="+2547...">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Special Requests (optional)</label>
        <textarea id="specialRequests" class="w-full border rounded px-3 py-2" rows="3"></textarea>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Total (KSH)</label>
        <input id="totalAmount" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
      </div>

      <div id="formError" class="hidden text-red-600 text-sm"></div>
      <div id="formSuccess" class="hidden text-green-700 text-sm"></div>

      <button id="submitBtn" class="px-5 py-3 bg-blue-600 text-white rounded hover:bg-blue-700">Confirm Booking</button>
    </form>
  </div>

  <aside class="bg-white border rounded p-4 h-fit">
    <h2 class="font-semibold mb-2">Guide Information</h2>
    <div class="text-sm text-gray-700 space-y-1">
      <div>Daily rate: <strong>KSH <?php echo number_format((int)$guide['daily_rate_kes']); ?></strong></div>
      <?php if ((int)$guide['hourly_rate_kes'] > 0): ?>
        <div>Hourly rate: <strong>KSH <?php echo number_format((int)$guide['hourly_rate_kes']); ?></strong></div>
      <?php endif; ?>
      <?php if (!empty($guide['languages'])): ?>
        <div class="mt-2">
          <div class="font-semibold mb-1">Languages:</div>
          <div class="text-xs"><?php echo htmlspecialchars($guide['languages']); ?></div>
        </div>
      <?php endif; ?>
      <?php if (!empty($guide['specialties'])): ?>
        <div class="mt-2">
          <div class="font-semibold mb-1">Specialties:</div>
          <div class="text-xs"><?php echo htmlspecialchars($guide['specialties']); ?></div>
        </div>
      <?php endif; ?>
      <?php if (!empty($guide['bio'])): ?>
        <div class="mt-2">
          <div class="font-semibold mb-1">About:</div>
          <div class="text-xs"><?php echo htmlspecialchars($guide['bio']); ?></div>
        </div>
      <?php endif; ?>
    </div>
  </aside>
</section>

<script>
  (function(){
    const dailyRate = <?php echo (int)$guide['daily_rate_kes']; ?>;
    const hourlyRate = <?php echo (int)$guide['hourly_rate_kes'] > 0 ? (int)$guide['hourly_rate_kes'] : 0; ?>;
    const bookingDateEl = document.getElementById('bookingDate');
    const startTimeEl = document.getElementById('startTime');
    const endTimeEl = document.getElementById('endTime');
    const durationHoursEl = document.getElementById('durationHours');
    const numPeopleEl = document.getElementById('numPeople');
    const totalEl = document.getElementById('totalAmount');
    const errorEl = document.getElementById('formError');
    const successEl = document.getElementById('formSuccess');
    const submitBtn = document.getElementById('submitBtn');
    const phoneEl = document.getElementById('phone');

    function updateTotal(){
      const duration = parseFloat(durationHoursEl.value || '8');
      const people = Math.max(1, parseInt(numPeopleEl.value || '1', 10));
      let total = 0;
      
      if (duration >= 8) {
        // Use daily rate for 8+ hours
        total = dailyRate * people;
      } else if (hourlyRate > 0) {
        // Use hourly rate for less than 8 hours
        total = hourlyRate * duration * people;
      } else {
        // Fallback to daily rate
        total = dailyRate * people;
      }
      
      totalEl.value = new Intl.NumberFormat('en-KE').format(total);
    }
    
    durationHoursEl.addEventListener('input', updateTotal);
    numPeopleEl.addEventListener('input', updateTotal);
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    bookingDateEl.setAttribute('min', today);
    updateTotal();

    submitBtn.addEventListener('click', async function(){
      errorEl.classList.add('hidden');
      successEl.classList.add('hidden');
      
      const bookingDate = bookingDateEl.value;
      const duration = parseFloat(durationHoursEl.value || '8');
      const numPeople = Math.max(1, parseInt(numPeopleEl.value || '1', 10));
      
      if (!bookingDate) {
        errorEl.textContent = 'Please select a booking date';
        errorEl.classList.remove('hidden');
        return;
      }
      
      const body = {
        tourGuideId: <?php echo (int)$guide['id']; ?>,
        bookingDate: bookingDate,
        startTime: startTimeEl.value || null,
        endTime: endTimeEl.value || null,
        durationHours: duration,
        numPeople,
        location: document.getElementById('location').value.trim(),
        phone: (phoneEl.value || '').trim(),
        specialRequests: document.getElementById('specialRequests').value.trim()
      };
      
      try {
        const res = await fetch('api/bookings.php?action=create_tour_guide', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body)
        });
        const data = await res.json();
        if (!res.ok) {
          throw new Error(data && data.error ? data.error : 'Booking failed');
        }
        successEl.textContent = 'Booking created successfully. Amount: KSH ' + new Intl.NumberFormat('en-KE').format(data.amountKes);
        successEl.classList.remove('hidden');
        setTimeout(() => {
          location.href = 'dashboard.php';
        }, 2000);
      } catch (e) {
        errorEl.textContent = e.message || 'Something went wrong';
        errorEl.classList.remove('hidden');
      }
    });
  })();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
