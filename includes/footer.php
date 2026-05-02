<?php
/**
 * Footer Include
 */

$isLoggedIn = isset($_SESSION['user_id']);
?>

<?php if ($isLoggedIn): ?>
    </div><!-- /.p-8 content wrapper -->
</main><!-- /.main-panel -->
<?php else: ?>
</main><!-- /.auth-layout -->
<?php endif; ?>

<script src="<?php echo APP_URL; ?>/assets/js/app.js"></script>
</body>
</html>
