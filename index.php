<?php
$json = @file_get_contents(__DIR__ . '/profile.json');
$data = json_decode($json, true) ?: [];
$name = isset($data['name']) ? $data['name'] : 'Neznámý autor';
?>
<!doctype html>
<html lang="cs">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Profil - <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <header>
      <h1><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></h1>
    </header>
    <p>Server-side rendered PHP profil.</p>
    <?php if (!empty($data['skills']) && is_array($data['skills'])): ?>
    <section>
      <h2>Dovednosti</h2>
      <ul>
        <?php foreach ($data['skills'] as $skill): ?>
          <li><?php echo htmlspecialchars($skill, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endif; ?>
    <?php if (!empty($data['interests']) && is_array($data['interests'])): ?>
    <section>
      <h2>Zájmy</h2>
      <ul>
        <?php foreach ($data['interests'] as $interest): ?>
          <li><?php echo htmlspecialchars($interest, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endif; ?>

    <?php if (!empty($data['projects']) && is_array($data['projects'])): ?>
    <section>
      <h2>Projekty</h2>
      <ul>
        <?php foreach ($data['projects'] as $project): ?>
          <li><?php echo htmlspecialchars($project, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endif; ?>
  </main>
</body>
</html>
