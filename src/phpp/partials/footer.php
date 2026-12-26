<?php
if (isset($connection) && $connection instanceof mysqli) {
    $connection->close();
}
?>
<footer class="footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Akhbar — Academic News Portal</p>
    </div>
</footer>
</body>
</html>
