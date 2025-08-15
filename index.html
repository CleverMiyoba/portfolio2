<?php
require_once __DIR__ . '/db.php';
$pdo = db();
$sth = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $sth->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Portfolio</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="brand">
        <div class="logo">CM</div>
        <div>
          <h1>CM TECHNOLOGIES</h1>
          <div class="tag">Full‑stack Developers — Tech Company</div>
        </div>
      </div>
      <div>
        <a class="admin-link" href="/portfolio-site/admin/">Admin Login</a>
      </div>
    </div>

    <div class="grid grid-2">
      <div class="card">
        <div class="hero">
          <div class="intro">
            <h2 style="margin:0">Hi, We are CM Tech</h2>
            <p class="small">We build web apps and clean UIs. Below are selected projects. Contact Us for collaborations.</p>
            <a class="btn btn-primary" href="#contact">Hire Us</a>
          </div>
          <img src="logo.png" alt="avatar" style="width:80px;height:80px;border-radius:12px;object-fit:cover">
        </div>

        <h3 style="margin-top:18px">Projects</h3>
        <div class="projects">
          <?php if (!$projects): ?>
            <div class="small">No projects yet — add some in the admin panel.</div>
          <?php else: foreach ($projects as $p): ?>
            <div class="project">
              <?php if ($p['image'] && file_exists(__DIR__.'/uploads/'.$p['image'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($p['image']); ?>" alt="project">
              <?php else: ?>
                <img src="assets/img/placeholder.png" alt="project">
              <?php endif; ?>
              <div>
                <div style="font-weight:600"><?php echo htmlspecialchars($p['title']); ?></div>
                <div class="small"><?php echo htmlspecialchars(substr($p['description'],0,140)); ?></div>
                <?php if ($p['url']): ?><a class="btn" href="<?php echo htmlspecialchars($p['url']); ?>" target="_blank">View</a><?php endif; ?>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>

      <div class="card" id="contact">
        <h3>Contact</h3>
        <?php if (isset($_GET['sent']) && $_GET['sent'] === '1'): ?>
          <div class="notice">Message sent — thanks, The team will reply soon.</div>
        <?php endif; ?>
        <form action="contact.php" method="post" style="margin-top:12px">
          <div class="form-row"><input type="text" name="name" placeholder="Your name" required></div>
          <div class="form-row"><input type="email" name="email" placeholder="Your email" required></div>
          <div class="form-row"><input type="text" name="subject" placeholder="Subject"></div>
          <div class="form-row"><textarea name="message" placeholder="Your message" required></textarea></div>
          <button class="btn btn-primary" type="submit">Send message</button>
        </form>
        <div class="footer">Or email: <span class="small"><?php echo htmlspecialchars(constant('SITE_OWNER_EMAIL')); ?></span></div>
      </div>
    </div>

    <div class="footer card" style="margin-top:16px">© <?php echo date('Y'); ?>  CM Technologies. All rights reserved</div>
  </div>
</body>
</html>
