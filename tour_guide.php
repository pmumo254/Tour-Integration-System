<?php include __DIR__ . '/includes/header.php'; ?>
<?php
require_once __DIR__ . '/includes/db.php';

$tourId = isset($_GET['tour_id']) ? (int)$_GET['tour_id'] : 0;
if ($tourId <= 0) {
  http_response_code(400);
  echo '<p>Invalid tour.</p>';
  include __DIR__ . '/includes/footer.php';
  exit;
}

// Get tour details
$stmt = $pdo->prepare("SELECT t.*, c.name AS company, c.contact_email, c.contact_phone, sp.company_name AS provider_name
                       FROM tours t 
                       JOIN companies c ON c.id = t.company_id 
                       JOIN service_providers sp ON sp.id = c.service_provider_id
                       WHERE t.id = :id");
$stmt->execute([':id' => $tourId]);
$tour = $stmt->fetch();

if (!$tour) {
  http_response_code(404);
  echo '<p>Tour not found.</p>';
  include __DIR__ . '/includes/footer.php';
  exit;
}

// Get tour steps
$stmt = $pdo->prepare("SELECT * FROM tour_steps WHERE tour_id = :id ORDER BY step_number ASC");
$stmt->execute([':id' => $tourId]);
$steps = $stmt->fetchAll();
?>

<section class="mb-8">
  <div class="bg-white border rounded p-6 mb-6">
    <div class="flex items-start justify-between mb-4">
      <div>
        <h1 class="text-3xl font-bold mb-2"><?php echo htmlspecialchars($tour['title']); ?></h1>
        <div class="text-gray-600 mb-2">
          <span class="font-semibold">Destination:</span> <?php echo htmlspecialchars($tour['destination']); ?>
        </div>
        <div class="text-gray-600 mb-2">
          <span class="font-semibold">Duration:</span> <?php echo (int)$tour['duration_days']; ?> days
        </div>
        <div class="text-gray-600 mb-2">
          <span class="font-semibold">Tour Type:</span> <?php echo htmlspecialchars(strtoupper($tour['tour_type'])); ?>
        </div>
        <div class="text-gray-600 mb-2">
          <span class="font-semibold">Company:</span> <?php echo htmlspecialchars($tour['company']); ?>
        </div>
        <?php if (!empty($tour['date_start'])): ?>
        <div class="text-gray-600 mb-2">
          <span class="font-semibold">Dates:</span> <?php echo htmlspecialchars($tour['date_start']); ?>
          <?php if (!empty($tour['date_end'])): ?>
            - <?php echo htmlspecialchars($tour['date_end']); ?>
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="text-2xl font-semibold text-blue-600 mt-4">
          KSH <?php echo number_format((int)$tour['price_kes']); ?> <span class="text-sm text-gray-600 font-normal">per person</span>
        </div>
      </div>
      <?php if (!empty($tour['hero_image_url'])): ?>
        <img src="<?php echo htmlspecialchars($tour['hero_image_url']); ?>" alt="<?php echo htmlspecialchars($tour['title']); ?>" class="w-64 h-48 object-cover rounded">
      <?php endif; ?>
    </div>
    
    <?php if (!empty($tour['description'])): ?>
      <div class="prose max-w-none mb-4">
        <h3 class="text-xl font-semibold mb-2">Overview</h3>
        <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($tour['description'])); ?></p>
      </div>
    <?php endif; ?>
    
    <div class="mt-4 flex gap-3">
      <a href="book.php?tour_id=<?php echo (int)$tour['id']; ?>" class="px-5 py-3 bg-blue-600 text-white rounded hover:bg-blue-700">Book This Tour</a>
      <a href="tour.php?id=<?php echo (int)$tour['id']; ?>" class="px-5 py-3 border rounded hover:bg-gray-50">View Details</a>
    </div>
  </div>
</section>

<section>
  <h2 class="text-2xl font-bold mb-6">Step-by-Step Tour Guide</h2>
  
  <?php if (count($steps) === 0): ?>
    <div class="bg-yellow-50 border border-yellow-200 rounded p-4 mb-6">
      <p class="text-yellow-800">Step-by-step information for this tour is being prepared. Please check back soon or contact the tour operator for details.</p>
    </div>
  <?php else: ?>
    <div class="space-y-6">
      <?php foreach ($steps as $index => $step): ?>
        <div class="bg-white border rounded p-6 hover:shadow-lg transition-shadow">
          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xl">
              <?php echo (int)$step['step_number']; ?>
            </div>
            <div class="flex-1">
              <div class="flex items-start justify-between mb-2">
                <div>
                  <h3 class="text-xl font-semibold mb-1"><?php echo htmlspecialchars($step['title']); ?></h3>
                  <?php if (!empty($step['location'])): ?>
                    <div class="text-sm text-gray-600 mb-2">
                      <span class="font-semibold">Location:</span> <?php echo htmlspecialchars($step['location']); ?>
                    </div>
                  <?php endif; ?>
                  <?php if (!empty($step['duration_hours'])): ?>
                    <div class="text-sm text-gray-600 mb-2">
                      <span class="font-semibold">Duration:</span> <?php echo number_format((float)$step['duration_hours'], 1); ?> hours
                    </div>
                  <?php endif; ?>
                </div>
                <?php if (!empty($step['image_url'])): ?>
                  <img src="<?php echo htmlspecialchars($step['image_url']); ?>" alt="<?php echo htmlspecialchars($step['title']); ?>" class="w-32 h-24 object-cover rounded">
                <?php endif; ?>
              </div>
              <?php if (!empty($step['description'])): ?>
                <div class="text-gray-700 leading-relaxed">
                  <?php echo nl2br(htmlspecialchars($step['description'])); ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<section class="mt-8 bg-gray-50 border rounded p-6">
  <h3 class="text-xl font-semibold mb-4">Contact Information</h3>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <p class="text-sm text-gray-600 mb-1">Service Provider</p>
      <p class="font-semibold"><?php echo htmlspecialchars($tour['provider_name']); ?></p>
    </div>
    <div>
      <p class="text-sm text-gray-600 mb-1">Tour Operator</p>
      <p class="font-semibold"><?php echo htmlspecialchars($tour['company']); ?></p>
    </div>
    <?php if (!empty($tour['contact_email'])): ?>
    <div>
      <p class="text-sm text-gray-600 mb-1">Email</p>
      <p><a href="mailto:<?php echo htmlspecialchars($tour['contact_email']); ?>" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($tour['contact_email']); ?></a></p>
    </div>
    <?php endif; ?>
    <?php if (!empty($tour['contact_phone'])): ?>
    <div>
      <p class="text-sm text-gray-600 mb-1">Phone</p>
      <p><a href="tel:<?php echo htmlspecialchars($tour['contact_phone']); ?>" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($tour['contact_phone']); ?></a></p>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
