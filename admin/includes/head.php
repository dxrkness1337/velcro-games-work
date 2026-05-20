<?php
/** @var string $adminPageTitle */
$adminPageTitle = $adminPageTitle ?? 'Адмін панель';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php $assetBase = '../'; include __DIR__ . '/../../includes/theme_head_start.php'; ?>
<title><?php echo htmlspecialchars($adminPageTitle); ?> — Майстерня ігор</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/admin.css">
<?php $assetBase = '../'; include __DIR__ . '/../../includes/theme_head_end.php'; ?>
