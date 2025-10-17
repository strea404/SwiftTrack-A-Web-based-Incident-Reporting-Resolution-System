<?php
require_once __DIR__ . '/auth.php';
require_login();
$user = current_user();

$info = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($title === '' || $description === '') {
        $error = 'All fields are required';
    } else {
        $stmt = db()->prepare('INSERT INTO incidents(user_id, title, description) VALUES(?,?,?)');
        $uid = $user['id'];
        $stmt->bind_param('iss', $uid, $title, $description);
        if ($stmt->execute()) {
            $info = 'Report submitted. Status: pending';
        } else {
            $error = 'Failed to submit report';
        }
    }
}

// Fetch user's incidents
$stmt = db()->prepare('SELECT id, title, status, created_at FROM incidents WHERE user_id = ? ORDER BY id DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$myIncidents = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Report - Incident Report System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
  <header class="bg-white shadow">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
      <div class="font-semibold">Hello, <?php echo e($user['name']); ?></div>
      <nav class="space-x-4 text-sm">
        <a href="report.php" class="text-blue-600">Report</a>
        <?php if (($user['role'] ?? 'user') === 'admin'): ?>
          <a href="admin.php" class="text-blue-600">Admin</a>
        <?php endif; ?>
        <a href="logout.php" class="text-gray-700">Logout</a>
      </nav>
    </div>
  </header>

  <main class="max-w-5xl mx-auto p-4">
    <div class="grid md:grid-cols-2 gap-6">
      <section class="bg-white shadow rounded p-6">
        <h2 class="text-xl font-semibold mb-4">Submit Incident</h2>
        <?php if ($info): ?><div class="mb-4 p-3 rounded bg-green-100 text-green-700"><?php echo e($info); ?></div><?php endif; ?>
        <?php if ($error): ?><div class="mb-4 p-3 rounded bg-red-100 text-red-700"><?php echo e($error); ?></div><?php endif; ?>
        <form method="post" class="space-y-4">
          <div>
            <label class="block text-sm font-medium mb-1">Title</label>
            <input name="title" type="text" class="w-full border rounded px-3 py-2" required />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="5" class="w-full border rounded px-3 py-2" required></textarea>
          </div>
          <button class="bg-blue-600 hover:bg-blue-700 text-white rounded px-3 py-2">Submit</button>
        </form>
      </section>

      <section class="bg-white shadow rounded p-6">
        <h2 class="text-xl font-semibold mb-4">My Reports</h2>
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="text-left border-b">
                <th class="py-2 pr-4">ID</th>
                <th class="py-2 pr-4">Title</th>
                <th class="py-2 pr-4">Status</th>
                <th class="py-2 pr-4">Created</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($myIncidents as $r): ?>
              <tr class="border-b hover:bg-gray-50">
                <td class="py-2 pr-4"><?php echo (int)$r['id']; ?></td>
                <td class="py-2 pr-4"><?php echo e($r['title']); ?></td>
                <td class="py-2 pr-4"><?php echo e($r['status']); ?></td>
                <td class="py-2 pr-4"><?php echo e($r['created_at']); ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (!$myIncidents): ?>
              <tr><td colspan="4" class="py-3 text-gray-500">No reports yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
