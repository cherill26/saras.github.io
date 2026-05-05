<?php
session_start();
if (!isset($_SESSION["status"])) {
    header("Location: login_admin.php");
    exit();
};
?>