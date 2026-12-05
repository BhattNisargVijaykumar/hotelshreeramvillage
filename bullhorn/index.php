<?php
/**
 * Admin Management Panel — Hotel Shree Ram Village
 * Directly manages MySQL / phpMyAdmin tables:
 *   - table_bookings (check incoming reservations & update status)
 *   - menu_items (dynamically add, edit, toggle & remove menu dishes)
 *   - management_team (update owner names, designations & upload photos)
 *   - contact_messages (view & mark visitor messages read)
 */

require_once __DIR__ . '/../includes/data_loader.php';

$dbError = null;
$pdo = getDbConnection($dbError);
$flashSuccess = '';
$flashError = '';
$activeTab = isset($_GET['tab']) ? (string)$_GET['tab'] : 'reservations';
if (!in_array($activeTab, ['reservations', 'menu', 'owners', 'messages'], true)) {
    $activeTab = 'reservations';
}

/**
 * Safely uploads an owner photo to assets/images/management/ and returns relative path.
 */
function handleOwnerPhotoUpload($fileInputName, &$errorOut)
{
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$fileInputName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorOut = 'Photo upload failed (error code ' . (int)$file['error'] . ').';
        return null;
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        $errorOut = 'Photo size must be under 5 MB.';
        return null;
    }

    $imgInfo = @getimagesize($file['tmp_name']);
    if ($imgInfo === false) {
        $errorOut = 'Uploaded file is not a valid image.';
        return null;
    }

    $mimeMap = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $mime = $imgInfo['mime'] ?? '';
    if (!isset($mimeMap[$mime])) {
        $errorOut = 'Only JPG, PNG, and WEBP images are allowed.';
        return null;
    }

    $uploadDir = __DIR__ . '/../assets/images/management';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }

    $filename = 'owner_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $mimeMap[$mime];
    $destPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        $errorOut = 'Could not save uploaded photo to assets/images/management/.';
        return null;
    }

    return 'assets/images/management/' . $filename;
}

