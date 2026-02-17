<?php $pageTitle = 'Functions'; require __DIR__ . '/includes/header.php'; ?>
<section class="card">
    <h2>School Functions</h2>
    <div class="function-grid">
        <?php foreach ($schoolFunctions as $function): ?>
            <article>
                <h3><?php echo htmlspecialchars($function['title']); ?></h3>
                <p><?php echo htmlspecialchars($function['description']); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
