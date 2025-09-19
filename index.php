<?php
include 'includes/config.php';
$pageTitle = 'Home - Government School Application System';
include 'includes/header.php';
?>

<div class="container">
    <div class="card">
        <h2>Welcome to the Government School Application System</h2>
        <p>This system helps students apply for schools online, reducing paperwork and training students for future university applications.</p>
        <div class="cta-buttons" style="margin-top: 30px;">
            <a href="learner/login.php" class="btn">Apply for School</a>
            <a href="learner/track.php" class="btn">Track Your Application</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>