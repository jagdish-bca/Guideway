<?php
/**
 * auth_guard.php
 * -------------------------------------------------------
 * Include this at the TOP of any page that requires login.
 *
 * Usage:
 *   <?php
 *   session_start();
 *   require_once('auth_guard.php');
 *   ?>
 *
 * If the user is not logged in, they are redirected to
 * signin.php with the current page as the destination
 * parameter so they land back here after signing in.
 * -------------------------------------------------------
 */

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {

    // Pass destination through so the Sign In → guide_details flow works
    $dest_param = '';
    if (isset($_GET['destination'])) {
        $dest_param = '?destination=' . urlencode($_GET['destination']);
    }

    // Show the styled access-denied page (not a bare redirect to signin)
    header("Location: access_denied.php" . $dest_param);
    exit();
}
?>
