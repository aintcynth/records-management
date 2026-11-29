<?php
// Enforce user authentication first
require_once __DIR__ . '/../includes/session.inc.php';
require_login();

$page_title = 'INCOMING - ADMIN';
$active_page = 'Incoming';
$hide_logout = false;

require_once __DIR__ . '/header.php';
require_once __DIR__ . '/includes/dts_conn.inc.php';

// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');

$getdate = date("m/d/y");
$getyear = date("Y");
$getmon = date("m");
$getday = date("d");
$getdocsub = "";
$geterror = "";
$getseriesnum = 1;

// Automate the numbering sequence start
$sql = "SELECT * FROM tbl_incoming ORDER BY ind_ctrlnum DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $getdataseries = $row['ind_ctrlseries'];
        $getyear = $row['ind_ctrlyear'];
        $getseriesnum = $getdataseries + 1;
    }
}

$getyearnow = date("y");
$getmonthnow = date("m");
$getdatenow = date("d");

if ($getyear < $getyearnow) {
    $ctrlyear = $getyearnow;
    $getseriesnum = 1;
} else {
    $ctrlyear = $getyearnow; 
}

if ($getseriesnum < 10) {
    $ctrlseries = "000" . $getseriesnum;
} else if ($getseriesnum < 100) {
    $ctrlseries = "00" . $getseriesnum;
} else if ($getseriesnum < 1000) {
    $ctrlseries = "0" . $getseriesnum;
} else {
    $ctrlseries = $getseriesnum;
}

// Dynamic users list for drop-downs
$users = [];
$user_sql = "SELECT user_Fname, user_MInitial, user_Lname FROM tbl_users ORDER BY user_Lname ASC";
$user_result = $conn->query($user_sql);

if ($user_result && $user_result->num_rows > 0) {
    while ($user_row = $user_result->fetch_assoc()) {
        $firstName = trim($user_row['user_Fname']);
        $middleInitial = trim($user_row['user_MInitial']);
        $lastName = trim($user_row['user_Lname']);
        
        $fullName = $firstName;
        if (!empty($middleInitial)) {
            $fullName .= ' ' . $middleInitial;
        }
        $fullName .= ' ' . $lastName;
        $users[] = $fullName;
    }
}

// Status notification alerts
if (isset($_GET['error'])) {
    if ($_GET['error'] == "success" || $_GET['error'] == "successinsert") {
        $geterror = "Record Saved Successfully";
    } elseif ($_GET['error'] == "inserterror" || $_GET['error'] == "inserterrorinsert") {
        $geterror = "Something Went Wrong";
    } elseif ($_GET['error'] == "emptydate" || $_GET['error'] == "emptydateinsert") {
        $geterror = "Date of Deadline not Set";
    } elseif ($_GET['error'] == "upload") {
        $geterror = "File Uploaded Successfully!";
    }
}

// ==========================================
// LIGHTWEIGHT PAGINATION CONFIGURATION
// ==========================================
$limit = 25; 
$page = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
if ($page < 1) { $page = 1; }
$offset = ($page - 1) * $limit;

$searchQueryString = "";
?>

<style>
  .custom-dashboard-card {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    overflow: hidden;
    margin-bottom: 2rem;
  }
  .modal-custom-header {
    background-color: #0f172a;
    border-bottom: 1px solid #1e293b;
    padding: 1.25rem 1.5rem;
  }
  .form-section-title {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #4f46e5;
    margin-top: 1.25rem;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
  }
  .form-section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background-color: #e2e8f0;
    margin-left: 1rem;
  }
  .custom-label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    margin-bottom: 0.5rem;
  }
  .custom-input-field {
    border-radius: 0.5rem !important;
    border: 1px solid #cbd5e1 !important;
    font-size: 0.875rem !important;
    padding: 0.5rem 0.75rem !important;
    color: #334155 !important;
    background-color: #ffffff !important;
    height: calc(2.25rem + 2px) !important;
    transition: all 0.2s ease !important;
  }
  .custom-input-field:focus {
    border-color: #4f46e5 !important;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
    outline: none !important;
  }
  textarea.custom-input-field {
    height: auto !important;
  }
  .custom-table-head th {
    background-color: #f8fafc !important;
    color: #475569 !important;
    font-weight: 700 !important;
    font-size: 0.725rem !important;
    letter-spacing: 0.05em !important;
    padding: 1rem 0.75rem !important;
    border-bottom: 2px solid #e2e8f0 !important;
    text-transform: uppercase;
  }
  .table-interactive-row td {
    padding: 0.85rem 0.75rem !important;
    vertical-align: middle !important;
    font-size: 0.85rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9 !important;
  }
  .table-interactive-row:hover {
    background-color: #f8fafc;
  }
  .btn-indigo {
    background-color: #4f46e5;
    color: #ffffff;
    border: none;
    border-radius: 0.5rem;
    font-weight: 700;
    font-size: 0.875rem;
    padding: 0.625rem 1.25rem;
    transition: all 0.15s ease;
  }
  .btn-indigo:hover {
    background-color: #4338ca;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
  }
