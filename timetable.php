<?php $pageTitle = 'Time Table'; require __DIR__ . '/includes/header.php'; ?>
<section class="card">
    <h2>Time Table</h2>
    <table>
        <thead>
        <tr>
            <th>Time</th>
            <th>Subject</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($timeTable as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['time']); ?></td>
                <td><?php echo htmlspecialchars($row['subject']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
