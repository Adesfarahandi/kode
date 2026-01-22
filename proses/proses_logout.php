<?php
session_start();

// hapus session
session_unset();
session_destroy();

header("Location: login.php?pesan=logout");
exit();
?>
