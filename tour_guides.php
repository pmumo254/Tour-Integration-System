<?php include __DIR__ . '/includes/header.php'; ?>
<?php
require_once __DIR__ . '/includes/db.php';

$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$specialty = isset($_GET['specialty']) ? trim($_GET['specialty']) : '';

$query = "SELECT tg.*, sp.company_name AS provider_name, sp.verification_status
          FROM tour_guides tg
          JOIN service_providers sp ON sp.id = tg.service_provider_id
          WHERE tg.is_available = 1 AND tg.verification_status = 'verified' AND sp.verification_status = 'verified'";
$params = [];

if ($location !== '') {
  $query .= " AND (tg.specialties LIKE :location)";
  $params[':location'] = "%{$location}%";
}

if ($specialty !== '') {
  $query .= " AND tg.specialties LIKE :specialty";
  $params[':specialty'] = "%{$specialty}%";
}

$query .= " ORDER BY tg.rating DESC, tg.daily_rate_kes ASC LIMIT 50";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$guides = $stmt->fetchAll();
?>

<section class="mb-8">
  <h1 class="text-3xl font-bold mb-2">Find Tour Guides</h1>
  <p class="text-gray-600 mb-4">Search for professional tour guides across Kenya.</p>
  <form class="grid grid-cols-1 md:grid-cols-6 gap-3" method="get">
    <input name="specialty" value="<?php echo htmlspecialchars($specialty); ?>" placeholder="Search by specialty" class="md:col-span-2 border rounded px-3 py-2">
    <input name="location" value="<?php echo htmlspecialchars($location); ?>" placeholder="Search by location" class="md:col-span-2 border rounded px-3 py-2">
    <button class="md:col-span-1 bg-blue-600 text-white rounded px-4 py-2">Search</button>
    <a href="tour_guides.php" class="border rounded px-4 py-2 text-center">Reset</a>
  </form>
</section>

<section>
  <h2 class="text-xl font-semibold mb-4">Available Tour Guides</h2>
  <?php if (count($guides) === 0): ?>
    <div class="text-gray-600">No tour guides found.</div>
  <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($guides as $guide): ?>
        <div class="border rounded overflow-hidden bg-white hover:shadow">
          <?php if (!empty($guide['profile_image_url'])): ?>
            <img src="<?php echo htmlspecialchars($guide['profile_image_url']); ?>" alt="<?php echo htmlspecialchars($guide['full_name']); ?>" class="w-full h-48 object-cover">
          <?php endif; ?>
          <div class="p-4 space-y-2">
            <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($guide['full_name']); ?></h3>
            <div class="text-sm text-gray-600"><?php echo htmlspecialchars($guide['provider_name']); ?></div>
            <?php if (!empty($guide['languages'])): ?>
              <div class="text-sm text-gray-600">Languages: <?php echo htmlspecialchars($guide['languages']); ?></div>
            <?php endif; ?>
            <?php if (!empty($guide['specialties'])): ?>
              <div class="text-sm text-gray-600">Specialties: <?php echo htmlspecialchars($guide['specialties']); ?></div>
            <?php endif; ?>
            <?php if ((int)$guide['experience_years'] > 0): ?>
              <div class="text-sm text-gray-600">Experience: <?php echo (int)$guide['experience_years']; ?> years</div>
            <?php endif; ?>
            <?php if ((float)$guide['rating'] > 0): ?>
              <div class="text-sm text-gray-600">Rating: <?php echo number_format((float)$guide['rating'], 1); ?> ⭐ (<?php echo (int)$guide['total_reviews']; ?> reviews)</div>
            <?php endif; ?>
            <?php if (!empty($guide['bio'])): ?>
              <div class="text-sm text-gray-600 line-clamp-2"><?php echo htmlspecialchars($guide['bio']); ?></div>
            <?php endif; ?>
            <div class="font-bold">KSH <?php echo number_format((int)$guide['daily_rate_kes']); ?> <span class="text-xs text-gray-600">per day</span></div>
            <div class="pt-3 flex gap-2">
              <a href="book_tour_guide.php?id=<?php echo (int)$guide['id']; ?>" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Book Guide</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
