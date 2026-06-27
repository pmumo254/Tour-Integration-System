<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

session_start();
require_once __DIR__ . '/../includes/db.php';

function json_input() {
  $data = file_get_contents('php://input');
  return $data ? json_decode($data, true) : [];
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
  if ($method === 'GET' && $action === 'mine') {
    if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }
    $stmt = $pdo->prepare("SELECT b.id, b.num_people, b.total_amount_kes, b.status, b.approval_status, b.created_at, t.title, t.destination, c.name AS company
                           FROM bookings b
                           JOIN tours t ON t.id = b.tour_id
                           JOIN companies c ON c.id = t.company_id
                           WHERE b.user_id = :uid ORDER BY b.created_at DESC");
    $stmt->execute([':uid' => (int)$_SESSION['user_id']]);
    echo json_encode(['bookings' => $stmt->fetchAll()]);
    exit;
  }

  if ($method === 'POST' && $action === 'create') {
    if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }
    $body = json_input();
    $tourId = (int)($body['tourId'] ?? 0);
    $numPeople = max(1, (int)($body['numPeople'] ?? 1));
    $phone = trim($body['phone'] ?? '');
    if ($tourId <= 0) { http_response_code(400); echo json_encode(['error' => 'Invalid tour']); exit; }

    $stmt = $pdo->prepare('SELECT id, price_kes, available_spots FROM tours WHERE id = :id');
    $stmt->execute([':id' => $tourId]);
    $tour = $stmt->fetch();
    if (!$tour) { http_response_code(404); echo json_encode(['error' => 'Tour not found']); exit; }
    if ($tour['available_spots'] < $numPeople) { http_response_code(400); echo json_encode(['error' => 'Not enough availability']); exit; }

    $total = (int)$tour['price_kes'] * $numPeople;
    $pdo->beginTransaction();
    try {
      $stmt = $pdo->prepare('INSERT INTO bookings (user_id, tour_id, num_people, total_amount_kes, customer_phone) VALUES (:u, :t, :n, :amt, :ph)');
      $stmt->execute([':u' => (int)$_SESSION['user_id'], ':t' => $tourId, ':n' => $numPeople, ':amt' => $total, ':ph' => $phone]);
      $bookingId = (int)$pdo->lastInsertId();

      $stmt = $pdo->prepare('UPDATE tours SET available_spots = available_spots - :n WHERE id = :id');
      $stmt->execute([':n' => $numPeople, ':id' => $tourId]);

      $stmt = $pdo->prepare('INSERT INTO payments (booking_id, amount_kes) VALUES (:b, :a)');
      $stmt->execute([':b' => $bookingId, ':a' => $total]);
      $paymentId = (int)$pdo->lastInsertId();

      $pdo->commit();
      echo json_encode(['bookingId' => $bookingId, 'paymentId' => $paymentId, 'amountKes' => $total]);
    } catch (Throwable $e) {
      $pdo->rollBack();
      throw $e;
    }
    exit;
  }

  // Accommodation booking
  if ($method === 'POST' && $action === 'create_accommodation') {
    if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }
    $body = json_input();
    $accId = (int)($body['accommodationId'] ?? 0);
    $checkIn = trim($body['checkInDate'] ?? '');
    $checkOut = trim($body['checkOutDate'] ?? '');
    $numRooms = max(1, (int)($body['numRooms'] ?? 1));
    $numGuests = max(1, (int)($body['numGuests'] ?? 1));
    $phone = trim($body['phone'] ?? '');
    $specialRequests = trim($body['specialRequests'] ?? '');
    
    if ($accId <= 0 || $checkIn === '' || $checkOut === '') {
      http_response_code(400);
      echo json_encode(['error' => 'Invalid booking data']);
      exit;
    }
    
    if (new DateTime($checkOut) <= new DateTime($checkIn)) {
      http_response_code(400);
      echo json_encode(['error' => 'Check-out date must be after check-in date']);
      exit;
    }
    
    $stmt = $pdo->prepare('SELECT id, price_per_night_kes, available_rooms FROM accommodations WHERE id = :id');
    $stmt->execute([':id' => $accId]);
    $acc = $stmt->fetch();
    if (!$acc) { http_response_code(404); echo json_encode(['error' => 'Accommodation not found']); exit; }
    if ($acc['available_rooms'] < $numRooms) { http_response_code(400); echo json_encode(['error' => 'Not enough rooms available']); exit; }
    
    $nights = (new DateTime($checkOut))->diff(new DateTime($checkIn))->days;
    $total = (int)$acc['price_per_night_kes'] * $nights * $numRooms;
    
    $pdo->beginTransaction();
    try {
      $stmt = $pdo->prepare('INSERT INTO accommodation_bookings (user_id, accommodation_id, check_in_date, check_out_date, num_rooms, num_guests, total_amount_kes, customer_phone, special_requests) VALUES (:u, :a, :ci, :co, :nr, :ng, :amt, :ph, :sr)');
      $stmt->execute([':u' => (int)$_SESSION['user_id'], ':a' => $accId, ':ci' => $checkIn, ':co' => $checkOut, ':nr' => $numRooms, ':ng' => $numGuests, ':amt' => $total, ':ph' => $phone, ':sr' => $specialRequests]);
      $bookingId = (int)$pdo->lastInsertId();
      
      $stmt = $pdo->prepare('UPDATE accommodations SET available_rooms = available_rooms - :n WHERE id = :id');
      $stmt->execute([':n' => $numRooms, ':id' => $accId]);
      
      $stmt = $pdo->prepare('INSERT INTO payments (accommodation_booking_id, amount_kes) VALUES (:b, :a)');
      $stmt->execute([':b' => $bookingId, ':a' => $total]);
      
      $pdo->commit();
      echo json_encode(['bookingId' => $bookingId, 'amountKes' => $total]);
    } catch (Throwable $e) {
      $pdo->rollBack();
      throw $e;
    }
    exit;
  }

  // Tour guide booking
  if ($method === 'POST' && $action === 'create_tour_guide') {
    if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }
    $body = json_input();
    $guideId = (int)($body['tourGuideId'] ?? 0);
    $bookingDate = trim($body['bookingDate'] ?? '');
    $startTime = trim($body['startTime'] ?? '') ?: null;
    $endTime = trim($body['endTime'] ?? '') ?: null;
    $durationHours = (float)($body['durationHours'] ?? 8.0);
    $numPeople = max(1, (int)($body['numPeople'] ?? 1));
    $location = trim($body['location'] ?? '');
    $phone = trim($body['phone'] ?? '');
    $specialRequests = trim($body['specialRequests'] ?? '');
    
    if ($guideId <= 0 || $bookingDate === '') {
      http_response_code(400);
      echo json_encode(['error' => 'Invalid booking data']);
      exit;
    }
    
    $stmt = $pdo->prepare('SELECT id, daily_rate_kes, hourly_rate_kes, is_available FROM tour_guides WHERE id = :id');
    $stmt->execute([':id' => $guideId]);
    $guide = $stmt->fetch();
    if (!$guide) { http_response_code(404); echo json_encode(['error' => 'Tour guide not found']); exit; }
    if (!$guide['is_available']) { http_response_code(400); echo json_encode(['error' => 'Tour guide is not available']); exit; }
    
    // Calculate total based on duration
    if ($durationHours >= 8) {
      $total = (int)$guide['daily_rate_kes'] * $numPeople;
    } elseif ((int)$guide['hourly_rate_kes'] > 0) {
      $total = (int)$guide['hourly_rate_kes'] * $durationHours * $numPeople;
    } else {
      $total = (int)$guide['daily_rate_kes'] * $numPeople;
    }
    
    $pdo->beginTransaction();
    try {
      $stmt = $pdo->prepare('INSERT INTO tour_guide_bookings (user_id, tour_guide_id, booking_date, start_time, end_time, duration_hours, num_people, total_amount_kes, customer_phone, location, special_requests) VALUES (:u, :g, :bd, :st, :et, :dh, :np, :amt, :ph, :loc, :sr)');
      $stmt->execute([':u' => (int)$_SESSION['user_id'], ':g' => $guideId, ':bd' => $bookingDate, ':st' => $startTime, ':et' => $endTime, ':dh' => $durationHours, ':np' => $numPeople, ':amt' => $total, ':ph' => $phone, ':loc' => $location, ':sr' => $specialRequests]);
      $bookingId = (int)$pdo->lastInsertId();
      
      $stmt = $pdo->prepare('INSERT INTO payments (tour_guide_booking_id, amount_kes) VALUES (:b, :a)');
      $stmt->execute([':b' => $bookingId, ':a' => $total]);
      
      $pdo->commit();
      echo json_encode(['bookingId' => $bookingId, 'amountKes' => $total]);
    } catch (Throwable $e) {
      $pdo->rollBack();
      throw $e;
    }
    exit;
  }

  if ($method === 'GET' && $action === 'all') {
    // In real app, admin auth required
    $stmt = $pdo->query("SELECT b.id, b.num_people, b.total_amount_kes, b.status, b.approval_status, b.created_at, u.full_name, u.email, t.title, c.name AS company
                         FROM bookings b
                         JOIN users u ON u.id = b.user_id
                         JOIN tours t ON t.id = b.tour_id
                         JOIN companies c ON c.id = t.company_id
                         ORDER BY b.created_at DESC");
    echo json_encode(['bookings' => $stmt->fetchAll()]);
    exit;
  }

  // Admin approval endpoints
  if ($method === 'POST' && $action === 'approve') {
    // In a real app, check admin privileges
    $body = json_input();
    $bookingId = (int)($body['bookingId'] ?? 0);
    if ($bookingId <= 0) { http_response_code(400); echo json_encode(['error' => 'Invalid booking']); exit; }
    $stmt = $pdo->prepare('UPDATE bookings SET approval_status = "approved" WHERE id = :id');
    $stmt->execute([':id' => $bookingId]);
    echo json_encode(['success' => true]);
    exit;
  }
  if ($method === 'POST' && $action === 'decline') {
    $body = json_input();
    $bookingId = (int)($body['bookingId'] ?? 0);
    if ($bookingId <= 0) { http_response_code(400); echo json_encode(['error' => 'Invalid booking']); exit; }
    $stmt = $pdo->prepare('UPDATE bookings SET approval_status = "declined" WHERE id = :id');
    $stmt->execute([':id' => $bookingId]);
    echo json_encode(['success' => true]);
    exit;
  }

  http_response_code(404);
  echo json_encode(['error' => 'Not found']);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Server error', 'message' => $e->getMessage()]);
}


