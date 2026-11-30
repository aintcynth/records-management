<?php
require_once __DIR__ . '/includes/dts_conn.inc.php';
require_once __DIR__ . '/includes/session.inc.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?error=invalid_request');
    exit();
}

$uname = isset($_POST['username']) ? trim($_POST['username']) : '';
$pwd   = isset($_POST['password']) ? $_POST['password'] : '';

if ($uname === '' || $pwd === '') {
    header('Location: index.php?error=emptyfields');
    exit();
}

// FIXED: Added name and ID columns to the select statement to feed register_user_session()
$sql = 'SELECT user_ID, user_Uname, user_Pword, user_Level, user_Fname, user_MInitial, user_Lname FROM tbl_users WHERE user_Uname = ? LIMIT 1';
$stmt = mysqli_stmt_init($conn);
if (!mysqli_stmt_prepare($stmt, $sql)) {
    header('Location: index.php?error=sqlerror');
    exit();
}

mysqli_stmt_bind_param($stmt, 's', $uname);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = $result ? mysqli_fetch_assoc($result) : null;

// Validate password
if (!$user || empty($user['user_Pword']) || !password_verify($pwd, $user['user_Pword'])) {
    header('Location: index.php?error=invalidlogin');
    exit();
}

// FIXED: Uses the custom function from session.php to save username, level, and format full name cleanly
register_user_session($user);

// Clean and cast user level to a safe integer type
$level = isset($_SESSION['user_Level']) ? (int)$_SESSION['user_Level'] : 0;

if ($level === 1) {
    header('Location: Admin/Home.php');
    exit();
}

if ($level === 2) {
    header('Location: Director/Home.php');
    exit();
}

if ($level === 3) {
    header('Location: User/Home.php');
    exit();
}

// Fallback if the database level is 0, NULL, or something else entirely
header('Location: index.php?error=invalidrole');
exit();