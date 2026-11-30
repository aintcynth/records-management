<?php
require 'includes/dts_conn.inc.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');

// =======================================================
// BACKEND PROCESSING: Runs only when the form is submitted
// =======================================================
if (isset($_POST['Edit'])) {
    // Capture variables sent from the form
    $id_to_update = isset($_POST['getid']) ? trim($_POST['getid']) : '';
    $updated_subject = isset($_POST['docsub']) ? trim($_POST['docsub']) : '';

    // Guardrail: Validate against empty values
    if (!empty($id_to_update) && !empty($updated_subject)) {
        // Secure Prepared Statement structure updating only the subject field
        $update_sql = "UPDATE tbl_incoming SET ind_docsub = ? WHERE ind_id = ?";
        $stmt_update = mysqli_stmt_init($conn);

        if (mysqli_stmt_prepare($stmt_update, $update_sql)) {
            // Bind parameters securely to eliminate SQL injection vulnerabilities
            mysqli_stmt_bind_param($stmt_update, "ss", $updated_subject, $id_to_update);
            
            if (mysqli_stmt_execute($stmt_update)) {
                mysqli_stmt_close($stmt_update);
                mysqli_close($conn);
                
                // Success redirect triggers Incoming.php's green confirmation banner
                header("Location: Incoming.php?error=success");
                exit();
            }
        }
    }
    // Fallback if update execution or validation checks fail
    header("Location: Incoming.php?error=inserterror");
    exit();
}

// =======================================================
// FRONTEND LOADER: Runs when viewing the page
// =======================================================
$page_title = 'Edit';
$active_page = 'Incoming';
$hide_logout = false;
require_once __DIR__ . '/header.php';

// Initialize variables to prevent "Undefined variable" warnings
$getID = '';
$getctrlNum = '';
$getdoctyp = '';
$getdocsub = '';
$getdocadr = '';
$getdocsig = '';
$getdocdod = '';

// MATCHED: Now looks for 'Update' to match your table link parameter
if (isset($_GET['Update'])) {
    $getID = $_GET['Update'];

    // Using a prepared statement to prevent SQL injection vulnerabilities
    $stmt = $conn->prepare("SELECT * FROM tbl_incoming WHERE ind_id = ?");
    $stmt->bind_param("s", $getID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $getctrlNum = $row['ind_ctrlnum'];
            $getdoctyp  = $row['ind_doctyp'];
            $getdocsub  = $row['ind_docsub'];
            $getdocadr  = $row['ind_docadr'];
            $getdocsig  = $row['ind_docsig'];
            $getdocdod  = $row['ind_docdod'];
        }
    }
    $stmt->close();
}

// Fetch Users List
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
            $fullName .= ' ' . $middleInitial . '.';
        }
        $fullName .= ' ' . $lastName;

        $users[] = $fullName; 
    }
}
?>

<main>
<div style="width:50%;  margin:auto; margin-top: 100px;">
  <center><h3><strong>Edit Document Subject</strong></h3></center>
  <hr>

  <form action="EditIncoming.php" method="post">
    <input type="text" class="form-control" name="getid" value="<?php echo htmlspecialchars($getID); ?>" hidden>
  
    <div class="form-group row">
      <label class="col-sm-2 col-form-label"><strong>Control Number:</strong></label>
      <div class="col-sm-10">
        <input type="text" class="form-control" value="<?php echo htmlspecialchars($getctrlNum); ?>" readonly>
      </div>
    </div>
    
    <div class="form-group row">
      <label class="col-sm-2 col-form-label"><strong>Document Type:</strong></label>
      <div class="col-sm-10">
        <input type="text" class="form-control" value="<?php echo htmlspecialchars($getdoctyp); ?>" readonly>
      </div>
    </div>
    
    <div class="form-group row">
      <label class="col-sm-2 col-form-label"><strong>Subject:</strong></label>
      <div class="col-sm-10">
        <textarea class="form-control" rows="3" style="resize: none;" name="docsub" required><?php echo htmlspecialchars($getdocsub); ?></textarea>
      </div>
    </div>
  
    <hr>

    <div class="form-group text-right">
        <button class="btn btn-primary btn-lg" type="submit" name="Edit">Save Subject Change</button>
    </div>
  </form>
  <hr>
</div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>