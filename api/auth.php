<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204);
  exit;
}

session_start();
require_once __DIR__ . '/../includes/db.php';

function json_input() {
  $data = file_get_contents('php://input');
  return $data ? json_decode($data, true) : [];
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
  if ($method === 'GET' && $action === 'me') {
    if (!isset($_SESSION['user_id'])) {
      echo json_encode(['authenticated' => false]);
      exit;
    }
    $stmt = $pdo->prepare('SELECT id, full_name, email, phone, is_admin FROM users WHERE id = :id');
    $stmt->execute([':id' => (int)$_SESSION['user_id']]);
    $user = $stmt->fetch();
    echo json_encode(['authenticated' => true, 'user' => $user]);
    exit;
  }

  if ($method === 'POST' && $action === 'register') {
    $body = json_input();
    $fullName = trim($body['full_name'] ?? '');
    $email = strtolower(trim($body['email'] ?? ''));
    $password = (string)($body['password'] ?? '');
    $phone = trim($body['phone'] ?? '');
    $userType = $body['user_type'] ?? 'tourist';
    
    if ($fullName === '' || $email === '' || $password === '') {
      http_response_code(400);
      echo json_encode(['error' => 'Missing required fields']);
      exit;
    }
    
    // Validate user type
    if (!in_array($userType, ['tourist', 'service_provider'])) {
      $userType = 'tourist';
    }
    
    $pdo->beginTransaction();
    try {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, phone, user_type) VALUES (:n, :e, :p, :ph, :ut)');
      $stmt->execute([':n' => $fullName, ':e' => $email, ':p' => $hash, ':ph' => $phone, ':ut' => $userType]);
      $userId = (int)$pdo->lastInsertId();
      
      // If service provider, create service provider record
      if ($userType === 'service_provider') {
        $companyName = trim($body['company_name'] ?? '');
        $businessLicense = trim($body['business_license'] ?? '');
        $taxId = trim($body['tax_id'] ?? '');
        $address = trim($body['address'] ?? '');
        $city = trim($body['city'] ?? '');
        $website = trim($body['website'] ?? '');
        $description = trim($body['description'] ?? '');
        
        if ($companyName === '') {
          throw new Exception('Company name is required for service providers');
        }
        
        $stmt = $pdo->prepare('INSERT INTO service_providers (user_id, company_name, business_license, tax_id, address, city, website, description) VALUES (:uid, :cn, :bl, :ti, :addr, :city, :web, :desc)');
        $stmt->execute([
          ':uid' => $userId,
          ':cn' => $companyName,
          ':bl' => $businessLicense,
          ':ti' => $taxId,
          ':addr' => $address,
          ':city' => $city,
          ':web' => $website,
          ':desc' => $description
        ]);
      }
      
      $pdo->commit();
      $_SESSION['user_id'] = $userId;
      $_SESSION['user_type'] = $userType;
      echo json_encode(['success' => true, 'user_type' => $userType]);
    } catch (Exception $e) {
      $pdo->rollBack();
      http_response_code(400);
      echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
  }

  if ($method === 'POST' && $action === 'login') {
    $body = json_input();
    $email = strtolower(trim($body['email'] ?? ''));
    $password = (string)($body['password'] ?? '');
    
    if (empty($email) || empty($password)) {
      http_response_code(400);
      echo json_encode(['error' => 'Email and password are required']);
      exit;
    }
    
    try {
      $stmt = $pdo->prepare('SELECT id, password_hash, is_admin FROM users WHERE email = :e');
      $stmt->execute([':e' => $email]);
      $user = $stmt->fetch();
      
      if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid credentials']);
        exit;
      }
      
      if (!password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid credentials']);
        exit;
      }
      
      $_SESSION['user_id'] = (int)$user['id'];
      $_SESSION['is_admin'] = (int)($user['is_admin'] ?? 0) === 1;
      
      echo json_encode(['success' => true]);
      exit;
      
    } catch (Exception $e) {
      error_log("Login error: " . $e->getMessage());
      http_response_code(500);
      echo json_encode(['error' => 'Server error during login']);
      exit;
    }
  }

  // Dedicated admin login (username: admin, password: admin@tours)
  if ($method === 'POST' && $action === 'admin_login') {
    $body = json_input();
    $username = strtolower(trim($body['username'] ?? ''));
    $password = (string)($body['password'] ?? '');
    
    // Check hardcoded admin credentials
    if ($username !== 'admin' || $password !== 'admin@tours') {
      http_response_code(401);
      echo json_encode(['error' => 'Invalid admin credentials']);
      exit;
    }
    
    // Ensure there is an admin user; create if missing
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :e');
    $stmt->execute([':e' => 'admin@safari.local']);
    $u = $stmt->fetch();
    
    if ($u) {
      // Update existing user to be admin
      $adminId = (int)$u['id'];
      $pdo->prepare('UPDATE users SET is_admin = 1 WHERE id = :id')->execute([':id' => $adminId]);
    } else {
      // Create new admin user
      $hash = password_hash('admin@tours', PASSWORD_DEFAULT);
      $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, phone, is_admin) VALUES ("Administrator", "admin@safari.local", :p, NULL, 1)');
      $stmt->execute([':p' => $hash]);
      $adminId = (int)$pdo->lastInsertId();
    }
    
    $_SESSION['user_id'] = $adminId;
    $_SESSION['is_admin'] = true;
    echo json_encode(['success' => true]);
    exit;
  }

  // Update profile (name, phone)
  if ($method === 'POST' && $action === 'update_profile') {
    if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }
    $body = json_input();
    $name = trim($body['full_name'] ?? '');
    $phone = trim($body['phone'] ?? '');
    if ($name === '') { http_response_code(400); echo json_encode(['error' => 'Name required']); exit; }
    $stmt = $pdo->prepare('UPDATE users SET full_name = :n, phone = :ph WHERE id = :id');
    $stmt->execute([':n' => $name, ':ph' => $phone, ':id' => (int)$_SESSION['user_id']]);
    echo json_encode(['success' => true]);
    exit;
  }

  // Change password
  if ($method === 'POST' && $action === 'change_password') {
    if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }
    $body = json_input();
    $current = (string)($body['current_password'] ?? '');
    $next = (string)($body['new_password'] ?? '');
    if ($next === '') { http_response_code(400); echo json_encode(['error' => 'New password required']); exit; }
    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id');
    $stmt->execute([':id' => (int)$_SESSION['user_id']]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($current, $row['password_hash'])) {
      http_response_code(400);
      echo json_encode(['error' => 'Current password incorrect']);
      exit;
    }
    $hash = password_hash($next, PASSWORD_DEFAULT);
    $pdo->prepare('UPDATE users SET password_hash = :p WHERE id = :id')->execute([':p' => $hash, ':id' => (int)$_SESSION['user_id']]);
    echo json_encode(['success' => true]);
    exit;
  }

  if ($method === 'POST' && $action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
  }

  http_response_code(404);
  echo json_encode(['error' => 'Not found']);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Server error', 'message' => $e->getMessage()]);
}


