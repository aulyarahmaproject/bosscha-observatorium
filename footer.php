
<!-- FOOTER -->
<footer>
    <p>
        &copy; 2026 Observatorium Bosscha.
        ║ Aulya Rahma ║ 250911726053.
    </p>

    <?php if (!isset($_SESSION['id_admin'])) { ?>
        <a href="login.php" class="footer-admin-link">
            Login Admin
        </a>
    <?php } ?>
</footer>
