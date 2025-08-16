<?php
require_once __DIR__ . '/functions.php';
$token = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Me</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="container">
  <nav class="nav">
    <a href="index.php" class="brand">My Portfolio</a>
    <div class="links">
      <a href="index.php#projects">Projects</a>
      <a href="contact.php" class="active">Contact</a>
      <a href="admin.php">Admin</a>
    </div>
  </nav>
</header>

<main class="container">
  <section>
    <h2>Contact Me</h2>
    <form method="post" action="save_message.php" class="form">
      <input type="hidden" name="csrf" value="<?php echo h($token); ?>">
      <label>
        Your Name
        <input type="text" name="name" required>
      </label>
      <label>
        Email
        <input type="email" name="email" required>
      </label>
      <label>
        Message
        <textarea name="message" rows="5" required></textarea>
      </label>
      <button class="btn" type="submit">Send</button>
    </form>
  </section>
</main>

<footer class="container footer">
  <p>© <?php echo date('Y'); ?> Your Name</p>
</footer>
</body>
</html>
