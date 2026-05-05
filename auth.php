<?php
if (!isset($_SESSION["status"])) {
    header("Location: login.php");
    exit();
};
