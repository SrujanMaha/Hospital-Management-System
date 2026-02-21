<?php
session_start();

/* Destroy all admin session data */
session_unset();
session_destroy();

/* Redirect to Home Page */
header("Location: ../index.php");
exit();
?>