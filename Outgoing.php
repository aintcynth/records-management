<?php
$page_title = 'OUTGOING';
$active_page = 'Outgoing';
$hide_logout = false;
require_once __DIR__ . '/header.php';

// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');

$getdate = date("m/d/y");
$getyear = date("Y");
$getmon = date("m");
$getday = date("d");
$getdocsub = "";
$geterror = "";
$getseriesnum = 1;

require 'includes/dts_conn.inc.php';

// Optimization 1: Select only the necessary columns required to calculate the next sequence number (much faster than SELECT *)
$sql = "SELECT oud_ctrlseries, oud_ctrlyear FROM tbl_outgoing ORDER BY oud_ctrlnum DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $getdataseries = $row['oud_ctrlseries'];
        $getyear = $row['oud_ctrlyear'];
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

if (isset($_GET['error'])) {
    if ($_GET['error'] == "success") {
        $geterror = "Record Saved Successfully";
    } elseif ($_GET['error'] == "inserterror") {
        $geterror = "Something Went Wrong";
    }
}

// ==========================================
// OPTIMIZATION 2: LIGHTWEIGHT PAGINATION
// ==========================================
$limit = 25; // Displays 25 entries per page instead of loading thousands at once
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
    margin-top: 0.5rem;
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
  .subject-wrap-cell {
    min-width: 240px;
    word-break: break-word;
    white-space: normal !important;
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
    <div class="p-4 bg-white border-b d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-bottom: 1px solid #e2e8f0 !important;">
      <div>
        <h4 class="m-0 font-weight-bold text-dark uppercase tracking-wider" style="font-size: 0.95rem; text-transform: uppercase; color: #1e293b !important;">
          <span class="d-inline-block rounded-sm mr-2" style="width: 5px; height: 14px; background-color: #4f46e5; vertical-align: middle;"></span>
          Outgoing Master Ledger Storage Index
        </h4>
        <p class="text-muted small m-0 mt-1">Filter, examine records, and process outgoing document workflows.</p>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-indigo font-weight-bold shadow-sm rounded-lg px-3 py-2 mr-2" data-toggle="modal" data-target="#outgoingRegistrationModal">
          + Register Outgoing Document
        </button>
        <form action="includes/dts_reg.inc.php" method="post" class="m-0">
          <button class="btn btn-success font-weight-bold px-3 py-2 shadow-sm rounded-lg" type="submit" name="export-outgoingexcel">Export Excel Matrix</button>
        </form>
      </div>
    </div>

    <div class="p-4 bg-white">
      <form action="Outgoing.php" method="get" class="mb-4 p-3 rounded-lg border" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
        <div class="input-group mb-3">
          <input type="text" class="form-control custom-input-field" style="border-top-right-radius:0px !important; border-bottom-right-radius:0px !important;" name="filterSearch" placeholder="Search data by subject context keyword..." value="<?php echo htmlspecialchars($_GET['filterSearch'] ?? ''); ?>">
          <div class="input-group-append">
            <button class="btn btn-indigo font-weight-bold px-4" style="border-top-left-radius:0px; border-bottom-left-radius:0px; height: calc(2.25rem + 2px);" type="submit" name="filter-search" value="1">Search Text</button>
          </div>
        </div>
        
        <div class="form-row align-items-center">
          <div class="col-md-2 mb-2 mb-md-0">
            <span class="custom-label d-block mb-md-0">Filter by Date:</span>
          </div>
          <div class="col-md-4 mb-2 mb-md-0">
            <select class="custom-select custom-input-field" name="searchmon">
              <option selected value="">Month...</option>
              <?php
              $selectedMon = $_GET['searchmon'] ?? '';
              $months = [1=>"January", 2=>"February", 3=>"March", 4=>"April", 5=>"May", 6=>"June", 7=>"July", 8=>"August", 9=>"September", 10=>"October", 11=>"November", 12=>"December"];
              foreach($months as $num => $name) {
                  $sel = ($selectedMon == $num) ? 'selected' : '';
                  echo "<option value='$num' $sel>$name</option>";
              }
              ?>
            </select>
          </div>
          <div class="col-md-3 mb-2 mb-md-0">
            <select class="custom-select custom-input-field" name="searchday">
              <option selected value="">Day...</option>
              <?php 
              $selectedDay = $_GET['searchday'] ?? '';
              for($x=1;$x<=31;$x++) { 
                  $sel = ($selectedDay == $x) ? 'selected' : '';
                  echo "<option value='$x' $sel>".$x."</option>"; 
              } 
              ?>
            </select>
          </div>
          <div class="col-md-1 mb-2 mb-md-0">
            <input type="text" class="form-control custom-input-field text-center font-weight-bold text-muted" style="background-color: #e2e8f0 !important;" name="searchyear" value="<?php echo date("Y"); ?>" readonly>
          </div>
          <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-secondary font-weight-bold btn-sm py-2 px-3 rounded-lg mr-1 flex-grow-1" style="background-color: #64748b; border: none; height: calc(2.25rem + 2px);" type="submit" name="recipient-search" value="1">Apply</button>
            <a href="Outgoing.php" class="btn btn-light border font-weight-bold btn-sm py-2 px-2 rounded-lg d-flex align-items-center justify-content-center" style="height: calc(2.25rem + 2px); color: #475569;">Reset</a>
          </div>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover mb-2 text-left" style="min-width: 1300px;">
          <thead class="custom-table-head">
            <tr>  
              <th class="text-center" style="width: 50px;">#</th>
              <th>Control Number</th>
              <th>Type</th>
              <th>Doc Number</th>
              <th style="width: 25%;">Subject</th>
              <th>Doc Date</th>
              <th>Recipient</th>
              <th>Date Sent</th>
              <th>Action Taken</th>
              <th>Location</th>
              <th class="text-center">Insert</th>
              <th class="text-center">Storage File</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Optimization 3: Paginated SQL logic binds parameters cleanly and limits execution steps
            if (isset($_GET['filter-search']) && !empty($_GET['filterSearch'])) {
                $filterSearch = $_GET['filterSearch'];
                $like = $filterSearch . '%';
                $searchQueryString = "&filterSearch=" . urlencode($filterSearch) . "&filter-search=1";

                $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM tbl_outgoing WHERE oud_docsub LIKE ?");
                $count_stmt->bind_param('s', $like);
                $count_stmt->execute();
                $total_rows = $count_stmt->get_result()->fetch_assoc()['total'];

                $stmt = $conn->prepare("SELECT * FROM tbl_outgoing WHERE oud_docsub LIKE ? ORDER BY oud_ctrlnum DESC LIMIT ? OFFSET ?");
                $stmt->bind_param('sii', $like, $limit, $offset);
                $stmt->execute();
                $result = $stmt->get_result();
            } else if (isset($_GET['recipient-search'])) {
                $searchmon = $_GET['searchmon'] ?? '';
                $searchday = $_GET['searchday'] ?? '';
                $searchyear = date("y");
                $searchQueryString = "&searchmon=" . urlencode($searchmon) . "&searchday=" . urlencode($searchday) . "&recipient-search=1";

                $searchmon2 = ($searchmon < 10 && !empty($searchmon)) ? "0" . (int)$searchmon : $searchmon;
                $searchday2 = ($searchday < 10 && !empty($searchday)) ? "0" . (int)$searchday : $searchday;

                $searchdate = $searchmon . "/" . $searchday2 . "/" . $searchyear;
                $searchdate2 = $searchmon2 . "/" . $searchday2 . "/" . $searchyear;

                $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM tbl_outgoing WHERE oud_docdte LIKE ? OR oud_docdte LIKE ?");
                $count_stmt->bind_param('ss', $searchdate, $searchdate2);
                $count_stmt->execute();
                $total_rows = $count_stmt->get_result()->fetch_assoc()['total'];

                $stmt = $conn->prepare("SELECT * FROM tbl_outgoing WHERE oud_docdte LIKE ? OR oud_docdte LIKE ? ORDER BY oud_ctrlnum DESC LIMIT ? OFFSET ?");
                $stmt->bind_param('ssii', $searchdate, $searchdate2, $limit, $offset);
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $count_res = $conn->query("SELECT COUNT(*) as total FROM tbl_outgoing");
                $total_rows = $count_res->fetch_assoc()['total'];

                $stmt = $conn->prepare("SELECT * FROM tbl_outgoing ORDER BY oud_ctrlnum DESC LIMIT ? OFFSET ?");
                $stmt->bind_param('ii', $limit, $offset);
                $stmt->execute();
                $result = $stmt->get_result();
            }

            $total_pages = ceil($total_rows / $limit);

            if ($result && $result->num_rows > 0) {
                $counter = $offset + 1; // Preserves real structural increment across pages
                while ($row = $result->fetch_assoc()) {
                    $hidden = empty($row['oud_upload']) ? "" : "d-none";
                    $show = empty($row['oud_upload']) ? "d-none" : "";

                    echo "<tr class='table-interactive-row'>";
                    echo "<td class='text-center text-muted small'>".$counter."</td>";
                    echo "<td class='font-weight-bold font-mono' style='color: #4f46e5;'>".$row['oud_ctrlnum']."</td>";
                    echo "<td class='font-weight-bold text-dark'>".$row['oud_doctype']."</td>";
                    echo "<td class='font-mono text-muted small'>".$row['oud_docnum']."</td>";
                    echo "<td class='subject-wrap-cell text-muted'>".htmlspecialchars($row['oud_docsub'])."</td>";
                    echo "<td class='font-mono text-muted small'>".$row['oud_docdte']."</td>";
                    echo "<td class='text-secondary'>".htmlspecialchars($row['oud_docloc'])."</td>";
                    echo "<td class='font-mono text-muted small'>".$row['oud_docsnt']."</td>";
                    echo "<td><div class='small text-muted' style='max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;' title='".htmlspecialchars($row['oud_docacttkn'])."'>".htmlspecialchars($row['oud_docacttkn'])."</div></td>";
                    echo "<td><span class='badge badge-light border px-2 py-1 text-secondary'>".$row['oud_docfld']."</span></td>";
                    
                    echo "<td class='text-center'><a href='ODInsert.php?Insert=".$row['oud_id']."' class='btn btn-light border btn-sm text-dark font-weight-bold' style='border-radius:0.375rem; font-size:0.75rem;'>Insert</a></td>";
                    
                    echo "<td class='text-center'>";
                    echo "<a href='Upload.php?UploadOutgoing=".$row['oud_id']."' class='btn btn-sm text-white font-weight-bold $hidden' style='background-color:#4f46e5; border-radius:0.375rem; font-size:0.75rem;'>Upload</a>";
                    echo "<a href='View.php?viewidd=".$row['oud_id']."' class='btn btn-info btn-sm px-2 font-weight-bold $show' style='border-radius:0.375rem; font-size:0.75rem;'>View</a>";
                    echo "</td>";
                    echo "</tr>";
                    $counter++;
                }
            } else {
                echo "<tr><td colspan='12' class='text-center text-muted py-5 font-weight-medium bg-light'>No matching active outgoing records discovered.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>

      <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
          <ul class="pagination justify-content-center m-0">
            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
              <a class="page-link font-weight-bold text-secondary px-3 py-2" href="Outgoing.php?p=<?php echo ($page - 1) . $searchQueryString; ?>" aria-label="Previous">
                <span aria-hidden="true">&laquo; Prev</span>
              </a>
            </li>
            
            <?php
            $adjacents = 2; 
            if ($page > ($adjacents + 1)) {
                echo '<li class="page-item"><a class="page-link text-secondary px-3 py-2" href="Outgoing.php?p=1' . $searchQueryString . '">1</a></li>';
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
                <a class="page-link font-weight-bold px-3 py-2" style="<?php echo $isActive; ?>" href="Outgoing.php?p=<?php echo $i . $searchQueryString; ?>"><?php echo $i; ?></a>
              </li>
            <?php 
            endfor; 

            if ($page < ($total_pages - $adjacents)) {
                if ($page < ($total_pages - $adjacents - 1)) {
                    echo '<li class="page-item disabled"><span class="page-link">&deg;&deg;&deg;</span></li>';
                }
                echo '<li class="page-item"><a class="page-link text-secondary px-3 py-2" href="Outgoing.php?p=' . $total_pages . $searchQueryString . '">' . $total_pages . '</a></li>';
            }
            ?>

            <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
              <a class="page-link font-weight-bold text-secondary px-3 py-2" href="Outgoing.php?p=<?php echo ($page + 1) . $searchQueryString; ?>" aria-label="Next">
                <span aria-hidden="true">Next &raquo;</span>
              </a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>

    </div>
  </div>
</div>

<div class="modal fade" id="outgoingRegistrationModal" tabindex="-1" role="dialog" aria-labelledby="outgoingRegistrationTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
      <div class="modal-custom-header d-flex justify-content-between align-items-center">
        <h5 class="modal-title text-white font-weight-bold" id="outgoingRegistrationTitle" style="font-size: 1.1rem; tracking-tight: -0.025em;">
          Register Outgoing Document Entry
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="AddOutgoing.php" method="post">
        <div class="modal-body p-4 bg-white">
          <input type="text" name="ctrlyear" value="<?php echo $ctrlyear;?>" hidden>
          <input type="text" name="ctrlseries" value="<?php echo $ctrlseries;?>" hidden>
          
          <div class="form-section-title">Identity & Sequence Assignment</div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label class="custom-label">Control Number</label>
              <input type="text" class="form-control custom-input-field font-weight-bold" style="color: #4f46e5 !important; background-color: #f8fafc !important;" name="ctrlnum" value="<?php echo $ctrlyear."-".$ctrlseries;?>" readonly>
            </div>
            <div class="form-group col-md-6">
              <label class="custom-label">Document Type Classification</label>
              <select class="custom-select custom-input-field" name="doctyp" id="doctyp" required>
                <option selected value="">Choose type...</option>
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
                <option value="PMT Resolution">PMT Resolution</option>
                <option value="Application Documents">Application Documents</option>
                <option value="Others">Others</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light px-4 py-3 border-top d-flex justify-content-between">
          <button type="button" class="btn btn-light font-weight-bold border px-3" data-dismiss="modal" style="border-radius: 0.5rem; color: #475569;">Cancel</button>
          <button type="submit" class="btn btn-indigo px-4" name="outgoing">Submit Entry</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>