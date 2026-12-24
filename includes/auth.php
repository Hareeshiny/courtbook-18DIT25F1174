
<?php
/*
 * Full Name: HAREESHINY A/P S RAJANDRAN
 * Student Reg. Number: 18DIT25F1174
 * Class: DIT4D
 * Track & Group: SW4_G2
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
        $_SESSION = [];

        session_destroy();

        header('Location: login.php?status=timeout');
        exit;
    }
}

$_SESSION['last_activity'] = time();
