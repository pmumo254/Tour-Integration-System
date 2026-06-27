<?php include __DIR__ . '/includes/header.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php?redirect=dashboard.php');
  exit;
}     

require_once __DIR__ . '/includes/db.php';

// Get user info
$stmt = $pdo->prepare('SELECT id, full_name, email, phone, user_type FROM users WHERE id = :id');
$stmt->execute([':id' => (int)$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get all bookings
$tourBookings = [];
$accommodationBookings = [];
$tourGuideBookings = [];

// Tour bookings
$stmt = $pdo->prepare("SELECT b.*, t.title, t.destination, t.duration_days, c.name AS company, c.contact_email, c.contact_phone, sp.company_name AS provider_name, sp.id AS provider_id
                       FROM bookings b
                       JOIN tours t ON t.id = b.tour_id
                       JOIN companies c ON c.id = t.company_id
                       JOIN service_providers sp ON sp.id = c.service_provider_id
                       WHERE b.user_id = :uid
                       ORDER BY b.created_at DESC");
$stmt->execute([':uid' => (int)$_SESSION['user_id']]);
$tourBookings = $stmt->fetchAll();
   
// Accommodation bookings
$stmt = $pdo->prepare("SELECT ab.*, a.name AS accommodation_name, a.type, a.location, a.contact_phone, a.contact_email, sp.company_name AS provider_name, sp.id AS provider_id
                       FROM accommodation_bookings ab
                       JOIN accommodations a ON a.id = ab.accommodation_id
                       JOIN service_providers sp ON sp.id = a.service_provider_id
                       WHERE ab.user_id = :uid
                       ORDER BY ab.created_at DESC");
$stmt->execute([':uid' => (int)$_SESSION['user_id']]);
$accommodationBookings = $stmt->fetchAll();

// Tour guide bookings
$stmt = $pdo->prepare("SELECT tgb.*, tg.full_name AS guide_name, tg.phone AS guide_phone, tg.email AS guide_email, sp.company_name AS provider_name, sp.id AS provider_id
                       FROM tour_guide_bookings tgb
                       JOIN tour_guides tg ON tg.id = tgb.tour_guide_id
                       JOIN service_providers sp ON sp.id = tg.service_provider_id
                       WHERE tgb.user_id = :uid
                       ORDER BY tgb.created_at DESC");
$stmt->execute([':uid' => (int)$_SESSION['user_id']]);
$tourGuideBookings = $stmt->fetchAll();

// Get service provider contacts
$providerIds = [];
foreach ($tourBookings as $b) { if (!empty($b['provider_id'])) $providerIds[$b['provider_id']] = true; }
foreach ($accommodationBookings as $b) { if (!empty($b['provider_id'])) $providerIds[$b['provider_id']] = true; }
foreach ($tourGuideBookings as $b) { if (!empty($b['provider_id'])) $providerIds[$b['provider_id']] = true; }

$providers = [];
if (!empty($providerIds)) {
  $placeholders = implode(',', array_fill(0, count($providerIds), '?'));
  $stmt = $pdo->prepare("SELECT sp.*, u.email, u.phone 
                         FROM service_providers sp
                         JOIN users u ON u.id = sp.user_id
                         WHERE sp.id IN ($placeholders)");
  $stmt->execute(array_keys($providerIds));
  $providers = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $providers = array_combine(array_column($providers, 'id'), $providers);
}
?>

<section class="mb-8">
  <h1 class="text-3xl font-bold mb-2">My Dashboard</h1>
  <p class="text-gray-600">Welcome back, <?php echo htmlspecialchars($user['full_name']); ?>!</p>
</section>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
  <div class="bg-white border rounded p-4">
    <div class="text-sm text-gray-600">Tour Bookings</div>
    <div class="text-2xl font-semibold"><?php echo count($tourBookings); ?></div>
  </div>
  <div class="bg-white border rounded p-4">
    <div class="text-sm text-gray-600">Accommodation Bookings</div>
    <div class="text-2xl font-semibold"><?php echo count($accommodationBookings); ?></div>
  </div>
  <div class="bg-white border rounded p-4">
    <div class="text-sm text-gray-600">Tour Guide Bookings</div>
    <div class="text-2xl font-semibold"><?php echo count($tourGuideBookings); ?></div>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
  <!-- Tour Bookings -->
  <section>
    <h2 class="text-2xl font-bold mb-4">Tour Bookings</h2>
    <?php if (count($tourBookings) === 0): ?>
      <div class="bg-white border rounded p-6 text-center text-gray-600">
        <p>No tour bookings yet.</p>
        <a href="index.php" class="text-blue-600 hover:underline mt-2 inline-block">Browse Tours</a>
      </div>
    <?php else: ?>
      <div class="space-y-4">
        <?php foreach ($tourBookings as $booking): ?>
          <div class="bg-white border rounded p-4">
            <div class="flex items-start justify-between mb-2">
              <div>
                <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($booking['title']); ?></h3>
                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['destination']); ?> • <?php echo (int)$booking['duration_days']; ?> days</p>
                <p class="text-sm text-gray-600">Company: <?php echo htmlspecialchars($booking['company']); ?></p>
              </div>
              <div class="text-right">
                <span class="px-2 py-1 text-xs border rounded <?php echo $booking['status'] === 'confirmed' ? 'bg-green-50 text-green-700' : ($booking['status'] === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700'); ?>">
                  <?php echo htmlspecialchars($booking['status']); ?>
                </span>
              </div>
            </div>
            <div class="text-sm text-gray-600 mb-2">
              <span class="font-semibold">People:</span> <?php echo (int)$booking['num_people']; ?> • 
              <span class="font-semibold">Total:</span> KSH <?php echo number_format((int)$booking['total_amount_kes']); ?>
            </div>
            <?php if (!empty($booking['booking_date'])): ?>
              <div class="text-sm text-gray-600 mb-2">
                <span class="font-semibold">Booking Date:</span> <?php echo htmlspecialchars($booking['booking_date']); ?>
              </div>
            <?php endif; ?>
            <div class="text-sm text-gray-600 mb-2">
              <span class="font-semibold">Approval:</span> 
              <span class="px-2 py-1 text-xs border rounded <?php echo $booking['approval_status'] === 'approved' ? 'bg-green-50 text-green-700' : ($booking['approval_status'] === 'declined' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700'); ?>">
                <?php echo htmlspecialchars($booking['approval_status']); ?>
              </span>
            </div>
            <div class="text-xs text-gray-500">Booked on: <?php echo htmlspecialchars($booking['created_at']); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- Accommodation Bookings -->
  <section>
    <h2 class="text-2xl font-bold mb-4">Accommodation Bookings</h2>
    <?php if (count($accommodationBookings) === 0): ?>
      <div class="bg-white border rounded p-6 text-center text-gray-600">
        <p>No accommodation bookings yet.</p>
        <a href="accommodations.php" class="text-blue-600 hover:underline mt-2 inline-block">Browse Accommodations</a>
      </div>
    <?php else: ?>
      <div class="space-y-4">
        <?php foreach ($accommodationBookings as $booking): ?>
          <div class="bg-white border rounded p-4">
            <div class="flex items-start justify-between mb-2">
              <div>
                <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($booking['accommodation_name']); ?></h3>
                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['type']); ?> • <?php echo htmlspecialchars($booking['location']); ?></p>
              </div>
              <div class="text-right">
                <span class="px-2 py-1 text-xs border rounded <?php echo $booking['status'] === 'confirmed' ? 'bg-green-50 text-green-700' : ($booking['status'] === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700'); ?>">
                  <?php echo htmlspecialchars($booking['status']); ?>
                </span>
              </div>
            </div>
            <div class="text-sm text-gray-600 mb-2">
              <span class="font-semibold">Check-in:</span> <?php echo htmlspecialchars($booking['check_in_date']); ?> • 
              <span class="font-semibold">Check-out:</span> <?php echo htmlspecialchars($booking['check_out_date']); ?>
            </div>
            <div class="text-sm text-gray-600 mb-2">
              <span class="font-semibold">Rooms:</span> <?php echo (int)$booking['num_rooms']; ?> • 
              <span class="font-semibold">Guests:</span> <?php echo (int)$booking['num_guests']; ?> • 
              <span class="font-semibold">Total:</span> KSH <?php echo number_format((int)$booking['total_amount_kes']); ?>
            </div>
            <div class="text-xs text-gray-500">Booked on: <?php echo htmlspecialchars($booking['created_at']); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- Tour Guide Bookings -->
<section class="mt-8">
  <h2 class="text-2xl font-bold mb-4">Tour Guide Bookings</h2>
  <?php if (count($tourGuideBookings) === 0): ?>
    <div class="bg-white border rounded p-6 text-center text-gray-600">
      <p>No tour guide bookings yet.</p>
      <a href="tour_guides.php" class="text-blue-600 hover:underline mt-2 inline-block">Browse Tour Guides</a>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <?php foreach ($tourGuideBookings as $booking): ?>
        <div class="bg-white border rounded p-4">
          <div class="flex items-start justify-between mb-2">
            <div>
              <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($booking['guide_name']); ?></h3>
              <p class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['location'] ?? 'N/A'); ?></p>
            </div>
            <div class="text-right">
              <span class="px-2 py-1 text-xs border rounded <?php echo $booking['status'] === 'confirmed' ? 'bg-green-50 text-green-700' : ($booking['status'] === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700'); ?>">
                <?php echo htmlspecialchars($booking['status']); ?>
              </span>
            </div>
          </div>
          <div class="text-sm text-gray-600 mb-2">
            <span class="font-semibold">Date:</span> <?php echo htmlspecialchars($booking['booking_date']); ?>
            <?php if (!empty($booking['start_time'])): ?>
              • <span class="font-semibold">Time:</span> <?php echo htmlspecialchars($booking['start_time']); ?>
              <?php if (!empty($booking['end_time'])): ?>
                - <?php echo htmlspecialchars($booking['end_time']); ?>
              <?php endif; ?>
            <?php endif; ?>
          </div>
          <div class="text-sm text-gray-600 mb-2">
            <span class="font-semibold">People:</span> <?php echo (int)$booking['num_people']; ?> • 
            <span class="font-semibold">Total:</span> KSH <?php echo number_format((int)$booking['total_amount_kes']); ?>
          </div>
          <div class="text-xs text-gray-500">Booked on: <?php echo htmlspecialchars($booking['created_at']); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Service Provider Contacts -->
<?php if (!empty($providers)): ?>
<section class="mt-8 bg-gray-50 border rounded p-6">
  <h2 class="text-2xl font-bold mb-4">Service Provider Contacts</h2>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($providers as $provider): ?>
      <div class="bg-white border rounded p-4">
        <h3 class="font-semibold mb-2"><?php echo htmlspecialchars($provider['company_name']); ?></h3>
        <?php if (!empty($provider['email'])): ?>
          <p class="text-sm text-gray-600 mb-1">
            <span class="font-semibold">Email:</span> 
            <a href="mailto:<?php echo htmlspecialchars($provider['email']); ?>" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($provider['email']); ?></a>
          </p>
        <?php endif; ?>
        <?php if (!empty($provider['phone'])): ?>
          <p class="text-sm text-gray-600 mb-1">
            <span class="font-semibold">Phone:</span> 
            <a href="tel:<?php echo htmlspecialchars($provider['phone']); ?>" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($provider['phone']); ?></a>
          </p>
        <?php endif; ?>
        <?php if (!empty($provider['address'])): ?>
          <p class="text-sm text-gray-600 mb-1">
            <span class="font-semibold">Address:</span> <?php echo htmlspecialchars($provider['address']); ?>
          </p>
        <?php endif; ?>
        <?php if (!empty($provider['city'])): ?>
          <p class="text-sm text-gray-600">
            <span class="font-semibold">City:</span> <?php echo htmlspecialchars($provider['city']); ?>
          </p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
