<?php
// Enforce user authentication first
require_once __DIR__ . '/../includes/session.inc.php';
require_login();

$page_title = 'HOME';
$active_page = 'Home';
$hide_logout = false;

require_once __DIR__ . '/includes/dts_conn.inc.php';

// Calculate Outgoing Pending Count
$counter_out = 0;
$sql = "SELECT COUNT(*) as total FROM tbl_outgoing WHERE oud_docsnt = ''";
$result = $conn->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $counter_out = (int)($row['total'] ?? 0);
}

// Calculate Incoming Pending Count
$counter_in = 0;
$sql = "SELECT COUNT(*) as total FROM tbl_incoming WHERE ind_docres = 'No' OR ind_docrem = ''";
$result = $conn->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $counter_in = (int)($row['total'] ?? 0);
}

require_once __DIR__ . '/header.php';
?>

<style>
  .dashboard-wrapper {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
  }
  .stat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    display: flex;
    align-items: center;
    text-decoration: none !important;
  }
  .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
  }
  .stat-icon-wrapper {
    width: 3.5rem;
    height: 3.5rem;
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1.25rem;
    flex-shrink: 0;
  }
  .stat-icon-wrapper img {
    width: 2rem;
    height: 2rem;
    object-fit: contain;
  }
  .bg-indigo-light {
    background-color: #2f5ae9;
  }
  .bg-amber-light {
    background-color: #f8704d;
  }
  .stat-number {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1;
    color: #0f172a;
  }
  .stat-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #64748b;
    margin-top: 0.25rem;
  }
  .modern-section-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 0.75rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
    overflow: hidden;
    margin-top: 2.5rem;
  }
  .modern-section-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
  }
  .modern-section-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.01em;
    margin: 0;
  }
  .modern-table th {
    background-color: #f8fafc !important;
    color: #475569 !important;
    font-weight: 700;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    border-bottom: 2px solid #e2e8f0 !important;
    padding: 1rem 0.75rem !important;
  }
  .modern-table td {
    padding: 0.875rem 0.75rem !important;
    font-size: 0.875rem;
    color: #334155;
    vertical-align: middle !important;
    border-bottom: 1px solid #f1f5f9 !important;
  }
  .font-mono-custom {
    font-family: monospace, ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas;
    font-size: 0.8rem !important;
  }
</style>

<div class="dashboard-wrapper py-4 px-3">
  
  <div class="mb-4 mt-2">
    <h2 class="font-weight-bold" style="color: #0f172a; letter-spacing: -0.025em; font-size: 1.75rem;">Document Management Overview</h2>
    <p class="text-muted m-0 small" style="font-size: 0.9rem;">Track administrative flow indices, manage communication queues, and view active files.</p>
  </div>

  <div class="form-row">
    <div class="col-md-6 mb-3 mb-md-0">
      <a href="incomingupdate.php" class="stat-card">
        <div class="stat-icon-wrapper bg-indigo-light">
          <img src="../IMG/PNG/incoming.png" alt="Incoming icon">
        </div>
        <div>
          <div class="stat-number"><?php echo $counter_in; ?></div>
          <div class="stat-label">Incoming Pending Actions</div>
        </div>
      </a>
    </div>
    
    <div class="col-md-6">
      <a href="outgoingupdate.php" class="stat-card">
        <div class="stat-icon-wrapper bg-amber-light">
          <img src="../IMG/PNG/outgoing.png" alt="Outgoing icon">
        </div>
        <div>
          <div class="stat-number"><?php echo $counter_out; ?></div>
          <div class="stat-label">Outgoing Pending Actions</div>
        </div>
      </a>
    </div>
  </div>

  <!-- Section Table: Recently Recorded Incoming Documents Ledger -->
  <div class="modern-section-card">
    <div class="modern-section-header">
      <span class="d-inline-block rounded mr-2" style="width: 4px; height: 16px; background-color: #4f46e5;"></span>
      <h4 class="modern-section-title">Recently Recorded Incoming Documents</h4>
    </div>
    <div class="p-0">
      <div class="table-responsive">
        <table class="table table-hover modern-table m-0" style="min-width: 1000px;">
          <thead>
            <tr>
              <th class="text-center" style="width: 60px;">#</th>
              <th>Control Number</th>
              <th>Type of Document</th>
              <th style="width: 40%;">Subject</th>
              <th>Recipient/Addressee</th>
              <th class="text-center">Date Received</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM tbl_incoming ORDER BY ind_ctrlnum DESC LIMIT 10";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0) {
                $counter_inc = 1;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td class='text-center text-muted small'>".$counter_inc."</td>";
                    echo "<td class='font-weight-bold font-mono-custom' style='color: #4f46e5;'>".htmlspecialchars($row['ind_ctrlnum'])."</td>";
                    echo "<td class='font-weight-bold text-dark'>".htmlspecialchars($row['ind_doctyp'])."</td>";
                    echo "<td><div style='max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;' title='".htmlspecialchars($row['ind_docsub'])."'>".htmlspecialchars($row['ind_docsub'])."</div></td>";
                    echo "<td><span class='badge badge-light border text-secondary px-2 py-1.5 font-weight-medium'>".htmlspecialchars($row['ind_docadr'])."</span></td>";
                    echo "<td class='text-center font-mono-custom text-muted small'>".htmlspecialchars($row['ind_docsig'])."</td>";
                    echo "</tr>";
                    $counter_inc++;
                }
            } else {
                echo "<tr><td colspan='6' class='text-center text-muted py-4 bg-light'>No incoming document histories available in register index logs.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="modern-section-card">
    <div class="modern-section-header">
      <span class="d-inline-block rounded mr-2" style="width: 4px; height: 16px; background-color: #4f46e5;"></span>
      <h3 class="modern-section-title">Recently Recorded Outgoing Documents</h3>
    </div>
    <div class="p-0">
      <div class="table-responsive">
        <table class="table table-hover modern-table m-0" style="min-width: 1000px;">
          <thead>
            <tr>
              <th class="text-center" style="width: 60px;">#</th>
              <th>Control Number</th>
              <th>Type of Document</th>
              <th>Document Number</th>
              <th style="width: 35%;">Subject / Context Details</th>
              <th class="text-center">Date of Document</th>
              <th>Recipient Storage</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM tbl_outgoing ORDER BY oud_ctrlnum DESC LIMIT 10";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $counter = 1;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td class='text-center text-muted font-weight-medium small'>".$counter."</td>";
                    echo "<td class='font-weight-bold font-mono-custom text-indigo' style='color: #4f46e5;'>".htmlspecialchars($row['oud_ctrlnum'])."</td>";
                    echo "<td class='font-weight-bold text-dark'>".htmlspecialchars($row['oud_doctype'])."</td>";
                    echo "<td class='font-mono-custom text-secondary'>".htmlspecialchars($row['oud_docnum'])."</td>";
                    echo "<td><div style='max-width: 350px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;' title='".htmlspecialchars($row['oud_docsub'])."'>".htmlspecialchars($row['oud_docsub'])."</div></td>";
                    echo "<td class='text-center font-mono-custom text-muted small'>".htmlspecialchars($row['oud_docdte'])."</td>";
                    echo "<td><span class='badge badge-light border text-secondary px-2 py-1.5 font-weight-medium'>".htmlspecialchars($row['oud_docloc'])."</span></td>";
                    echo "</tr>";
                    $counter++;
                }
            } else {
                echo "<tr><td colspan='7' class='text-center text-muted py-5 font-weight-medium bg-light'>No recent outgoing communications discovered inside indexing registers.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>