// --------------------------------------------------------------------------
// Handle POST Actions
// --------------------------------------------------------------------------
if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    if (isset($_POST['tab'])) {
        $activeTab = (string)$_POST['tab'];
    }

    try {
        if ($action === 'update_booking_status') {
            $id = (int)($_POST['id'] ?? 0);
            $status = (string)($_POST['status'] ?? 'pending');
            if ($id > 0 && in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
                $stmt = $pdo->prepare('UPDATE table_bookings SET status = :status WHERE id = :id');
                $stmt->execute([':status' => $status, ':id' => $id]);
                $flashSuccess = 'Reservation status updated.';
            }
        } elseif ($action === 'delete_booking') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM table_bookings WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $flashSuccess = 'Reservation deleted.';
            }
        } elseif ($action === 'add_menu_item') {
            $catId  = (int)($_POST['category_id'] ?? 1);
            $nameGu = trim((string)($_POST['name_gu'] ?? ''));
            $nameEn = trim((string)($_POST['name_en'] ?? ''));
            $descGu = trim((string)($_POST['description_gu'] ?? ''));
            $descEn = trim((string)($_POST['description_en'] ?? ''));
            $price  = max(0, (float)($_POST['price'] ?? 0));
            $isSpec = !empty($_POST['is_special']) ? 1 : 0;

            if ($nameGu === '' || $nameEn === '') {
                $flashError = 'Please enter both Gujarati and English dish names.';
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO menu_items (category_id, name_en, name_gu, description_en, description_gu, price, is_special, is_available)
                     VALUES (:cid, :nen, :ngu, :den, :dgu, :price, :spec, 1)'
                );
                $stmt->execute([
                    ':cid'   => $catId,
                    ':nen'   => $nameEn,
                    ':ngu'   => $nameGu,
                    ':den'   => $descEn !== '' ? $descEn : null,
                    ':dgu'   => $descGu !== '' ? $descGu : null,
                    ':price' => $price,
                    ':spec'  => $isSpec,
                ]);
                $flashSuccess = 'Added "' . $nameEn . '" to menu.';
            }
        } elseif ($action === 'update_menu_item') {
            $id     = (int)($_POST['id'] ?? 0);
            $catId  = (int)($_POST['category_id'] ?? 1);
            $nameGu = trim((string)($_POST['name_gu'] ?? ''));
            $nameEn = trim((string)($_POST['name_en'] ?? ''));
            $descGu = trim((string)($_POST['description_gu'] ?? ''));
            $descEn = trim((string)($_POST['description_en'] ?? ''));
            $price  = max(0, (float)($_POST['price'] ?? 0));
            $isSpec = !empty($_POST['is_special']) ? 1 : 0;
            $isAvail = !empty($_POST['is_available']) ? 1 : 0;

            if ($id > 0 && $nameGu !== '' && $nameEn !== '') {
                $stmt = $pdo->prepare(
                    'UPDATE menu_items
                     SET category_id = :cid, name_en = :nen, name_gu = :ngu,
                         description_en = :den, description_gu = :dgu,
                         price = :price, is_special = :spec, is_available = :avail
                     WHERE id = :id'
                );
                $stmt->execute([
                    ':cid'   => $catId,
                    ':nen'   => $nameEn,
                    ':ngu'   => $nameGu,
                    ':den'   => $descEn !== '' ? $descEn : null,
                    ':dgu'   => $descGu !== '' ? $descGu : null,
                    ':price' => $price,
                    ':spec'  => $isSpec,
                    ':avail' => $isAvail,
                    ':id'    => $id,
                ]);
                $flashSuccess = 'Menu item updated.';
            }
        } elseif ($action === 'delete_menu_item') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM menu_items WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $flashSuccess = 'Menu item removed from website.';
            }
        } elseif ($action === 'update_owner') {
            $id       = (int)($_POST['id'] ?? 0);
            $nameGu   = trim((string)($_POST['name_gu'] ?? ''));
            $nameEn   = trim((string)($_POST['name_en'] ?? ''));
            $roleGu   = trim((string)($_POST['role_gu'] ?? ''));
            $roleEn   = trim((string)($_POST['role_en'] ?? ''));
            $sortOrd  = (int)($_POST['sort_order'] ?? 0);
            $isActive = !empty($_POST['is_active']) ? 1 : 0;
            $photo    = trim((string)($_POST['existing_photo'] ?? 'assets/images/partner-1.jpg'));

            $uploadErr = '';
            $uploadedPath = handleOwnerPhotoUpload('photo_file', $uploadErr);
            if ($uploadErr !== '') {
                $flashError = $uploadErr;
            } else {
                if ($uploadedPath !== null) {
                    $photo = $uploadedPath;
                }
                if ($id > 0 && $nameEn !== '' && $nameGu !== '') {
                    $stmt = $pdo->prepare(
                        'UPDATE management_team
                         SET name_en = :nen, name_gu = :ngu, role_en = :ren, role_gu = :rgu,
                             photo_path = :photo, sort_order = :sort, is_active = :active
                         WHERE id = :id'
                    );
                    $stmt->execute([
                        ':nen'    => $nameEn,
                        ':ngu'    => $nameGu,
                        ':ren'    => $roleEn,
                        ':rgu'    => $roleGu,
                        ':photo'  => $photo,
                        ':sort'   => $sortOrd,
                        ':active' => $isActive,
                        ':id'     => $id,
                    ]);
                    $flashSuccess = 'Owner details updated (' . $nameEn . ').';
                }
            }
        } elseif ($action === 'add_owner') {
            $nameGu = trim((string)($_POST['name_gu'] ?? ''));
            $nameEn = trim((string)($_POST['name_en'] ?? ''));
            $roleGu = trim((string)($_POST['role_gu'] ?? ''));
            $roleEn = trim((string)($_POST['role_en'] ?? ''));
            $sortOrd = (int)($_POST['sort_order'] ?? 4);
            $photo  = 'assets/images/partner-1.jpg';

            $uploadErr = '';
            $uploadedPath = handleOwnerPhotoUpload('photo_file', $uploadErr);
            if ($uploadErr !== '') {
                $flashError = $uploadErr;
            } elseif ($nameEn === '' || $nameGu === '') {
                $flashError = 'Please enter owner name in both Gujarati and English.';
            } else {
                if ($uploadedPath !== null) {
                    $photo = $uploadedPath;
                }
                $stmt = $pdo->prepare(
                    'INSERT INTO management_team (name_en, name_gu, role_en, role_gu, photo_path, sort_order, is_active)
                     VALUES (:nen, :ngu, :ren, :rgu, :photo, :sort, 1)'
                );
                $stmt->execute([
                    ':nen'   => $nameEn,
                    ':ngu'   => $nameGu,
                    ':ren'   => $roleEn !== '' ? $roleEn : 'Partner',
                    ':rgu'   => $roleGu !== '' ? $roleGu : 'પાર્ટનર',
                    ':photo' => $photo,
                    ':sort'  => $sortOrd,
                ]);
                $flashSuccess = 'New owner/partner added.';
            }
        } elseif ($action === 'delete_owner') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM management_team WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $flashSuccess = 'Owner/partner removed.';
            }
        } elseif ($action === 'mark_message_read') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $flashSuccess = 'Message marked as read.';
            }
        } elseif ($action === 'delete_message') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $flashSuccess = 'Message deleted.';
            }
        }
    } catch (PDOException $e) {
        $flashError = 'Database error: ' . $e->getMessage();
    }
}