</style>

<div class="container-fluid px-4 py-4">

  <?php if(!empty($geterror)): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-lg shadow-sm border-0 font-weight-bold mb-4" role="alert" style="background-color: #dcfce7; color: #15803d;">
      <i class="mr-2">✔</i> <?php echo htmlspecialchars($geterror); ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: #15803d; opacity: 0.8;">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <div class="custom-dashboard-card mx-auto mt-2">
    <div class="p-4 bg-white border-b d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-bottom-color: #e2e8f0 !important;">
      <div>
        <h4 class="m-0 font-weight-bold text-dark uppercase tracking-wider" style="font-size: 0.95rem; text-transform: uppercase; color: #1e293b !important;">
          <span class="d-inline-block rounded-sm mr-2" style="width: 5px; height: 14px; background-color: #4f46e5; vertical-align: middle;"></span>
          Incoming Master Storage Index
        </h4>
        <p class="text-muted small m-0 mt-1">Filter, extract, and monitor routing execution histories.</p>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-indigo font-weight-bold shadow-sm rounded-lg px-3 py-2 mr-2" data-toggle="modal" data-target="#incomingRegistrationModal">
          + Register Incoming Document
        </button>
        <form action="includes/dts_reg.inc.php" method="post" class="m-0">
          <button class="btn btn-success btn-sm font-weight-bold px-3 py-2 shadow-sm rounded-lg" type="submit" name="export-excel">Export Excel Matrix</button>
        </form>
      </div>
    </div>

    <div class="p-4 bg-white">
      <!-- ADVANCED FILTER & SEARCH PANEL WITH DATE RANGE -->
      <div class="mb-4 p-3 rounded-lg border bg-light" style="border-color: #e2e8f0 !important;">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="m-0 font-weight-bold text-dark" style="font-size: 0.85rem; text-transform: uppercase;">
            <i class="mr-1 text-indigo">🔍</i> Document Search & Advanced Filters
          </h6>
          <button class="btn btn-sm btn-outline-secondary font-weight-bold" type="button" data-toggle="collapse" data-target="#advancedFilterCollapse" aria-expanded="false" aria-controls="advancedFilterCollapse">
            Toggle Advanced Filters ▾
          </button>
        </div>

        <!-- Standard Quick Search Form -->
        <form action="Incoming.php" method="get">
          <div class="input-group mb-2">
            <input type="text" class="form-control custom-input-field" style="border-top-right-radius:0px !important; border-bottom-right-radius:0px !important;" name="filterSearch" placeholder="Search data permanently by subject context keyword..." value="<?php echo htmlspecialchars($_GET['filterSearch'] ?? ''); ?>">
            <div class="input-group-append">
              <button class="btn btn-indigo font-weight-bold px-4" style="border-top-left-radius:0px; border-bottom-left-radius:0px; height: calc(2.25rem + 2px);" type="submit" name="filter-search" value="1">Search Text</button>
            </div>
          </div>

          <!-- Collapsible Advanced Filters Panel -->
          <div class="collapse <?php echo (isset($_GET['advanced-filter'])) ? 'show' : ''; ?>" id="advancedFilterCollapse">
            <div class="pt-3 mt-3 border-top" style="border-color: #cbd5e1 !important;">
              <div class="form-row">
                <!-- Control Number Filter -->
                <div class="form-group col-md-3">
                  <label class="custom-label">Control Number</label>
                  <input type="text" class="form-control custom-input-field" name="adv_ctrlnum" placeholder="e.g. 24-0001" value="<?php echo htmlspecialchars($_GET['adv_ctrlnum'] ?? ''); ?>">
                </div>

                <!-- Document Type Filter -->
                <div class="form-group col-md-3">
                  <label class="custom-label">Document Type</label>
                  <select class="custom-select custom-input-field" name="adv_doctyp">
                    <option value="">-- All Types --</option>
                    <option value="Memorandum" <?php echo (($_GET['adv_doctyp'] ?? '') == 'Memorandum') ? 'selected' : ''; ?>>Memorandum</option>
                    <option value="Letter" <?php echo (($_GET['adv_doctyp'] ?? '') == 'Letter') ? 'selected' : ''; ?>>Letter</option>
                    <option value="Billing Statement" <?php echo (($_GET['adv_doctyp'] ?? '') == 'Billing Statement') ? 'selected' : ''; ?>>Billing Statement</option>
                    <option value="TESDA Order" <?php echo (($_GET['adv_doctyp'] ?? '') == 'TESDA Order') ? 'selected' : ''; ?>>TESDA Order</option>
                  </select>
                </div>

                <!-- Origin / Sender Filter -->
                <div class="form-group col-md-3">
                  <label class="custom-label">Origin (From)</label>
                  <input type="text" class="form-control custom-input-field" name="adv_docfrm" placeholder="e.g. PTC-Cagayan" value="<?php echo htmlspecialchars($_GET['adv_docfrm'] ?? ''); ?>">
                </div>

                <!-- Location Filter -->
                <div class="form-group col-md-3">
                  <label class="custom-label">Document Location</label>
                  <select class="custom-select custom-input-field" name="adv_docloc">
                    <option value="">-- All Locations --</option>
                    <option value="Incoming from Regional Office" <?php echo (($_GET['adv_docloc'] ?? '') == 'Incoming from Regional Office') ? 'selected' : ''; ?>>Regional Office</option>
                    <option value="Incoming from TESDA Training Institutions" <?php echo (($_GET['adv_docloc'] ?? '') == 'Incoming from TESDA Training Institutions') ? 'selected' : ''; ?>>TESDA Training Institutions</option>
                    <option value="Incoming from Technical-Vocational Institutions" <?php echo (($_GET['adv_docloc'] ?? '') == 'Incoming from Technical-Vocational Institutions') ? 'selected' : ''; ?>>Technical-Vocational Institutions</option>
                  </select>
                </div>
              </div>

              <div class="form-row">
                <!-- Target Recipient Filter -->
                <div class="form-group col-md-4">
                  <label class="custom-label">Target Recipient</label>
                  <select class="custom-select custom-input-field" name="searchname">
                    <option value="">Filter target recipient...</option>
                    <?php 
                    $selectedName = $_GET['searchname'] ?? '';
                    foreach ($users as $u): 
                    ?>
                      <option value="<?php echo htmlspecialchars($u); ?>" <?php echo ($selectedName == $u) ? 'selected' : ''; ?>><?php echo htmlspecialchars($u); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <!-- Date Range Filters -->
                <div class="form-group col-md-4">
                  <label class="custom-label">Date Received From</label>
                  <input type="date" class="form-control custom-input-field" name="adv_date_from" value="<?php echo htmlspecialchars($_GET['adv_date_from'] ?? ''); ?>">
                </div>
                <div class="form-group col-md-4">
                  <label class="custom-label">Date Received To</label>
                  <input type="date" class="form-control custom-input-field" name="adv_date_to" value="<?php echo htmlspecialchars($_GET['adv_date_to'] ?? ''); ?>">
                </div>
              </div>

              <div class="form-row">
                <!-- Action Buttons for Advanced Filter -->
                <div class="form-group col-md-12 text-right">
                  <button class="btn btn-success font-weight-bold btn-sm py-2 px-4 rounded-lg mr-2" type="submit" name="advanced-filter" value="1" style="height: calc(2.25rem + 2px);">Apply Advanced Filters</button>
                  <a href="Incoming.php" class="btn btn-light border font-weight-bold btn-sm py-2 px-3 rounded-lg" style="height: calc(2.25rem + 2px); color: #475569;">Reset All</a>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="table-responsive">
        <table class="table table-hover mb-2 text-left" style="min-width: 1300px;">
          <thead class="custom-table-head">
            <tr>  
              <th class="text-center" style="width: 50px;">#</th>
              <th>Control Number</th>
              <th>Type</th>
              <th style="width: 22%;">Subject</th>
              <th>Origin</th>
              <th>Source</th>
              <th>Receiver</th>
              <th>Date Rec.</th>
              <th>Target Recipient</th>
              <th>Date Routed</th>
              <th style="width: 12%;">Directives</th>
              <th class="text-center">Edit</th> <th class="text-center">Action</th>
              <th class="text-center">Insert</th>
              <th class="text-center">Storage File</th>
              <th class="text-center">Trailsheet</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Calculate Paginated Queries Safely Based on Filter States
            $conditions = [];
            $params = [];
            $types = "";

            if (isset($_GET['filter-search']) && !empty($_GET['filterSearch'])) {
                $filterSearch = $_GET['filterSearch'];
                $conditions[] = "ind_docsub LIKE ?";
                $params[] = '%' . $filterSearch . '%';
                $types .= "s";
                $searchQueryString = "&filterSearch=" . urlencode($filterSearch) . "&filter-search=1";

            } else if (isset($_GET['advanced-filter'])) {
                $searchQueryString = "&advanced-filter=1";

                if (!empty($_GET['adv_ctrlnum'])) {
                    $conditions[] = "ind_ctrlnum LIKE ?";
                    $params[] = '%' . trim($_GET['adv_ctrlnum']) . '%';
                    $types .= "s";
                    $searchQueryString .= "&adv_ctrlnum=" . urlencode($_GET['adv_ctrlnum']);
                }
                if (!empty($_GET['adv_doctyp'])) {
                    $conditions[] = "ind_doctyp = ?";
                    $params[] = $_GET['adv_doctyp'];
                    $types .= "s";
                    $searchQueryString .= "&adv_doctyp=" . urlencode($_GET['adv_doctyp']);
                }
                if (!empty($_GET['adv_docfrm'])) {
                    $conditions[] = "ind_docfrm LIKE ?";
                    $params[] = '%' . trim($_GET['adv_docfrm']) . '%';
                    $types .= "s";
                    $searchQueryString .= "&adv_docfrm=" . urlencode($_GET['adv_docfrm']);
                }
                if (!empty($_GET['adv_docloc'])) {
                    $conditions[] = "ind_docloc = ?";
                    $params[] = $_GET['adv_docloc'];
                    $types .= "s";
                    $searchQueryString .= "&adv_docloc=" . urlencode($_GET['adv_docloc']);
                }
                if (!empty($_GET['searchname'])) {
                    $conditions[] = "ind_docadr LIKE ?";
                    $params[] = '%' . trim($_GET['searchname']) . '%';
                    $types .= "s";
                    $searchQueryString .= "&searchname=" . urlencode($_GET['searchname']);
                }
                // Date Range Filters (assuming string format matching or standard conversion if dates are stored as standard strings/timestamps)
                if (!empty($_GET['adv_date_from'])) {
                    $conditions[] = "STR_TO_DATE(ind_docdte, '%m/%d/%y') >= STR_TO_DATE(?, '%Y-%m-%d')";
                    $params[] = $_GET['adv_date_from'];
                    $types .= "s";
                    $searchQueryString .= "&adv_date_from=" . urlencode($_GET['adv_date_from']);
                }
                if (!empty($_GET['adv_date_to'])) {
                    $conditions[] = "STR_TO_DATE(ind_docdte, '%m/%d/%y') <= STR_TO_DATE(?, '%Y-%m-%d')";
                    $params[] = $_GET['adv_date_to'];
                    $types .= "s";
                    $searchQueryString .= "&adv_date_to=" . urlencode($_GET['adv_date_to']);
                }

            } else if (isset($_GET['recipient-search'])) {
                $searchname = trim($_GET['searchname'] ?? '');
                $searchmon = trim($_GET['searchmon'] ?? '');
                $searchday = trim($_GET['searchday'] ?? '');
                $searchyear = trim($_GET['searchyear'] ?? date("Y"));
                
                $searchQueryString = "&searchname=" . urlencode($searchname) . 
                                     "&searchmon=" . urlencode($searchmon) . 
                                     "&searchday=" . urlencode($searchday) . 
                                     "&searchyear=" . urlencode($searchyear) . 
                                     "&recipient-search=1";

                if (!empty($searchname)) {
                    $conditions[] = "ind_docadr LIKE ?";
                    $params[] = '%' . $searchname . '%';
                    $types .= "s";
                }

                $datePatternParts = [];
                if (!empty($searchmon)) {
                    $datePatternParts[] = str_pad($searchmon, 2, '0', STR_PAD_LEFT);
                }
                if (!empty($searchday)) {
                    $datePatternParts[] = str_pad($searchday, 2, '0', STR_PAD_LEFT);
                }
                
                if (!empty($datePatternParts)) {
                    $dateStringMatch = implode('/', $datePatternParts) . '/';
                    if (!empty($searchyear)) {
                        $shortYear = substr($searchyear, -2);
                        $dateStringMatch .= $shortYear;
                    }
                    $conditions[] = "ind_docsig LIKE ?";
                    $params[] = $dateStringMatch . '%';
                    $types .= "s";
                }
            }

            // Construct Dynamic SQL Queries
            $sqlWhere = "";
            if (!empty($conditions)) {
                $sqlWhere = " WHERE " . implode(" AND ", $conditions);
            }

            // Execute Count Query
            $count_sql = "SELECT COUNT(*) as total FROM tbl_incoming" . $sqlWhere;
            if (!empty($params)) {
                $count_stmt = $conn->prepare($count_sql);
                $count_stmt->bind_param($types, ...$params);
                $count_stmt->execute();
                $total_rows = $count_stmt->get_result()->fetch_assoc()['total'];
            } else {
                $count_res = $conn->query("SELECT COUNT(*) as total FROM tbl_incoming");
                $total_rows = $count_res->fetch_assoc()['total'];
            }

            // Execute Data Query with Pagination Limits
            $data_sql = "SELECT * FROM tbl_incoming" . $sqlWhere . " ORDER BY ind_ctrlnum DESC LIMIT ? OFFSET ?";
            $stmt = $conn->prepare($data_sql);

            if (!empty($params)) {
                $types_with_limit = $types . "ii";
                $params_with_limit = array_merge($params, [$limit, $offset]);
                $stmt->bind_param($types_with_limit, ...$params_with_limit);
            } else {
                $stmt->bind_param('ii', $limit, $offset);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            $total_pages = ceil($total_rows / $limit);

            if ($result && $result->num_rows > 0) {
                $counter = $offset + 1; 
                while ($row = $result->fetch_assoc()) {
                    echo "<tr class='table-interactive-row'>";
                    echo "<td class='text-center text-muted small'>".$counter."</td>";
                    echo "<td class='font-weight-bold font-mono' style='color: #4f46e5;'>".$row['ind_ctrlnum']."</td>";
                    echo "<td class='font-weight-bold text-dark'>".$row['ind_doctyp']."</td>";
                    echo "<td style='min-width: 240px; word-break: break-word; white-space: normal !important;' class='text-muted'>" . htmlspecialchars($row['ind_docsub']) . "</td>";
                    echo "<td class='text-secondary'>".htmlspecialchars($row['ind_docfrm'])."</td>";
                    echo "<td><span class='badge badge-light border px-2 py-1 text-secondary'>".$row['ind_docsrc']."</span></td>";
                    echo "<td class='text-muted small'>".$row['ind_docrec']."</td>";
                    echo "<td class='font-mono text-muted small'>".$row['ind_docdte']."</td>";
                    echo "<td><span class='badge px-2 py-1.5 font-weight-bold' style='background-color: #e0e7ff; color: #4338ca;'>".$row['ind_docadr']."</span></td>";
                    echo "<td class='font-mono text-muted small'>".$row['ind_docsig']."</td>";
                    echo "<td><div class='small text-muted' style='max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;' title='".htmlspecialchars($row['ind_docrem'])."'>".htmlspecialchars($row['ind_docrem'])."</div></td>";
                    
                    echo "<td class='text-center'>";
                    echo "<a href='EditIncoming.php?Update=".$row['ind_id']."' class='btn btn-warning btn-sm px-2 font-weight-bold text-dark' style='border-radius:0.375rem; font-size:0.75rem; background-color: #eab308; border: none;'>Edit</a>";
                    echo "</td>";
                    
                    echo "<td class='text-center'>";
                    if (empty($row['ind_docdla'])) {
                        echo "<a href='Updateactiontaken.php?Update=".$row['ind_id']."' class='btn btn-outline-primary btn-sm px-2 font-weight-bold' style='border-radius:0.375rem; font-size:0.75rem;'>Add Action</a>";
                    } else {
                        echo "<span class='text-xs font-weight-bold text-success' style='font-size:0.75rem;'>✔ ".htmlspecialchars($row['ind_docdla'])."</span>";
                    }
                    echo "</td>";

                    echo "<td class='text-center'><a href='Insert.php?Insert=".$row['ind_id']."' class='btn btn-light border btn-sm text-dark font-weight-bold' style='border-radius:0.375rem; font-size:0.75rem;'>Insert</a></td>";
                    
                    echo "<td class='text-center'>";
                    if (empty($row['ind_upload'])) {
                        echo "<a href='Upload.php?UploadIncoming=".$row['ind_id']."' class='btn btn-sm text-white font-weight-bold' style='background-color:#4f46e5; border-radius:0.375rem; font-size:0.75rem;'>Upload</a>";
                    } else {
                        echo "<a href='View.php?viewid=".$row['ind_id']."' class='btn btn-info btn-sm px-2 font-weight-bold' style='border-radius:0.375rem; font-size:0.75rem;'>View</a>";
                    }
                    echo "</td>";
                    
                    echo "<td class='text-center'><a href='trailsheet.php?id=".$row['ind_id']."' class='btn btn-success btn-sm px-2 font-weight-bold' style='border-radius:0.375rem; font-size:0.75rem;' target='_blank'>Trail Sheet</a></td>";
                    echo "</tr>";
                    $counter++;
                }
            } else {
                echo "<tr><td colspan='16' class='text-center text-muted py-5 font-weight-medium bg-light'>No matching active incoming data data points discovered.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>

      <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
          <ul class="pagination justify-content-center m-0">
            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
              <a class="page-link font-weight-bold text-secondary px-3 py-2" href="Incoming.php?p=<?php echo ($page - 1) . $searchQueryString; ?>" aria-label="Previous">
                <span aria-hidden="true">&laquo; Prev</span>
              </a>
            </li>
            
            <?php
            $adjacents = 2; 
            if ($page > ($adjacents + 1)) {
                echo '<li class="page-item"><a class="page-link text-secondary px-3 py-2" href="Incoming.php?p=1' . $searchQueryString . '">1</a></li>';
                if ($page > ($adjacents + 2)) {
                    echo '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
                }
            }

            $start_loop = (($page - $adjacents) > 0) ? ($page - $adjacents) : 1;
            $end_loop   = (($page + $adjacents) < $total_pages) ? ($page + $adjacents) : $total_pages;

            for ($i = $start_loop; $i <= $end_loop; $i++): 
              $isActive = ($page == $i) ? 'background-color:#4f46e5; border-color:#4f46e5; color:#fff !important;' : 'color:#475569;';
            ?>
              <li class="page-item">
                <a class="page-link font-weight-bold px-3 py-2" style="<?php echo $isActive; ?>" href="Incoming.php?p=<?php echo $i . $searchQueryString; ?>"><?php echo $i; ?></a>
              </li>
            <?php 
            endfor; 

            if ($page < ($total_pages - $adjacents)) {
                if ($page < ($total_pages - $adjacents - 1)) {
                    echo '<li class="page-item disabled"><span class="page-link">&deg;&deg;&deg;</span></li>';
                }
                echo '<li class="page-item"><a class="page-link text-secondary px-3 py-2" href="Incoming.php?p=' . $total_pages . $searchQueryString . '">' . $total_pages . '</a></li>';
            }
            ?>

            <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
              <a class="page-link font-weight-bold text-secondary px-3 py-2" href="Incoming.php?p=<?php echo ($page + 1) . $searchQueryString; ?>" aria-label="Next">
                <span aria-hidden="true">Next &raquo;</span>
              </a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="modal fade" id="incomingRegistrationModal" tabindex="-1" role="dialog" aria-labelledby="incomingRegistrationTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
      <div class="modal-custom-header d-flex justify-content-between align-items-center">
        <h5 class="modal-title text-white font-weight-bold" id="incomingRegistrationTitle" style="font-size: 1.1rem; tracking-tight: -0.025em;">
          Register Incoming Document Entry
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="includes/dts_reg.inc.php" method="post">
        <div class="modal-body p-4 p-md-5 bg-white" style="max-height: calc(100vh - 200px); overflow-y: auto;">
          <input type="text" name="ctrlyear" value="<?php echo $ctrlyear;?>" hidden>
          <input type="text" name="ctrlseries" value="<?php echo $ctrlseries;?>" hidden>
          
          <div class="mb-4">
            <div class="form-section-title">Identity</div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="custom-label">Control Number</label>
                <input type="text" class="form-control custom-input-field font-weight-bold text-indigo" style="color: #4f46e5 !important; background-color: #f8fafc !important;" name="ctrlnum" value="<?php echo $ctrlyear."-".$ctrlseries;?>" readonly>
              </div>
              <div class="form-group col-md-6">
                <label class="custom-label">Document Type</label>
                <select class="custom-select custom-input-field" name="doctyp" required>
                  <option selected value="">Document Type</option>
                  <option value="Memorandum Circular">Memorandum Circular</option>
                  <option value="Memorandum">Memorandum</option>
                  <option value="Circular">Circular</option>
                  <option value="TESDA Order">TESDA Order</option>
                  <option value="Office Order">Office Order</option>
                  <option value="Bulletin">Bulletin</option>
                  <option value="Cluster Order">Cluster Order</option>
                  <option value="Advisory">Advisory</option>
                  <option value="Billing Statement">Billing Statement</option>
                  <option value="Letter">Letter</option>
                  <option value="Press Release">Press Release</option>
                  <option value="Application Documents">Application Documents</option>
                  <option value="After Activity Report">After Activity Report</option>
                  <option value="Others">Others</option>
                </select>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <div class="form-section-title">Subject</div>
            <div class="form-group">
              <textarea class="form-control custom-input-field" rows="3" style="resize: none;" name="docsub" placeholder="Provide description details..." required></textarea>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="custom-label">Originating Entity (From)</label>
                <input type="text" class="form-control custom-input-field" name="docfrm" required>
              </div>
              <div class="form-group col-md-6">
                <label class="custom-label">Source</label>
                <select class="custom-select custom-input-field" name="docsrc" required>
                  <option selected value="">Choose source...</option>
                  <option value="E-mail">E-mail</option>
                  <option value="Personal">Personal</option>
                </select>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <div class="form-section-title">Routing Workflow</div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="custom-label">Received By</label>
                <select class="custom-select custom-input-field" name="docrec" required>
                  <option selected value="">Choose officer...</option>
                  <?php foreach ($users as $user): ?>
                    <option value="<?php echo htmlspecialchars($user); ?>"><?php echo htmlspecialchars($user); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label class="custom-label">Date Received</label>
                <input type="text" class="form-control custom-input-field text-muted" style="background-color: #f8fafc !important;" name="docdte" value="<?php echo $getdate; ?>">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="custom-label">Recipient / Target Addressee</label>
                <select class="custom-select custom-input-field" name="docadr" required>
                  <option selected value="">Choose officer...</option>
                  <?php foreach ($users as $user): ?>
                    <option value="<?php echo htmlspecialchars($user); ?>"><?php echo htmlspecialchars($user); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label class="custom-label">Date Routed</label>
                <input type="text" class="form-control custom-input-field text-muted" style="background-color: #f8fafc !important;" name="docsig" value="<?php echo $getdate; ?>">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="custom-label">Action (Required)</label>
                <textarea class="form-control custom-input-field" rows="2" style="resize: none;" name="docrem" placeholder="Add directives..."></textarea>
              </div>
              <div class="form-group col-md-6">
                <label class="custom-label">Document Assignment Classification</label>
                <select class="custom-select custom-input-field" name="docact" required>
                  <option selected value="">Choose objective...</option>
                  <option value="For information/guidance">For information/guidance</option>
                  <option value="For CSW">For CSW</option>
                  <option value="For appropriate action">For appropriate action</option>
                </select>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <div class="form-section-title">Deadlines</div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="custom-label">Document Filed</label>
                <select class="custom-select custom-input-field" name="docfld" required>
                  <option selected value="">Choose state...</option>
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label class="custom-label">Location</label>
                <select class="custom-select custom-input-field" name="docloc" required>
                  <option selected value="">Choose storage slot...</option>
                  <option value="Incoming from Central Office">Incoming from Central Office</option>
                  <option value="Incoming from Regional Office">Incoming from Regional Office</option>
                  <option value="Incoming from TESDA Training Institutions">Incoming from TESDA Training Institutions</option>
                  <option value="Incoming from Technical-Vocational Institutions">Incoming from Technical-Vocational Institutions</option>
                  <option value="Incoming from Local Government Units">Incoming from Local Government Units</option>
                  <option value="Incoming from National Government Agencies">Incoming from National Government Agencies</option>
                  <option value="Incoming from Non Government Organizations">Incoming from Non Government Organizations</option>
                  <option value="Incoming TESDA Circulars">Incoming TESDA Circulars</option>
                  <option value="Incoming TESDA/Office Orders">Incoming TESDA/Office Orders</option>
                  <option value="Incoming Others">Incoming Others</option>
                </select>
              </div>
            </div>

            <div class="form-row align-items-end">
              <div class="form-group col-md-4">
                <label class="custom-label">Has Critical Processing Deadline?</label>
                <select class="custom-select custom-input-field" name="docded" required>
                  <option selected value="">Choose condition...</option>
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
                </select>
              </div>
              <div class="form-group col-md-3">
                <select class="custom-select custom-input-field" name="docmon">
                  <option selected value="">Month</option>
                  <option value="1">January</option><option value="2">February</option><option value="3">March</option>
                  <option value="4">April</option><option value="5">May</option><option value="6">June</option>
                  <option value="7">July</option><option value="8">August</option><option value="9">September</option>
                  <option value="10">October</option><option value="11">November</option><option value="12">December</option>
                </select>
              </div>
              <div class="form-group col-md-2">
                <select class="custom-select custom-input-field" name="docday">
                  <option selected value="">Day</option>
                  <?php for($x=1;$x<=31;$x++) { echo "<option>".$x."</option>"; } ?>
                </select>
              </div>
              <div class="form-group col-md-3">
                <input type="text" class="form-control custom-input-field text-muted" style="background-color: #f8fafc !important;" name="docyer" value="<?php echo date("Y");?>" readonly>
              </div>
            </div>
          </div>

          <div class="p-3 bg-light border rounded-lg mb-0" style="background-color: #fff1f2 !important; border-color: #ffe4e6 !important;">
            <div class="form-check d-flex align-items-center m-0">
              <input class="form-check-input style-checkbox" type="checkbox" id="invalidCheckModal" required style="margin-top: 2px;">
              <label class="form-check-label small font-weight-bold text-danger ml-2 mb-0" for="invalidCheckModal" style="color: #e11d48 !important;">
                Verify inputs assertion guardrail clause before structural system submission. If a deadline processing threshold exists, guarantee matching chronological values.
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light px-4 py-3 border-top d-flex justify-content-between">
          <button type="button" class="btn btn-light font-weight-bold border px-3" data-dismiss="modal" style="border-radius: 0.5rem; color: #475569;">Cancel</button>
          <button type="submit" class="btn btn-indigo px-4" name="incoming">Submit Form Entry</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>