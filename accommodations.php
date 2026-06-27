<?php include __DIR__ . '/includes/header.php'; ?>
<?php
require_once __DIR__ . '/includes/db.php';

$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$type = isset($_GET['type']) ? trim($_GET['type']) : '';

$query = "SELECT a.*, sp.company_name AS provider_name, sp.verification_status
          FROM accommodations a
          JOIN service_providers sp ON sp.id = a.service_provider_id
          WHERE sp.verification_status = 'verified'";
$params = [];

if ($location !== '') {
  $query .= " AND (a.location LIKE :location OR a.city LIKE :location)";
  $params[':location'] = "%{$location}%";
}

if ($type !== '' && in_array($type, ['hotel', 'lodge', 'camp', 'resort', 'guesthouse'])) {
  $query .= " AND a.type = :type";
  $params[':type'] = $type;
}

$query .= " ORDER BY a.rating DESC, a.price_per_night_kes ASC LIMIT 50";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$accommodations = $stmt->fetchAll();
?>

<section class="mb-8">
  <h1 class="text-3xl font-bold mb-2">Find Accommodation</h1>
  <p class="text-gray-600 mb-4">Search for hotels, lodges, camps, and resorts across Kenya.</p>
  <form class="grid grid-cols-1 md:grid-cols-6 gap-3" method="get">
    <input name="location" value="<?php echo htmlspecialchars($location); ?>" placeholder="Search by location" class="md:col-span-2 border rounded px-3 py-2">
    <select name="type" class="border rounded px-3 py-2">
      <option value="">All Types</option>
      <option value="hotel" <?php echo $type === 'hotel' ? 'selected' : ''; ?>>Hotel</option>
      <option value="lodge" <?php echo $type === 'lodge' ? 'selected' : ''; ?>>Lodge</option>
      <option value="camp" <?php echo $type === 'camp' ? 'selected' : ''; ?>>Camp</option>
      <option value="resort" <?php echo $type === 'resort' ? 'selected' : ''; ?>>Resort</option>
      <option value="guesthouse" <?php echo $type === 'guesthouse' ? 'selected' : ''; ?>>Guesthouse</option>
    </select>
    <button class="md:col-span-1 bg-blue-600 text-white rounded px-4 py-2">Search</button>
    <a href="accommodations.php" class="border rounded px-4 py-2 text-center">Reset</a>
  </form>
</section>

<section>
  <h2 class="text-xl font-semibold mb-4">Accommodations</h2>
  <?php if (count($accommodations) === 0): ?>
    <div class="text-gray-600">No accommodations found.</div>
  <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($accommodations as $acc): ?>
        <div class="border rounded overflow-hidden bg-white hover:shadow">
          <?php if (!empty($acc['hero_image_url'])): ?>
            <img src="<?php echo htmlspecialchars($acc['hero_image_url']); ?>" alt="<?php echo htmlspecialchars($acc['name']); ?>" class="w-full h-48 object-cover">
          <?php endif; ?>
          <div class="p-4 space-y-2">
            <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($acc['name']); ?></h3>
            <div class="text-sm text-gray-600"><?php echo htmlspecialchars(strtoupper($acc['type'])); ?> • <?php echo htmlspecialchars($acc['location']); ?></div>
            <div class="text-sm text-gray-600"><?php echo htmlspecialchars($acc['provider_name']); ?></div>
            <div class="text-sm text-gray-600">Available: <?php echo (int)$acc['available_rooms']; ?> / <?php echo (int)$acc['total_rooms']; ?> rooms</div>
            <?php if ((float)$acc['rating'] > 0): ?>
              <div class="text-sm text-gray-600">Rating: <?php echo number_format((float)$acc['rating'], 1); ?> ⭐</div>
            <?php endif; ?>
            <div class="font-bold">KSH <?php echo number_format((int)$acc['price_per_night_kes']); ?> <span class="text-xs text-gray-600">per night</span></div>
            <div class="pt-3 flex gap-2">
              <a href="book_accommodation.php?id=<?php echo (int)$acc['id']; ?>" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Book Now</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
