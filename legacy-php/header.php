<?php
// Authentication and session configurations are guarded via auth_guard or session files
require_once __DIR__ . '/../includes/session.inc.php';
require_login(); 

$loggedInUser = $_SESSION['user_fullname'] ?? 'User';
?>

<?php require_once __DIR__ . '../../includes/auth_guard.php'; ?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="../bootstrap-4.3.1-dist\css\bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="../CSS/styleA.css">
    <link rel="icon" href="../IMG/PNG/TESDA.png" type="image/png">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <title><?php echo htmlspecialchars($page_title ?? 'System Utility'); ?></title>

    <style>
      body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: #f8fafc;
        color: #1e293b;
      }
      
      /* Refined Structural Navigation Container Bar */
      .custom-navbar {
        background-color: #ffffff !important;
        border-bottom: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        padding: 0.75rem 1.5rem;
      }

      .navbar-brand-text {
        font-weight: 800;
        letter-spacing: -0.025em;
        color: #0f172a !important;
        font-size: 1.1rem;
      }

      /* Unified Link Component Matrix styling */
      .custom-navbar .nav-link {
        color: #64748b !important;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.5rem 1rem !important;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
      }

      .custom-navbar .nav-item.active .nav-link,
      .custom-navbar .nav-link:hover {
        color: #4f46e5 !important; /* Unified Indigo primary accent */
        background-color: #f1f5f9;
      }

      /* Streamlined Status Notification Component */
      .notification-bell {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 0.5rem;
        background-color: #1364cf;
        border: 1px solid #1364cf;
        transition: all 0.2s ease;
      }
      
      .notification-bell:hover {
        background-color: #01316e;
        transform: translateY(-1px);
      }

      .notification-bell img {
        width: 18px;
        height: 18px;
        object-fit: contain;
      }

      .notification-bell .badge-pill-counter {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 18px;
        height: 18px;
        padding: 0 4px;
        font-size: 0.65rem;
        font-weight: 800;
        line-height: 15px;
        color: #ffffff;
        background-color: #ef4444; /* Alert soft crimson red */
        border: 2px solid #ffffff;
        border-radius: 9999px;
        text-align: center;
      }

      .user-profile-tag {
        font-size: 0.825rem;
        color: #334155 !important;
        background-color: #f1f5f9;
        padding: 0.5rem 0.85rem;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
      }

      .btn-logout-link {
        font-size: 0.875rem;
        font-weight: 600;
        color: #64748b !important;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
      }
      
      .btn-logout-link:hover {
        color: #ef4444 !important;
        background-color: #fef2f2;
        text-decoration: none;
      }
    </style>
  </head>
  <body>

    <nav class="navbar navbar-expand-lg custom-navbar sticky-top">
      <div class="container-fluid max-w-6xl">
        
        <a class="navbar-brand d-flex align-items-center" href="Home.php">
          <img src="../IMG/PNG/TESD TRANS.png" width="28" height="28" class="mr-2" alt="TESDA Logo">
          <span class="navbar-brand-text">Documents Tracking System</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon" style="filter: invert(1); opacity: 0.6;"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item <?php echo (($active_page ?? '') === 'Home') ? 'active' : ''; ?>">
              <a class="nav-link" href="Home.php">Home</a>
            </li>
            <li class="nav-item <?php echo (($active_page ?? '') === 'Incoming') ? 'active' : ''; ?>">
              <a class="nav-link" href="Incoming.php">Incoming Documents</a>
            </li>
            <li class="nav-item <?php echo (($active_page ?? '') === 'Outgoing') ? 'active' : ''; ?>">
              <a class="nav-link" href="Outgoing.php">Outgoing Documents</a>
            </li>
            <li class="nav-item <?php echo (($active_page ?? '') === 'Users') ? 'active' : ''; ?>">
              <a class="nav-link" href="Users.php">Users</a>
            </li>
          </ul>

          <?php
          require_once __DIR__ . '/../includes/dts_conn.inc.php';

          $counterOutgoing = 0;
          $sqlOut = "SELECT COUNT(*) AS cnt FROM tbl_outgoing WHERE oud_docsnt= ''";
          $resultOut = $conn->query($sqlOut);
          if ($resultOut) {
            $row = $resultOut->fetch_assoc();
            $counterOutgoing = (int)($row['cnt'] ?? 0);
          }

          $counterIncoming = 0;
          $sqlIn = "SELECT COUNT(*) AS cnt FROM tbl_incoming WHERE ind_docres= 'No' OR ind_docrem = ''";
          $resultIn = $conn->query($sqlIn);
          if ($resultIn) {
            $row = $resultIn->fetch_assoc();
            $counterIncoming = (int)($row['cnt'] ?? 0);
          }
          ?>

          <div class="d-flex align-items-center tracking-navigation-actions">
            
            <a href="outgoingupdate.php" class="notification-bell mr-2" title="Outgoing Pending Actions">
              <img src="../IMG/PNG/outgoing.png" alt="Outgoing icon">
              <?php if ($counterOutgoing > 0): ?>
                <span class="badge-pill-counter"><?php echo $counterOutgoing; ?></span>
              <?php endif; ?>
            </a>
            
            <a href="incomingupdate.php" class="notification-bell mr-4" title="Incoming Pending Actions">
              <img src="../IMG/PNG/incoming.png" alt="Incoming icon">
              <?php if ($counterIncoming > 0): ?>
                <span class="badge-pill-counter"><?php echo $counterIncoming; ?></span>
              <?php endif; ?>
            </a>
            
            <span class="user-profile-tag font-weight-bold mr-2">
              <span style="color: #64748b; font-weight: 500;">User:</span> <?php echo htmlspecialchars($loggedInUser); ?>
            </span>
            
            <?php if (!isset($hide_logout) || !$hide_logout): ?>
              <a class="btn-logout-link" href="../logout.php">Logout</a>
            <?php endif; ?>
            
          </div>

        </div>
      </div>
    </nav>

<main class="max-w-6xl mx-auto px-4 py-10 space-y-12"><?php if (!isset($tailwind_enabled) || $tailwind_enabled !== false): ?><link rel="stylesheet" href="https://cdn.tailwindcss.com"><?php endif; ?>
