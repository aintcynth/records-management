<?php
$page_title = 'OUTGOING';
$active_page = 'Outgoing';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>

<?php
if(isset($_POST['outgoing'])) {
  $ctrlyear = $_POST['ctrlyear'];
  $ctrlseries = $_POST['ctrlseries'];
  $ctrlnum = $_POST['ctrlnum'];
  $doctyp = $_POST['doctyp'];
  $getyearnow = date("y");

  require 'includes/dts_conn.inc.php';
  $sql = "SELECT * FROM tbl_outgoing WHERE oud_doctype='$doctyp' AND oud_ctrlyear='$getyearnow' ORDER BY oud_ctrlseries DESC LIMIT 1";
  $result = $conn->query($sql);
  $getyearnow = date("y");

  if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
      $docnum = $row['oud_docnum'];
      $docsub = $row['oud_docsub'];
      $docyear = $row['oud_ctrlyear'];
      $docdatee = $row['oud_docdte'];

      if($docyear < $getyearnow){
        $docnum = 1;
      } elseif($docyear == $getyearnow){
        $docnum = $docnum + 1;
      }
    }
  } else {
    // Retaining exact structural condition from original codebase
    if($docyear < $getyearnow){
      $docnum = 1;
    } else {
      $docnum = $docnum + 1;
    }
  }
}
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
  .card-gradient-header {
    background-color: #0f172a;
    border-bottom: 1px solid #1e293b;
    padding: 1.5rem;
    text-align: center;
  }
  .form-section-title {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #4f46e5;
    margin-top: 1.5rem;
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
  .style-checkbox {
    width: 1rem;
    height: 1rem;
    accent-color: #4f46e5;
  }
</style>

<div class="container-fluid px-4 py-4">
  <div class="custom-dashboard-card mx-auto" style="max-width: 1100px; margin-top: 50px;">
    
    <div class="card-gradient-header">
      <h3 class="m-0 text-white font-weight-bold" style="font-size: 1.25rem; letter-spacing: -0.025em;">Add Outgoing Documents</h3>
    </div>

    <div class="p-4 p-md-5 bg-white">
      <form action="includes/dts_reg.inc.php" method="post">
        <input type="text" name="ctrlyear" value="<?php echo $ctrlyear;?>" hidden>
        <input type="text" name="ctrlseries" value="<?php echo $ctrlseries;?>" hidden>

        <div class="mb-4">
          <div class="form-section-title">Identity & Metadata</div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label class="custom-label">Control Number</label>
              <input type="text" class="form-control custom-input-field font-weight-bold" style="color: #4f46e5 !important; background-color: #f8fafc !important;" name="ctrlnum" value="<?php echo $ctrlnum;?>" readonly>
            </div>
            <div class="form-group col-md-4">
              <label class="custom-label">Document Type</label>
              <input type="text" class="form-control custom-input-field text-muted" style="background-color: #f8fafc !important;" name="doctyp" value="<?php echo $doctyp;?>" readonly>
            </div>
            <div class="form-group col-md-4">
              <label class="custom-label">Document Number</label>
              <input type="text" class="form-control custom-input-field font-weight-bold text-dark" style="background-color: #f8fafc !important;" name="docnum" value="<?php echo $docnum;?>" readonly>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <div class="form-section-title">Subject & Content Specification</div>
          <div class="form-group">
            <label class="custom-label">Document Subject / Description</label>
            <textarea class="form-control custom-input-field" rows="3" style="resize: none;" name="docsub" placeholder="Provide detailed subject overview here..." required></textarea>
          </div>
        </div>

        <div class="mb-4">
          <div class="form-section-title">Timeline & Dispatch Destination</div>
          <div class="form-row align-items-end">
            
            <div class="form-group col-md-3">
              <label class="custom-label">Date of Document</label>
              <select class="custom-select custom-input-field" name="docmon">
                <option selected value="">Month</option>
                <option value="01">January</option><option value="02">February</option><option value="03">March</option>
                <option value="04">April</option><option value="05">May</option><option value="06">June</option>
                <option value="07">July</option><option value="08">August</option><option value="09">September</option>
                <option value="10">October</option><option value="11">November</option><option value="12">December</option>
              </select>
              <input type="text" name="docmonth" value="<?php echo date("m");?>" hidden>
            </div>

            <div class="form-group col-md-2">
              <select class="custom-select custom-input-field" name="docday" required>
                <option selected value="">Day</option>
                <?php
                $y = date("d");
                for($x = 1; $x <= 31; $x++){
                  echo "<option>".$x."</option>";
                }
                ?>
              </select>
            </div>

            <div class="form-group col-md-2">
              <input type="text" class="form-control custom-input-field text-muted text-center" style="background-color: #f8fafc !important;" name="docyear" value="<?php echo date("Y");?>" readonly>
            </div>

            <div class="form-group col-md-5">
              <label class="custom-label">Recipient / Delivery Location</label>
              <input type="text" class="form-control custom-input-field" name="docloc" placeholder="Enter full recipient entity details..." required>
            </div>

          </div>
        </div>

        <div class="p-3 bg-light border rounded-lg mb-4" style="background-color: #fff1f2 !important; border-color: #ffe4e6 !important;">
          <div class="form-check d-flex align-items-center m-0">
            <input class="form-check-input style-checkbox" type="checkbox" id="invalidCheck2" required style="margin-top: 2px;">
            <label class="form-check-label small font-weight-bold text-danger ml-2 mb-0" for="invalidCheck2" style="color: #e11d48 !important; cursor: pointer;">
              Verify inputs assertion guardrail clause before structural system submission. Ensure all timeline data matches chronological requirements.
            </label>
          </div>
        </div>

        <div class="text-right">
          <button class="btn btn-indigo px-5 py-2.5 shadow-sm" type="submit" name="outgoing">Submit Outgoing Record</button>
        </div>

      </form>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>