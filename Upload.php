<?php
$page_title = 'UPLOAD DOCUMENT';
$active_page = 'Upload';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>

<?php
$getID = "";
$gettitle = "";
$displayCtrlNum = "N/A"; // Variable to hold the fetched control number

require 'includes/dts_conn.inc.php';

if(isset($_GET['UploadIncoming'])){
  $gettitle="Upload Incoming";
  $getID=$_GET['UploadIncoming'];
  
  // Fetch control number from incoming table
  $stmt = $conn->prepare("SELECT ind_ctrlnum FROM tbl_incoming WHERE ind_id = ?");
  $stmt->bind_param("i", $getID);
  $stmt->execute();
  $res = $stmt->get_result();
  if($row = $res->fetch_assoc()){
     $displayCtrlNum = $row['ind_ctrlnum'];
  }
}
elseif(isset($_GET['UploadOutgoing'])){
  $gettitle="Upload Outgoing";
  $getID=$_GET['UploadOutgoing'];
  
  // Fetch control number from outgoing table
  $stmt = $conn->prepare("SELECT oud_ctrlnum FROM tbl_outgoing WHERE oud_id = ?");
  $stmt->bind_param("i", $getID);
  $stmt->execute();
  $res = $stmt->get_result();
  if($row = $res->fetch_assoc()){
     $displayCtrlNum = $row['text_ctrlnum'] ?? $row['oud_ctrlnum']; // adjusted to match your schema column naming standard
  }
}elseif (isset($_GET['error'])) {
  $gettitle=$_GET['title'] ?? '';
  $getID=$_GET['ID'] ?? '';
  $displayCtrlNum = $_GET['ctrlnum'] ?? 'N/A';
}
?>

<style>
  body {
    background-color: #f8f9fa;
  }
  .upload-card {
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    padding: 40px;
    margin-top: 60px;
    margin-bottom: 60px;
  }
.file-drop-zone {
  position: relative;
  border: 2px dashed #dee2e6;
  border-radius: 8px;
  background-color: #fdfdfd;
  transition: all 0.2s ease-in-out;
}
.file-drop-zone:hover {
  border-color: #007bff;
  background-color: #f7faff;
  }
  .ctrl-badge {
    font-size: 1.1rem;
    letter-spacing: 1px;
    font-family: monospace;
  }
  .opacity-0 {
  opacity: 0;
  z-index: 2;
}
</style>

<main class="container">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      
      <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <div class="d-flex align-items-center">
            <strong class="mr-2">Upload Failed:</strong>
            <?php
              if($_GET['error'] == "SQL ERROR"){
                echo "An internal database connection error occurred.";
              } elseif ($_GET['error'] == "notpdf") {
                echo "The selected document must be in PDF format.";
              } elseif ($_GET['error'] == "duplicate") {
                echo "This specific file has already been uploaded.";
              } else {
                echo htmlspecialchars($_GET['error']);
              }
            ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="upload-card">
        <div class="text-center mb-4">
          <h3 class="font-weight-bold text-primary mb-1">Upload Document</h3>
          
          <div class="my-2">
            <span class="text-muted small d-block text-uppercase font-weight-bold">Control Number</span>
            <span class="badge badge-primary px-3 py-2 ctrl-badge shadow-sm"><?php echo htmlspecialchars($displayCtrlNum); ?></span>
          </div>
        </div>
        <hr class="mb-4">

        <form action="Uploadconfirm.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="getID" value="<?php echo htmlspecialchars($getID); ?>">
          <input type="hidden" name="gettitle" value="<?php echo htmlspecialchars($gettitle); ?>">
          <input type="hidden" name="getctrlnum" value="<?php echo htmlspecialchars($displayCtrlNum); ?>">

          <div class="form-group mb-4">
            <label class="font-weight-bold text-secondary mb-2">Select File to Attach</label>
            
            <div class="file-drop-zone text-center position-relative py-4">
              <div class="mb-3 text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-cloud-arrow-up" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708z"/>
                  <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383m.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z"/>
                </svg>
              </div>

              <input type="file" name="myfile" id="fileInput" class="position-absolute w-100 h-100 opacity-0" style="top:0; left:0; cursor:pointer;" accept="application/pdf" required>
              
              <span id="fileInputLabel" class="d-block font-weight-bold text-dark mb-1">Click or drag your PDF here</span>
              <small class="form-text text-muted">Only PDF formats are supported.</small>
            </div>
          </div>

          <div class="form-group mb-0">
            <button type="submit" name="save" class="btn btn-primary btn-block btn-lg font-weight-bold shadow-sm">
              Proceed to Upload
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</main>
<script>
  document.getElementById('fileInput').addEventListener('change', function(e) {
    var fileName = e.target.files[0] ? e.target.files[0].name : "Click or drag your PDF here";
    var label = document.getElementById('fileInputLabel');
    
    label.innerText = fileName;
    if(e.target.files[0]) {
      label.classList.remove('text-dark');
      label.classList.add('text-success'); // turns green when a valid file is loaded
    }
  });
</script>

<?php require_once __DIR__ . '/footer.php'; ?>