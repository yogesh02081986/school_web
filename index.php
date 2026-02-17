<?php $pageTitle = 'Home'; require __DIR__ . '/includes/header.php'; ?>
<section class="card">
    <h2>Welcome</h2>
    <p>
        Welcome to <?php echo htmlspecialchars($schoolName); ?>. This homepage gives a quick preview of our school,
        activities, daily schedule, and contact details.
    </p>
</section>

<section class="card preview-grid">
    <article>
        <h3>About Us</h3>
        <p>Know our mission, values, and commitment to quality education.</p>
        <a href="about.php">Read more →</a>
    </article>
    <article>
        <h3>Functions</h3>
        <p>Explore major school functions and annual events.</p>
        <a href="functions.php">View functions →</a>
    </article>
    <article>
        <h3>Time Table</h3>
        <p>Check the regular daily class schedule.</p>
        <a href="timetable.php">See time table →</a>
    </article>
    <article>
        <h3>Contact Us</h3>
        <p>Get in touch with the school office.</p>
        <a href="contact.php">Contact details →</a>
    </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
