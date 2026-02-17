<?php
require_once __DIR__ . '/data.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $schoolName : $schoolName;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="hero">
    <div class="overlay">
        <h1><?php echo htmlspecialchars($schoolName); ?></h1>
        <p>Learning Today, Leading Tomorrow · <?php echo htmlspecialchars($today); ?></p>
    </div>
</header>
<nav class="menu">
    <ul>
        <?php foreach ($menuItems as $file => $label): ?>
            <li>
                <a class="<?php echo $currentPage === $file ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($file); ?>">
                    <?php echo htmlspecialchars($label); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
<main>
