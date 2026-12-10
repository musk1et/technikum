<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION["zalogowany"]) || empty($_SESSION["rola"])) {
    header("Location: login_kontroler.php");
    exit;
}
