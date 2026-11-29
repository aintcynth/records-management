<?php
$page_title = 'ROUTE INCOMING DOCUMENTS';
$active_page = 'incomingupdate';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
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
  .badge-pending {
    background-color: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
    font-weight: 600;
    padding: 0.25rem 0.75rem;
    border-radius: 0.375rem;
  }
</style>

<div class="container-fluid px-4 py-4">
  <div class="custom-dashboard-card mx-auto mt-2" style="max-width: 1400px;">
    
    <?php
      require 'includes/dts_conn.inc.php';
      $sql = "SELECT * FROM tbl_incoming WHERE ind_docres= 'No' OR ind_docrem = '' ORDER BY ind_ctrlnum DESC";
      $result = $conn->query($sql);
      $counter = ($result) ? $result->num_rows : 0;
    ?>

    <div class="p-4 bg-white d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-bottom: 1px solid #e2e8f0 !important;">
      <div>
        <h4 class="m-0 font-weight-bold text-dark uppercase tracking-wider" style="font-size: 0.95rem; text-transform: uppercase; color: #1e293b !important;">
          <span class="d-inline-block rounded-sm mr-2" style="width: 5px; height: 14px; background-color: #4f46e5; vertical-align: middle;"></span>
          Incoming Queue Router
        </h4>
        <p class="text-muted small m-0 mt-1">Review and process inbound items needing assignment definitions or dispatch execution paths.</p>
      </div>
      <div>
        <span class="badge-pending"><?php echo $counter; ?> Pending Actions</span>
      </div>
    </div>

    <div class="p-0 bg-white">
      <div class="table-responsive">
        <table class="table table-hover mb-0 text-left">
          <thead class="custom-table-head">
            <tr>
              <th style="width: 60px;">#</th>
              <th>Control Number</th>
              <th>Type of Document</th>
              <th>Subject / Title</th>
              <th>Recipient/Addressee</th>
              <th>Date Received</th>
              <th class="text-center" style="width: 120px;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($counter > 0) {
                $idx = 1;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr class='table-interactive-row'>";
                    echo "<td>" . $idx . "</td>";
                    echo "<td class='font-weight-bold text-dark'>" . htmlspecialchars($row['ind_ctrlnum']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['ind_doctyp']) . "</td>";
                    echo "<td style='max-width:300px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;'>" . htmlspecialchars($row['ind_docsub']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['ind_docadr']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['ind_docsig']) . "</td>";
                    echo "<td class='text-center'>";
                    echo "<a href='Update.php?Update=" . htmlspecialchars($row['ind_id']) . "' class='btn btn-primary btn-sm font-weight-bold shadow-sm' style='border-radius: 0.375rem; font-size: 0.75rem; padding: 0.4rem 0.8rem;'>Route Item</a>";
                    echo "</td>";
                    echo "</tr>";
                    $idx++;
                }
            } else {
                echo "<tr><td colspan='7' class='text-center text-muted py-5 bg-light'>All inbound data pipelines successfully settled. No actions pending.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>