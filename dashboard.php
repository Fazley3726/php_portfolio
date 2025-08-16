<?php
require_once __DIR__ . '/functions.php';
require_login();

$messages = load_json(MESSAGES_FILE);
$projects = load_json(PROJECTS_FILE);
$token = csrf_token();

// Add project
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_project') {
    if (!check_csrf($_POST['csrf'] ?? '')) {
        http_response_code(403); exit('Invalid CSRF token');
    }
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $tags = array_filter(array_map('trim', explode(',', $_POST['tags'] ?? '')));

    if ($title !== '') {
        $projects[] = [
            'id' => uniqid('prj_', true),
            'title' => $title,
            'description' => $description,
            'link' => $link,
            'tags' => $tags,
            'created_at' => date('c'),
        ];
        save_json(PROJECTS_FILE, $projects);
        header('Location: dashboard.php?added=1');
        exit;
    }
}

// Delete project
if (($_GET['delete_project'] ?? '') !== '') {
    $id = $_GET['delete_project'];
    $projects = array_values(array_filter($projects, fn($p) => ($p['id'] ?? '') !== $id));
    save_json(PROJECTS_FILE, $projects);
    header('Location: dashboard.php?deleted=1');
    exit;
}

// Delete message
if (($_GET['delete_message'] ?? '') !== '') {
    $id = $_GET['delete_message'];
    $messages = array_values(array_filter($messages, fn($m) => ($m['id'] ?? '') !== $id));
    save_json(MESSAGES_FILE, $messages);
    header('Location: dashboard.php?msg_deleted=1');
    exit;
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="container">
  <nav class="nav">
    <a href="index.php" class="brand">My Portfolio</a>
    <div class="links">
      <a href="dashboard.php" class="active">Dashboard</a>
      <a href="logout.php">Logout</a>
    </div>
  </nav>
</header>

<main class="container">
  <h2>Admin Dashboard</h2>

  <section class="card">
    <h3>Add Project</h3>
    <form method="post" class="form">
      <input type="hidden" name="csrf" value="<?php echo h($token); ?>">
      <input type="hidden" name="action" value="add_project">
      <label>Title
        <input type="text" name="title" required>
      </label>
      <label>Description
        <textarea name="description" rows="3"></textarea>
      </label>
      <label>Project Link (optional)
        <input type="url" name="link" placeholder="https://...">
      </label>
      <label>Tags (comma separated)
        <input type="text" name="tags" placeholder="php, html, css">
      </label>
      <button class="btn" type="submit">Add Project</button>
    </form>
  </section>

  <section>
    <h3>Projects (<?php echo count($projects); ?>)</h3>
    <div class="grid">
      <?php foreach ($projects as $p): ?>
        <article class="card">
          <div class="row space-between">
            <strong><?php echo h($p['title']); ?></strong>
            <a class="btn small danger" href="dashboard.php?delete_project=<?php echo h($p['id']); ?>" onclick="return confirm('Delete this project?')">Delete</a>
          </div>
          <p><?php echo h($p['description'] ?? ''); ?></p>
          <?php if (!empty($p['link'])): ?>
            <p><a class="btn small" href="<?php echo h($p['link']); ?>" target="_blank" rel="noopener">Open</a></p>
          <?php endif; ?>
          <?php if (!empty($p['tags'])): ?>
            <div class="tags">
              <?php foreach ($p['tags'] as $t): ?><span class="tag"><?php echo h($t); ?></span><?php endforeach; ?>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section>
    <h3>Messages (<?php echo count($messages); ?>)</h3>
    <?php if (empty($messages)): ?>
      <p>No messages yet.</p>
    <?php else: ?>
      <div class="list">
        <?php foreach (array_reverse($messages) as $m): ?>
          <div class="list-item">
            <div class="row space-between">
              <strong><?php echo h($m['name']); ?></strong>
              <a class="btn small danger" href="dashboard.php?delete_message=<?php echo h($m['id']); ?>" onclick="return confirm('Delete this message?')">Delete</a>
            </div>
            <div class="muted"><?php echo h($m['email']); ?> • <?php echo date('M d, Y H:i', strtotime($m['created_at'])); ?></div>
            <p><?php echo nl2br(h($m['message'])); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>

<footer class="container footer">
  <p>© <?php echo date('Y'); ?> Admin Area</p>
</footer>
</body>
</html>
