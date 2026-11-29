<?php
$page_title = 'USERS';
$active_page = 'Users';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');

$geterror = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == "delete") {
        $geterror = "User account successfully purged from system storage index.";
    } elseif ($_GET['error'] == "success") {
        $geterror = "User profile configuration updated successfully.";
    } elseif ($_GET['error'] == "emptyfields") {
        $geterror = "Please fill out all required fields!";
    } elseif ($_GET['error'] == "usertaken") {
        $geterror = "The username you entered is already taken!";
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
  .user-avatar-circle {
    width: 32px;
    height: 32px;
    background-color: #e0e7ff;
    color: #4f46e5;
    font-weight: 700;
    font-size: 0.8rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-transform: uppercase;
  }
</style>

<div class="container-fluid px-4 py-4">

  <!-- Status Notification Alert Bar -->
  <?php if(!empty($geterror)): ?>
    <div class="alert alert-info alert-dismissible fade show rounded-lg shadow-sm border-0 font-weight-bold mb-4" role="alert" style="background-color: #f0fdf4; color: #166534; border-left: 4px solid #16a34a !important;">
      <i class="mr-2">ℹ</i> <?php echo htmlspecialchars($geterror); ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: #166534; opacity: 0.8;">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <!-- Identity Accounts Access Ledger Index Card -->
  <div class="custom-dashboard-card mx-auto mt-2" style="max-width: 1200px;">
    <div class="p-4 bg-white border-b d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-bottom: 1px solid #e2e8f0 !important;">
      <div>
        <h4 class="m-0 font-weight-bold text-dark uppercase tracking-wider" style="font-size: 0.95rem; text-transform: uppercase; color: #1e293b !important;">
          <span class="d-inline-block rounded-sm mr-2" style="width: 5px; height: 14px; background-color: #4f46e5; vertical-align: middle;"></span>
          Authorized Operations Personnel Roster
        </h4>
        <p class="text-muted small m-0 mt-1">Configure account matrix properties, manage functional designations, and assign clear access parameters.</p>
      </div>
      <div>
        <button type="button" class="btn btn-indigo font-weight-bold shadow-sm rounded-lg px-3 py-2" data-toggle="modal" data-target="#addUserModal">
          + Add New System Account
        </button>
      </div>
    </div>

    <!-- Data Presentation Ledger Table -->
    <div class="p-0 bg-white">
      <div class="table-responsive">
        <table class="table table-hover mb-0 text-left">
          <thead class="custom-table-head">
            <tr>
              <th class="text-center" style="width: 60px;">Profile</th>
              <th>Username</th>
              <th>Full Personnel Name</th>
              <th>Position</th>
              <th>Designation / Unit</th>
              <th class="text-right" style="width: 180px; padding-right: 1.5rem !important;">System Action Matrix</th>
            </tr>
          </thead>
          <tbody>
            <?php
            require '../includes/dts_conn.inc.php';
            if($conn->connect_error){
                die("Connection failed: " . $conn->connect_error);
            }
            
            $sql = "SELECT * from tbl_users";
            $result = $conn->query($sql);
            
            if($result->num_rows > 0){
                while ($row = $result->fetch_assoc()){
                    $fullName = trim($row["user_Fname"] . " " . $row["user_MInitial"] . " " . $row["user_Lname"]);
                    $initials = substr($row["user_Fname"], 0, 1) . substr($row["user_Lname"], 0, 1);
                    $desigUnit = trim($row["user_desig"] . (!empty($row["user_unit"]) ? " (" . $row["user_unit"] . ")" : ""));
                    
                    echo "<tr class='table-interactive-row'>";
                    echo "<td class='text-center'><div class='user-avatar-circle mx-auto'>".htmlspecialchars($initials)."</div></td>";
                    echo "<td class='font-weight-bold font-mono text-dark'>".htmlspecialchars($row["user_Uname"])."</td>";
                    echo "<td class='font-weight-medium text-secondary'>".htmlspecialchars($fullName)."</td>";
                    echo "<td><span class='text-dark small font-weight-medium'>".htmlspecialchars($row["user_position"])."</span></td>";
                    echo "<td><span class='badge badge-light border px-2 py-1 text-secondary' style='font-size:0.75rem;'>".htmlspecialchars($desigUnit)."</span></td>";
                    
                    echo "<td class='text-right' style='padding-right: 1.5rem !important;'>";
                    // Populating accurate matching DB row datasets into the JS handler
                    echo "<button type='button' class='btn btn-light border btn-sm font-weight-bold text-dark mr-2 edit-user-btn' style='border-radius:0.375rem; font-size:0.75rem;' 
                            data-id='".htmlspecialchars($row["user_ID"])."'
                            data-uname='".htmlspecialchars($row["user_Uname"])."'
                            data-fname='".htmlspecialchars($row["user_Fname"])."'
                            data-mname='".htmlspecialchars($row["user_Mname"])."'
                            data-minitial='".htmlspecialchars($row["user_MInitial"])."'
                            data-lname='".htmlspecialchars($row["user_Lname"])."'
                            data-position='".htmlspecialchars($row["user_position"])."'
                            data-desig='".htmlspecialchars($row["user_desig"])."'
                            data-unit='".htmlspecialchars($row["user_unit"])."'
                            data-level='".htmlspecialchars($row["user_Level"])."'>Edit</button>";
                    
                    echo "<a href='includes/dts_reg.inc.php?del=".htmlspecialchars($row["user_Uname"])."' class='btn btn-danger btn-sm font-weight-bold' style='border-radius:0.375rem; font-size:0.75rem;' onclick='return confirm(\"Confirm elimination processing of this account context?\");'>Delete</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center text-muted py-5 font-weight-medium bg-light'>No active operational system personnel records located in index.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- ==========================================
     MODAL 1: ADD USER REGISTRATION POPUP
     ========================================== -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
      <div class="modal-custom-header d-flex justify-content-between align-items-center">
        <h5 class="modal-title text-white font-weight-bold" id="addUserTitle" style="font-size: 1.1rem; letter-spacing: -0.025em;">
          Register Identity System Access Profile
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="includes/dts_reg.inc.php" method="post">
        <div class="modal-body p-4 bg-white">
          
          <div class="form-section-title">Security & Access Parameters</div>
          <div class="form-row">
            <div class="form-group col-md-3">
              <label class="custom-label">System Username</label>
              <input class="form-control custom-input-field" type="text" name="Uname" placeholder="Username" required>
            </div>
            <div class="form-group col-md-3">
              <label class="custom-label">Account Password</label>
              <input class="form-control custom-input-field" type="password" name="Pword" placeholder="Password" required>
            </div>
            <div class="form-group col-md-3">
              <label class="custom-label">Confirm Password</label>
              <input class="form-control custom-input-field" type="password" name="Pword2" placeholder="Confirm Password" required>
            </div>
            <div class="form-group col-md-3">
              <label class="custom-label">Clearance Level</label>
              <select class="custom-select custom-input-field" name="Ulevel" required>
                <option value="" selected disabled>Choose...</option>
                <option value="1">Super Administrator</option>
                <option value="2">Administrator</option>
                <option value="3">User</option>
              </select>
            </div>
          </div>

          <div class="form-section-title mt-2">Personal Identity Particulars</div>
          <div class="form-row">
            <div class="form-group col-md-5">
              <label class="custom-label">First Name</label>
              <input class="form-control custom-input-field" type="text" name="Fname" placeholder="First Name" required>
            </div>
            <div class="form-group col-md-5">
              <label class="custom-label">Middle Name</label>
              <input class="form-control custom-input-field" type="text" name="Mname" placeholder="Middle Name">
            </div>
            <div class="form-group col-md-2">
              <label class="custom-label">M.I.</label>
              <input class="form-control custom-input-field text-center" type="text" name="Minitial" placeholder="M.I." maxlength="2">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-12">
              <label class="custom-label">Last Name</label>
              <input class="form-control custom-input-field" type="text" name="Lname" placeholder="Last Name" required>
            </div>
          </div>

          <div class="form-section-title mt-2">Deployment & Structure assignment</div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label class="custom-label">Corporate Position / Rank</label>
              <input class="form-control custom-input-field" type="text" name="position" placeholder="e.g. TESD Specialist II" required>
            </div>
            <div class="form-group col-md-4">
              <label class="custom-label">Office Designation</label>
              <input class="form-control custom-input-field" type="text" name="desig" placeholder="e.g. Technical" required>
            </div>
            <div class="form-group col-md-4">
              <label class="custom-label">Assigned Unit</label>
              <input class="form-control custom-input-field" type="text" name="unit" placeholder="e.g. FASU / PMU">
            </div>
          </div>

        </div>
        <div class="modal-footer bg-light px-4 py-3 border-top d-flex justify-content-between">
          <button type="button" class="btn btn-light font-weight-bold border px-3" data-dismiss="modal" style="border-radius: 0.5rem; color: #475569;">Cancel</button>
          <button type="submit" class="btn btn-indigo px-4" name="reg-submit">Register User Account</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==========================================
     MODAL 2: EDIT USER RECORD CONFIGURATION POPUP
     ========================================== -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="editUserTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden;">
      <div class="modal-custom-header d-flex justify-content-between align-items-center" style="background-color: #4f46e5;">
        <h5 class="modal-title text-white font-weight-bold" id="editUserTitle" style="font-size: 1.1rem; letter-spacing: -0.025em;">
          Modify Identity Profile Parameters
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="includes/dts_reg.inc.php" method="post">
        <div class="modal-body p-4 bg-white">
          <!-- Unique Primary Auto-Increment Key Matrix Pointer -->
          <input type="hidden" name="user_ID" id="edit_user_ID">
          
          <div class="form-section-title">Security Settings</div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label class="custom-label">System Username Context</label>
              <input class="form-control custom-input-field font-weight-bold" style="background-color:#f8fafc !important;" type="text" name="user_Uname" id="edit_user_Uname" readonly>
            </div>
            <div class="form-group col-md-6">
              <label class="custom-label">System Clearance Level</label>
              <select class="custom-select custom-input-field" name="user_Level" id="edit_user_Level" required>
                <option value="1">Super Administrator</option>
                <option value="2">Administrator</option>
                <option value="3">User</option>
              </select>
            </div>
          </div>

          <div class="form-section-title mt-2">Identity Structural Identification</div>
          <div class="form-row">
            <div class="form-group col-md-5">
              <label class="custom-label">First Name</label>
              <input class="form-control custom-input-field" type="text" name="user_Fname" id="edit_user_Fname" required>
            </div>
            <div class="form-group col-md-5">
              <label class="custom-label">Middle Name</label>
              <input class="form-control custom-input-field" type="text" name="user_Mname" id="edit_user_Mname">
            </div>
            <div class="form-group col-md-2">
              <label class="custom-label">M.I.</label>
              <input class="form-control custom-input-field text-center" type="text" name="user_MInitial" id="edit_user_MInitial" maxlength="2">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-12">
              <label class="custom-label">Last Name</label>
              <input class="form-control custom-input-field" type="text" name="user_Lname" id="edit_user_Lname" required>
            </div>
          </div>

          <div class="form-section-title mt-2">Position Assignment Specs</div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label class="custom-label">Corporate Position / Rank</label>
              <input class="form-control custom-input-field" type="text" name="user_position" id="edit_user_position" required>
            </div>
            <div class="form-group col-md-4">
              <label class="custom-label">Office Designation</label>
              <input class="form-control custom-input-field" type="text" name="user_desig" id="edit_user_desig" required>
            </div>
            <div class="form-group col-md-4">
              <label class="custom-label">Assigned Unit</label>
              <input class="form-control custom-input-field" type="text" name="user_unit" id="edit_user_unit">
            </div>
          </div>

        </div>
        <div class="modal-footer bg-light px-4 py-3 border-top d-flex justify-content-between">
          <button type="button" class="btn btn-light font-weight-bold border px-3" data-dismiss="modal" style="border-radius: 0.5rem; color: #475569;">Cancel</button>
          <button type="submit" class="btn btn-success font-weight-bold px-4" name="edit-user-submit" style="background-color: #16a34a; border: none; border-radius: 0.5rem;">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==========================================
     DATA TRANSMISSION MODAL EVENT COUPLERS
     ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.edit-user-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Mapping exact matching attributes cleanly into the modal fields layout
            document.getElementById('edit_user_ID').value = this.getAttribute('data-id');
            document.getElementById('edit_user_Uname').value = this.getAttribute('data-uname');
            document.getElementById('edit_user_Fname').value = this.getAttribute('data-fname');
            document.getElementById('edit_user_Mname').value = this.getAttribute('data-mname');
            document.getElementById('edit_user_MInitial').value = this.getAttribute('data-minitial');
            document.getElementById('edit_user_Lname').value = this.getAttribute('data-lname');
            document.getElementById('edit_user_position').value = this.getAttribute('data-position');
            document.getElementById('edit_user_desig').value = this.getAttribute('data-desig');
            document.getElementById('edit_user_unit').value = this.getAttribute('data-unit');
            document.getElementById('edit_user_Level').value = this.getAttribute('data-level');
            
            // Pop out the configuration window overlay
            $('#editUserModal').modal('show');
        });
    });
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>