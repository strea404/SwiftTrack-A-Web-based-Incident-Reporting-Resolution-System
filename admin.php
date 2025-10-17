<?php
require_once __DIR__ . '/auth.php';
require_admin();
$user = current_user();

// Handle actions
$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0 && in_array($action, ['approve','reject'], true)) {
    $status = $action === 'approve' ? 'approved' : 'rejected';
    $stmt = db()->prepare('UPDATE incidents SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    header('Location: admin.php');
    exit;
}

// Fetch all incidents with user
$res = db()->query('SELECT i.id, i.title, i.status, i.created_at, u.name AS user_name, u.email AS user_email FROM incidents i JOIN users u ON u.id = i.user_id ORDER BY i.id DESC');
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin - Incident Report System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
  <header class="bg-white shadow">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
      <div class="font-semibold">Admin: <?php echo e($user['name']); ?></div>
      <nav class="space-x-4 text-sm">
        <a href="report.php" class="text-blue-600">Report</a>
        <a href="admin.php" class="text-blue-600">Admin</a>
        <a href="logout.php" class="text-gray-700">Logout</a>
      </nav>
    </div>
  </header>

  <main class="max-w-5xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">All Incidents</h1>
    <div class="overflow-x-auto bg-white shadow rounded">
      <table class="min-w-full text-sm">
        <thead>
          <tr class="text-left border-b">
            <th class="py-2 pr-4">ID</th>
            <th class="py-2 pr-4">Title</th>
            <th class="py-2 pr-4">Status</th>
            <th class="py-2 pr-4">User</th>
            <th class="py-2 pr-4">Email</th>
            <th class="py-2 pr-4">Created</th>
            <th class="py-2 pr-4">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr class="border-b hover:bg-gray-50">
            <td class="py-2 pr-4"><?php echo (int)$r['id']; ?></td>
            <td class="py-2 pr-4"><?php echo e($r['title']); ?></td>
            <td class="py-2 pr-4"><?php echo e($r['status']); ?></td>
            <td class="py-2 pr-4"><?php echo e($r['user_name']); ?></td>
            <td class="py-2 pr-4"><?php echo e($r['user_email']); ?></td>
            <td class="py-2 pr-4"><?php echo e($r['created_at']); ?></td>
            <td class="py-2 pr-4 space-x-2">
              <a class="text-green-600" href="admin.php?action=approve&id=<?php echo (int)$r['id']; ?>">Approve</a>
              <a class="text-red-600" href="admin.php?action=reject&id=<?php echo (int)$r['id']; ?>">Reject</a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?>
          <tr><td colspan="7" class="py-3 text-gray-500">No incidents yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
