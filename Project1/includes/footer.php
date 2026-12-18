</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <img src="<?= $base ?>assets/img/logo.png" alt="AM Sports Academy" width="480" height="320" loading="lazy" class="footer-logo">
            <p class="kicker">Train · Play · Excel</p>
            <p class="muted">Build strength. Boost confidence. Achieve more.</p>
        </div>
        <div>
            <h2>Explore</h2>
            <ul>
                <li><a href="<?= $base ?>index.php">Home</a></li>
                <li><a href="<?= $base ?>sports.php">All Sports</a></li>
                <li><a href="<?= $base ?>about.php">About Us</a></li>
                <li><a href="<?= $base ?>contact.php">Contact</a></li>
            </ul>
        </div>
        <div>
            <h2>Join in</h2>
            <ul>
                <li><a href="<?= $base ?>description.php">Description</a></li>
                <li><a href="<?= $base ?>timeslots.php">Time Slots</a></li>
                <li><a href="<?= $base ?>trials.php">Trials</a></li>
                <li><a href="<?= $base ?>register.php">Registration</a></li>
                <li><a href="<?= $base ?>status.php">Check Status</a></li>
            </ul>
        </div>
        <div>
            <h2>Reach us</h2>
            <ul>
                <li><a href="tel:<?= e(SITE_PHONE) ?>"><?= e(SITE_PHONE) ?></a></li>
                <li><?= e(SITE_ADDRESS) ?></li>
                <li><a href="<?= $base ?>admin/login.php">Staff login</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> AM Sports Academy. All rights reserved.</div>
</footer>
<script src="<?= $base ?>assets/js/main.js"></script>
</body>
</html>
