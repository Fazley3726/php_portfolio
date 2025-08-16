<?php
require_once __DIR__ . '/functions.php';
$projects = load_json(PROJECTS_FILE);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Developer Portfolio</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="container">
  <nav class="nav">
    <a href="index.php" class="brand">My Portfolio</a>
    <div class="links">
      <a href="#projects">Projects</a>
      <a href="contact.php">Contact</a>
      <a href="admin.php">Admin</a>
    </div>
  </nav>
  <section class="hero">
    <h1>Hello, I'm <span class="accent">Fazley Rabbi</span> 👋</h1>
    <p class="sub">Junior Web Developer specializing in PHP, MySQL, and modern front‑end.</p>
    <a class="btn" href="#projects">View Projects</a>
    <a class="btn outline" href="contact.php">Hire Me</a>
  </section>
</header>

<main class="container">
  <section id="projects">
    <h2>Projects</h2>
    <div class="grid">
      <?php if (empty($projects)): ?>
        <p>No projects yet. Check back soon!</p>
      <?php else: ?>
        <?php foreach ($projects as $p): ?>
          <article class="card">
            <h3><?php echo h($p['title'] ?? 'Untitled'); ?></h3>
            <p><?php echo h($p['description'] ?? ''); ?></p>
            <?php if (!empty($p['link'])): ?>
              <p><a class="btn small" href="<?php echo h($p['link']); ?>" target="_blank" rel="noopener">View</a></p>
            <?php endif; ?>
            <?php if (!empty($p['tags']) && is_array($p['tags'])): ?>
              <div class="tags">
                <?php foreach ($p['tags'] as $t): ?>
                  <span class="tag"><?php echo h($t); ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

<footer class="container footer">
  <p>© <?php echo date('Y'); ?> Your Name • <a href="contact.php">Get in touch</a></p>
</footer>
</body>
</html>