// --------------------------------------------------------------------------
// Load Data for Dashboard
// --------------------------------------------------------------------------
$bookings     = [];
$categories   = [];
$menuItems    = [];
$owners       = [];
$messages     = [];
$pendingCount = 0;
$unreadMsgCount = 0;
$statusFilter = isset($_GET['status']) ? (string)$_GET['status'] : 'all';

if ($pdo) {
    try {
        if (in_array($statusFilter, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $bStmt = $pdo->prepare('SELECT * FROM table_bookings WHERE status = :st ORDER BY booking_date DESC, created_at DESC');
            $bStmt->execute([':st' => $statusFilter]);
            $bookings = $bStmt->fetchAll();
        } else {
            $bookings = $pdo->query('SELECT * FROM table_bookings ORDER BY created_at DESC LIMIT 100')->fetchAll();
        }

        $pendingCount = (int)$pdo->query("SELECT COUNT(*) FROM table_bookings WHERE status = 'pending'")->fetchColumn();
        $unreadMsgCount = (int)$pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

        $categories = $pdo->query('SELECT * FROM menu_categories ORDER BY sort_order ASC, id ASC')->fetchAll();
        $menuItems  = $pdo->query(
            'SELECT m.*, c.name_en AS cat_en, c.name_gu AS cat_gu
             FROM menu_items m
             LEFT JOIN menu_categories c ON c.id = m.category_id
             ORDER BY c.sort_order ASC, m.sort_order ASC, m.id DESC'
        )->fetchAll();

        $owners   = $pdo->query('SELECT * FROM management_team ORDER BY sort_order ASC, id ASC')->fetchAll();
        $messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 100')->fetchAll();
    } catch (PDOException $e) {
        $dbError = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel | Hotel Shree Ram Village</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Gujarati:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --cream: #f7f0e4;
      --card: #fffaf2;
      --parchment: #efe3cf;
      --brown: #3d2817;
      --brown-mid: #6b4725;
      --gold: #d4a24c;
      --gold-dark: #9c7228;
      --border: rgba(156, 114, 40, 0.34);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Poppins', 'Noto Sans Gujarati', sans-serif;
      background: var(--cream);
      color: #2a1d12;
      line-height: 1.5;
    }
    .topbar {
      background: #1c150f;
      color: #f6efe2;
      padding: 14px 24px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      border-bottom: 2px solid var(--gold);
    }
    .topbar-title { font-size: 1.05rem; font-weight: 700; color: #e8c47a; }
    .topbar-links a {
      color: #fffaf0;
      text-decoration: none;
      margin-left: 14px;
      padding: 6px 14px;
      border-radius: 999px;
      border: 1px solid rgba(232, 196, 122, 0.45);
      font-size: 0.84rem;
      font-weight: 600;
    }
    .topbar-links a:hover { background: var(--gold); color: #1c150f; }

    .container { max-width: 1220px; margin: 24px auto; padding: 0 20px; }

    /* Stats Row */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
      margin-bottom: 22px;
    }
    .stat-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 16px 18px;
      text-decoration: none;
      color: inherit;
      box-shadow: 0 6px 18px rgba(42, 29, 18, 0.05);
      transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .stat-card:hover, .stat-card.active {
      transform: translateY(-2px);
      border-color: var(--gold-dark);
      box-shadow: 0 10px 24px rgba(156, 114, 40, 0.16);
    }
    .stat-card.active { background: linear-gradient(135deg, #fffaf2, #f5e9d3); }
    .stat-label { font-size: 0.8rem; color: #6c5a49; font-weight: 600; }
    .stat-value { font-size: 1.7rem; font-weight: 700; color: var(--brown); margin: 4px 0 2px; }
    .stat-sub { font-size: 0.78rem; color: var(--gold-dark); font-weight: 600; }

    /* Nav Tabs */
    .tabs-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 20px;
    }
    .tab-link {
      padding: 9px 18px;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: var(--card);
      color: var(--brown);
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 600;
    }
    .tab-link.active {
      background: linear-gradient(135deg, var(--brown), var(--brown-mid));
      color: #fff;
      border-color: var(--brown);
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 22px;
      margin-bottom: 22px;
      box-shadow: 0 8px 22px rgba(42, 29, 18, 0.05);
    }
    .card h2 { margin: 0 0 14px; font-size: 1.25rem; color: var(--brown); }

    .alert {
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 18px;
      font-size: 0.9rem;
      font-weight: 500;
    }
    .alert-ok { background: #e8f5e9; color: #1b5e20; border: 1px solid #a5d6a7; }
    .alert-err { background: #ffebee; color: #b71c1c; border: 1px solid #ef9a9a; }
    .alert-warn { background: #fff8e1; color: #795500; border: 1px solid #ffe082; }

    input, select, textarea, button {
      font-family: inherit;
      font-size: 0.86rem;
    }
    .ctrl {
      width: 100%;
      padding: 8px 11px;
      border-radius: 8px;
      border: 1px solid #cbb696;
      background: #fff;
    }
    .btn {
      padding: 8px 15px;
      border-radius: 8px;
      border: none;
      background: #9f6f26;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
    }
    .btn:hover { background: #7e551a; }
    .btn-danger { background: #c62828; }
    .btn-danger:hover { background: #9b1c1c; }
    .btn-sm { padding: 6px 11px; font-size: 0.78rem; }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
      gap: 12px;
      align-items: end;
    }
    .field label {
      display: block;
      font-size: 0.76rem;
      font-weight: 600;
      color: var(--brown);
      margin-bottom: 4px;
    }

    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.86rem; }
    th, td {
      text-align: left;
      padding: 10px 8px;
      border-bottom: 1px solid #eadcc7;
      vertical-align: middle;
    }
    th { background: var(--parchment); color: var(--brown); font-weight: 700; }

    .badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 0.74rem;
      font-weight: 700;
      text-transform: capitalize;
    }
    .badge-pending { background: #fff3cd; color: #856404; }
    .badge-confirmed { background: #d1e7dd; color: #0f5132; }
    .badge-completed { background: #cfe2ff; color: #084298; }
    .badge-cancelled { background: #f8d7da; color: #842029; }

    /* Owners Grid */
    .owners-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
      gap: 18px;
    }
    .owner-edit-card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 18px;
      display: grid;
      gap: 12px;
    }
    .owner-preview-row {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .owner-thumb {
      width: 76px;
      height: 76px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--gold);
      flex-shrink: 0;
    }

    @media (max-width: 900px) {
      .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
      .stats-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<header class="topbar">
  <div class="topbar-title">હોટલ શ્રી રામ વિલેજ • Admin Panel</div>
  <div class="topbar-links">
    <a href="../index.php" target="_blank">Open Live Website &#8599;</a>
  </div>
</header>

<main class="container">
  <?php if ($flashSuccess !== ''): ?>
    <div class="alert alert-ok"><?php echo e($flashSuccess); ?></div>
  <?php endif; ?>
  <?php if ($flashError !== ''): ?>
    <div class="alert alert-err"><?php echo e($flashError); ?></div>
  <?php endif; ?>

  <?php if (!$pdo || $dbError): ?>
    <div class="alert alert-err">
      <strong>MySQL / phpMyAdmin Not Connected:</strong> Please start MySQL in XAMPP and import
      <code>database/shreeramvillage.sql</code> in phpMyAdmin.<br>
      <small><?php echo e((string)$dbError); ?></small>
    </div>
  <?php else: ?>

    <!-- Summary Stats -->
    <div class="stats-grid">
      <a href="?tab=reservations" class="stat-card <?php echo $activeTab === 'reservations' ? 'active' : ''; ?>">
        <div class="stat-label">Table Reservations</div>
        <div class="stat-value"><?php echo count($bookings); ?></div>
        <div class="stat-sub">
          <?php echo $pendingCount > 0 ? ($pendingCount . ' New / Pending') : 'No pending reservations'; ?>
        </div>
      </a>

      <a href="?tab=menu" class="stat-card <?php echo $activeTab === 'menu' ? 'active' : ''; ?>">
        <div class="stat-label">Menu Items</div>
        <div class="stat-value"><?php echo count($menuItems); ?></div>
        <div class="stat-sub">Add, edit &amp; remove dishes</div>
      </a>

      <a href="?tab=owners" class="stat-card <?php echo $activeTab === 'owners' ? 'active' : ''; ?>">
        <div class="stat-label">Owners &amp; Partners</div>
        <div class="stat-value"><?php echo count($owners); ?></div>
        <div class="stat-sub">Update name, photo &amp; role</div>
      </a>

      <a href="?tab=messages" class="stat-card <?php echo $activeTab === 'messages' ? 'active' : ''; ?>">
        <div class="stat-label">Contact Messages</div>
        <div class="stat-value"><?php echo count($messages); ?></div>
        <div class="stat-sub"><?php echo $unreadMsgCount; ?> unread inquiries</div>
      </a>
    </div>

    <!-- Navigation Tabs -->
    <nav class="tabs-bar" aria-label="Admin sections">
      <a href="?tab=reservations" class="tab-link <?php echo $activeTab === 'reservations' ? 'active' : ''; ?>">
        &#128197; Check Reservations (<?php echo $pendingCount; ?> Pending)
      </a>
      <a href="?tab=menu" class="tab-link <?php echo $activeTab === 'menu' ? 'active' : ''; ?>">
        &#127858; Manage Menu (Add / Remove)
      </a>
      <a href="?tab=owners" class="tab-link <?php echo $activeTab === 'owners' ? 'active' : ''; ?>">
        &#128100; Owners &amp; Management
      </a>
      <a href="?tab=messages" class="tab-link <?php echo $activeTab === 'messages' ? 'active' : ''; ?>">
        &#128172; Messages (<?php echo $unreadMsgCount; ?>)
      </a>
    </nav>

    <!-- =====================================================================
         TAB 1: CHECK RESERVATIONS
         ===================================================================== -->
    <?php if ($activeTab === 'reservations'): ?>
      <?php if ($pendingCount > 0): ?>
        <div class="alert alert-warn">
          &#128276; <strong>Yes! New Reservation Received:</strong> You have
          <strong><?php echo $pendingCount; ?></strong> pending table reservation(s) waiting for confirmation.
        </div>
      <?php else: ?>
        <div class="alert alert-ok">
          &#10003; All current reservations are reviewed (no pending reservations right now).
        </div>
      <?php endif; ?>

      <div class="card">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;">
          <h2 style="margin:0;">Table Reservations</h2>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <?php foreach (['all' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $stKey => $stLabel): ?>
              <a href="?tab=reservations&status=<?php echo $stKey; ?>"
                 class="tab-link <?php echo $statusFilter === $stKey ? 'active' : ''; ?>"
                 style="padding:5px 12px;font-size:0.78rem;"><?php echo $stLabel; ?></a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Code</th>
                <th>Guest &amp; Note</th>
                <th>Phone</th>
                <th>Date &amp; Time</th>
                <th>Guests</th>
                <th>Seating</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($bookings)): ?>
                <tr><td colspan="8" style="text-align:center;color:#6c5a49;padding:24px;">No reservations found yet.</td></tr>
              <?php else: foreach ($bookings as $b): ?>
                <tr>
                  <td><strong><?php echo e($b['booking_code']); ?></strong><br><small style="color:#6c5a49;"><?php echo e($b['created_at']); ?></small></td>
                  <td>
                    <strong><?php echo e($b['customer_name']); ?></strong>
                    <?php if (!empty($b['special_request'])): ?>
                      <br><small style="color:#6c5a49;">Note: <?php echo e($b['special_request']); ?></small>
                    <?php endif; ?>
                  </td>
                  <td><a href="tel:<?php echo e($b['phone']); ?>"><?php echo e($b['phone']); ?></a></td>
                  <td><?php echo e($b['booking_date']); ?><br><small><?php echo e($b['booking_time']); ?></small></td>
                  <td><strong><?php echo (int)$b['guests']; ?></strong></td>
                  <td><?php echo e($b['booking_type']); ?></td>
                  <td><span class="badge badge-<?php echo e($b['status']); ?>"><?php echo e($b['status']); ?></span></td>
                  <td>
                    <div style="display:flex;gap:6px;align-items:center;">
                      <form method="POST" style="display:flex;gap:5px;">
                        <input type="hidden" name="tab" value="reservations">
                        <input type="hidden" name="action" value="update_booking_status">
                        <input type="hidden" name="id" value="<?php echo (int)$b['id']; ?>">
                        <select name="status" class="ctrl" style="width:auto;padding:5px 8px;">
                          <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $st): ?>
                            <option value="<?php echo $st; ?>" <?php echo $b['status'] === $st ? 'selected' : ''; ?>><?php echo ucfirst($st); ?></option>
                          <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm">Update</button>
                      </form>
                      <form method="POST" onsubmit="return confirm('Delete this reservation?');">
                        <input type="hidden" name="tab" value="reservations">
                        <input type="hidden" name="action" value="delete_booking">
                        <input type="hidden" name="id" value="<?php echo (int)$b['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    <!-- =====================================================================
         TAB 2: MANAGE MENU DYNAMICALLY (ADD, EDIT, REMOVE)
         ===================================================================== -->
    <?php elseif ($activeTab === 'menu'): ?>
      <div class="card">
        <h2>+ Add New Menu Dish</h2>
        <form method="POST" class="form-grid">
          <input type="hidden" name="tab" value="menu">
          <input type="hidden" name="action" value="add_menu_item">

          <div class="field">
            <label>Category</label>
            <select name="category_id" class="ctrl" required>
              <?php foreach ($categories as $c): ?>
                <option value="<?php echo (int)$c['id']; ?>"><?php echo e($c['name_gu']); ?> / <?php echo e($c['name_en']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field">
            <label>Gujarati Name *</label>
            <input type="text" name="name_gu" class="ctrl" placeholder="દા.ત. સ્પેશિયલ પનીર" required>
          </div>

          <div class="field">
            <label>English Name *</label>
            <input type="text" name="name_en" class="ctrl" placeholder="e.g. Special Paneer" required>
          </div>

          <div class="field">
            <label>Price (&#8377;) *</label>
            <input type="number" step="1" min="0" name="price" class="ctrl" placeholder="180" required>
          </div>

          <div class="field">
            <label>Gujarati Description</label>
            <input type="text" name="description_gu" class="ctrl" placeholder="ટૂંકું વર્ણન (Optional)">
          </div>

          <div class="field">
            <label>English Description</label>
            <input type="text" name="description_en" class="ctrl" placeholder="Short description (Optional)">
          </div>

          <div class="field" style="display:flex;align-items:center;gap:8px;padding-bottom:8px;">
            <input type="checkbox" id="newItemSpecial" name="is_special" value="1">
            <label for="newItemSpecial" style="margin:0;">Mark as Special</label>
          </div>

          <div class="field">
            <button type="submit" class="btn" style="width:100%;">+ Add Dish to Menu</button>
          </div>
        </form>
      </div>

      <div class="card">
        <h2>Current Menu Items (<?php echo count($menuItems); ?>)</h2>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Category</th>
                <th>Gujarati &amp; English Name</th>
                <th>Description</th>
                <th>Price (&#8377;)</th>
                <th>Flags</th>
                <th>Save / Remove</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($menuItems as $m): $formId = 'menuForm_' . (int)$m['id']; ?>
                <tr>
                  <td>
                    <select name="category_id" form="<?php echo $formId; ?>" class="ctrl" style="min-width:130px;">
                      <?php foreach ($categories as $c): ?>
                        <option value="<?php echo (int)$c['id']; ?>" <?php echo (int)$c['id'] === (int)$m['category_id'] ? 'selected' : ''; ?>>
                          <?php echo e($c['name_en']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                  <td>
                    <input type="text" name="name_gu" form="<?php echo $formId; ?>" class="ctrl" value="<?php echo e($m['name_gu']); ?>" style="margin-bottom:5px;min-width:160px;" required>
                    <input type="text" name="name_en" form="<?php echo $formId; ?>" class="ctrl" value="<?php echo e($m['name_en']); ?>" style="min-width:160px;" required>
                  </td>
                  <td>
                    <input type="text" name="description_gu" form="<?php echo $formId; ?>" class="ctrl" value="<?php echo e($m['description_gu']); ?>" placeholder="Gujarati desc" style="margin-bottom:5px;min-width:160px;">
                    <input type="text" name="description_en" form="<?php echo $formId; ?>" class="ctrl" value="<?php echo e($m['description_en']); ?>" placeholder="English desc" style="min-width:160px;">
                  </td>
                  <td>
                    <input type="number" step="1" min="0" name="price" form="<?php echo $formId; ?>" class="ctrl" value="<?php echo number_format((float)$m['price'], 0, '.', ''); ?>" style="width:82px;" required>
                  </td>
                  <td>
                    <label style="display:block;font-size:0.78rem;white-space:nowrap;">
                      <input type="checkbox" name="is_special" form="<?php echo $formId; ?>" value="1" <?php echo !empty($m['is_special']) ? 'checked' : ''; ?>> Special
                    </label>
                    <label style="display:block;font-size:0.78rem;white-space:nowrap;">
                      <input type="checkbox" name="is_available" form="<?php echo $formId; ?>" value="1" <?php echo !empty($m['is_available']) ? 'checked' : ''; ?>> Visible
                    </label>
                  </td>
                  <td>
                    <div style="display:flex;gap:6px;">
                      <form id="<?php echo $formId; ?>" method="POST">
                        <input type="hidden" name="tab" value="menu">
                        <input type="hidden" name="action" value="update_menu_item">
                        <input type="hidden" name="id" value="<?php echo (int)$m['id']; ?>">
                        <button type="submit" class="btn btn-sm">Save</button>
                      </form>
                      <form method="POST" onsubmit="return confirm('Remove <?php echo e(addslashes($m['name_en'])); ?> from menu?');">
                        <input type="hidden" name="tab" value="menu">
                        <input type="hidden" name="action" value="delete_menu_item">
                        <input type="hidden" name="id" value="<?php echo (int)$m['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    <!-- =====================================================================
         TAB 3: OWNERS & MANAGEMENT (NAME, PHOTO UPLOAD, DESIGNATION)
         ===================================================================== -->
    <?php elseif ($activeTab === 'owners'): ?>
      <div class="card">
        <h2>Update Owners / Partners (Name, Photo &amp; Designation)</h2>
        <div class="owners-grid">
          <?php foreach ($owners as $o): ?>
            <div class="owner-edit-card">
              <div class="owner-preview-row">
                <img class="owner-thumb" src="../<?php echo e($o['photo_path']); ?>" alt="<?php echo e($o['name_en']); ?>">
                <div>
                  <strong style="color:var(--brown);font-size:1rem;"><?php echo e($o['name_gu']); ?></strong><br>
                  <span style="font-size:0.86rem;color:#6c5a49;"><?php echo e($o['name_en']); ?> • <?php echo e($o['role_en']); ?></span>
                </div>
              </div>

              <form method="POST" enctype="multipart/form-data" style="display:grid;gap:9px;">
                <input type="hidden" name="tab" value="owners">
                <input type="hidden" name="action" value="update_owner">
                <input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>">
                <input type="hidden" name="existing_photo" value="<?php echo e($o['photo_path']); ?>">

                <div class="field">
                  <label>Owner Name (Gujarati) *</label>
                  <input type="text" name="name_gu" class="ctrl" value="<?php echo e($o['name_gu']); ?>" required>
                </div>
                <div class="field">
                  <label>Owner Name (English) *</label>
                  <input type="text" name="name_en" class="ctrl" value="<?php echo e($o['name_en']); ?>" required>
                </div>
                <div class="field">
                  <label>Designation (Gujarati) *</label>
                  <input type="text" name="role_gu" class="ctrl" value="<?php echo e($o['role_gu']); ?>" required>
                </div>
                <div class="field">
                  <label>Designation (English) *</label>
                  <input type="text" name="role_en" class="ctrl" value="<?php echo e($o['role_en']); ?>" required>
                </div>
                <div class="field">
                  <label>Upload New Photo (JPG/PNG/WEBP)</label>
                  <input type="file" name="photo_file" accept="image/jpeg,image/png,image/webp" class="ctrl">
                </div>
                <div style="display:flex;gap:10px;align-items:center;">
                  <div class="field" style="flex:1;">
                    <label>Display Order</label>
                    <input type="number" name="sort_order" class="ctrl" value="<?php echo (int)$o['sort_order']; ?>">
                  </div>
                  <label style="font-size:0.82rem;padding-top:18px;display:flex;align-items:center;gap:6px;">
                    <input type="checkbox" name="is_active" value="1" <?php echo !empty($o['is_active']) ? 'checked' : ''; ?>> Show on site
                  </label>
                </div>

                <div style="display:flex;gap:8px;margin-top:4px;">
                  <button type="submit" class="btn" style="flex:1;">Save Changes</button>
                </div>
              </form>

              <form method="POST" onsubmit="return confirm('Remove <?php echo e(addslashes($o['name_en'])); ?>?');">
                <input type="hidden" name="tab" value="owners">
                <input type="hidden" name="action" value="delete_owner">
                <input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>">
                <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">Remove Owner</button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="card">
        <h2>+ Add Another Owner / Partner</h2>
        <form method="POST" enctype="multipart/form-data" class="form-grid">
          <input type="hidden" name="tab" value="owners">
          <input type="hidden" name="action" value="add_owner">

          <div class="field">
            <label>Name (Gujarati) *</label>
            <input type="text" name="name_gu" class="ctrl" placeholder="દા.ત. રમેશભાઈ પટેલ" required>
          </div>
          <div class="field">
            <label>Name (English) *</label>
            <input type="text" name="name_en" class="ctrl" placeholder="e.g. Rameshbhai Patel" required>
          </div>
          <div class="field">
            <label>Designation (Gujarati) *</label>
            <input type="text" name="role_gu" class="ctrl" placeholder="મેનેજિંગ પાર્ટનર" required>
          </div>
          <div class="field">
            <label>Designation (English) *</label>
            <input type="text" name="role_en" class="ctrl" placeholder="Managing Partner" required>
          </div>
          <div class="field">
            <label>Upload Photo</label>
            <input type="file" name="photo_file" accept="image/jpeg,image/png,image/webp" class="ctrl">
          </div>
          <div class="field">
            <label>Order</label>
            <input type="number" name="sort_order" class="ctrl" value="<?php echo count($owners) + 1; ?>">
          </div>
          <div class="field">
            <button type="submit" class="btn" style="width:100%;">+ Add Owner</button>
          </div>
        </form>
      </div>

    <!-- =====================================================================
         TAB 4: CONTACT MESSAGES
         ===================================================================== -->
    <?php elseif ($activeTab === 'messages'): ?>
      <div class="card">
        <h2>Contact Messages (<?php echo count($messages); ?>)</h2>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Received</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($messages)): ?>
                <tr><td colspan="5" style="text-align:center;color:#6c5a49;padding:24px;">No messages received yet.</td></tr>
              <?php else: foreach ($messages as $msg): ?>
                <tr>
                  <td><strong><?php echo e($msg['name']); ?></strong></td>
                  <td><a href="tel:<?php echo e($msg['phone']); ?>"><?php echo e($msg['phone']); ?></a></td>
                  <td><?php echo e($msg['message']); ?></td>
                  <td><small><?php echo e($msg['created_at']); ?></small></td>
                  <td>
                    <div style="display:flex;gap:6px;align-items:center;">
                      <?php if ((int)$msg['is_read'] === 1): ?>
                        <span class="badge badge-confirmed">Read</span>
                      <?php else: ?>
                        <form method="POST">
                          <input type="hidden" name="tab" value="messages">
                          <input type="hidden" name="action" value="mark_message_read">
                          <input type="hidden" name="id" value="<?php echo (int)$msg['id']; ?>">
                          <button type="submit" class="btn btn-sm">Mark Read</button>
                        </form>
                      <?php endif; ?>
                      <form method="POST" onsubmit="return confirm('Delete this message?');">
                        <input type="hidden" name="tab" value="messages">
                        <input type="hidden" name="action" value="delete_message">
                        <input type="hidden" name="id" value="<?php echo (int)$msg['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

  <?php endif; ?>
</main>
</body>
</html>
