<?php include __DIR__ . '/includes/header.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php?redirect=' . urlencode('book_accommodation.php?id=' . ($_GET['id'] ?? '')));
  exit;
}

$accId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($accId <= 0) {
  http_response_code(400);
  echo '<p>Invalid accommodation.</p>';
  include __DIR__ . '/includes/footer.php';
  exit;
}

$stmt = $pdo->prepare("SELECT a.*, sp.company_name AS provider_name
                       FROM accommodations a
                       JOIN service_providers sp ON sp.id = a.service_provider_id
                       WHERE a.id = :id");
$stmt->execute([':id' => $accId]);
$accommodation = $stmt->fetch();

if (!$accommodation) {
  http_response_code(404);
  echo '<p>Accommodation not found.</p>';
  include __DIR__ . '/includes/footer.php';
  exit;
}
?>

<section class="grid grid-cols-1 md:grid-cols-3 gap-8">
  <div class="md:col-span-2">
    <h1 class="text-2xl font-bold mb-2">Book: <?php echo htmlspecialchars($accommodation['name']); ?></h1>
    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($accommodation['location']); ?> • <?php echo htmlspecialchars(strtoupper($accommodation['type'])); ?> • <?php echo htmlspecialchars($accommodation['provider_name']); ?></p>

    <form id="bookingForm" class="space-y-4" onsubmit="return false;">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Check-in Date</label>
          <input id="checkIn" type="date" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Check-out Date</label>
          <input id="checkOut" type="date" class="w-full border rounded px-3 py-2" required>
        </div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Number of Rooms</label>
          <input id="numRooms" type="number" min="1" max="<?php echo (int)$accommodation['available_rooms']; ?>" value="1" class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Number of Guests</label>
          <input id="numGuests" type="number" min="1" value="1" class="w-full border rounded px-3 py-2">
        </div>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Phone</label>
        <input id="phone" class="w-full border rounded px-3 py-2" placeholder="+2547...">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Special Requests (optional)</label>
        <textarea id="specialRequests" class="w-full border rounded px-3 py-2" rows="3"></textarea>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Nights</label>
          <input id="nights" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Total (KSH)</label>
          <input id="totalAmount" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
        </div>
      </div>

      <div id="formError" class="hidden text-red-600 text-sm"></div>
      <div id="formSuccess" class="hidden text-green-700 text-sm"></div>

      <button id="submitBtn" class="px-5 py-3 bg-blue-600 text-white rounded hover:bg-blue-700">Confirm Booking</button>
    </form>
  </div>

  <aside class="bg-white border rounded p-4 h-fit">
    <h2 class="font-semibold mb-2">Summary</h2>
    <div class="text-sm text-gray-700 space-y-1">
      <div>Price per night: <strong>KSH <?php echo number_format((int)$accommodation['price_per_night_kes']); ?></strong></div>
      <div>Available rooms: <strong><?php echo (int)$accommodation['available_rooms']; ?></strong></div>
      <?php if (!empty($accommodation['amenities'])): ?>
        <div class="mt-3">
          <div class="font-semibold mb-1">Amenities:</div>
          <div class="text-xs"><?php echo htmlspecialchars($accommodation['amenities']); ?></div>
        </div>
      <?php endif; ?>
    </div>
  </aside>
</section>

<script>
  (function(){
    const pricePerNight = <?php echo (int)$accommodation['price_per_night_kes']; ?>;
    const checkInEl = document.getElementById('checkIn');
    const checkOutEl = document.getElementById('checkOut');
    const numRoomsEl = document.getElementById('numRooms');
    const numGuestsEl = document.getElementById('numGuests');
    const nightsEl = document.getElementById('nights');
    const totalEl = document.getElementById('totalAmount');
    const errorEl = document.getElementById('formError');
    const successEl = document.getElementById('formSuccess');
    const submitBtn = document.getElementById('submitBtn');
    const phoneEl = document.getElementById('phone');

    function updateTotal(){
      const checkIn = new Date(checkInEl.value);
      const checkOut = new Date(checkOutEl.value);
      if (checkIn && checkOut && checkOut > checkIn) {
        const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
        const rooms = Math.max(1, parseInt(numRoomsEl.value || '1', 10));
        nightsEl.value = nights;
        totalEl.value = new Intl.NumberFormat('en-KE').format(nights * pricePerNight * rooms);
      } else {
        nightsEl.value = '';
        totalEl.value = '';
      }
    }
    
    checkInEl.addEventListener('change', updateTotal);
    checkOutEl.addEventListener('change', updateTotal);
    numRoomsEl.addEventListener('input', updateTotal);
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    checkInEl.setAttribute('min', today);
    checkOutEl.setAttribute('min', today);

    submitBtn.addEventListener('click', async function(){
      errorEl.classList.add('hidden');
      successEl.classList.add('hidden');
      
      const checkIn = checkInEl.value;
      const checkOut = checkOutEl.value;
      const numRooms = Math.max(1, parseInt(numRoomsEl.value || '1', 10));
      const numGuests = Math.max(1, parseInt(numGuestsEl.value || '1', 10));
      
      if (!checkIn || !checkOut) {
        errorEl.textContent = 'Please select check-in and check-out dates';
        errorEl.classList.remove('hidden');
        return;
      }
      
      if (new Date(checkOut) <= new Date(checkIn)) {
        errorEl.textContent = 'Check-out date must be after check-in date';
        errorEl.classList.remove('hidden');
        return;
      }
      
      const body = {
        accommodationId: <?php echo (int)$accommodation['id']; ?>,
        checkInDate: checkIn,
        checkOutDate: checkOut,
        numRooms,
        numGuests,
        phone: (phoneEl.value || '').trim(),
        specialRequests: document.getElementById('specialRequests').value.trim()
      };
      
      try {
        const res = await fetch('api/bookings.php?action=create_accommodation', {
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
