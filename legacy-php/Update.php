<?php
$page_title = 'Update';
$active_page = 'Incoming';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>



<main>

 <?php
if(isset($_GET['Update'])){
  $getID=$_GET['Update'];

   require 'includes/dts_conn.inc.php';
      $sql ="SELECT * FROM tbl_incoming WHERE ind_id = '$getID'";
      $result = $conn-> query($sql);
        if($result-> num_rows > 0){
           while ($row = $result-> fetch_assoc()){
                $getctrlNum=$row['ind_ctrlnum'];
                $getdoctyp=$row['ind_doctyp'];
                $getdocsub=$row['ind_docsub'];
                $getdocadr=$row['ind_docadr'];
                $getdocsig=$row['ind_docsig'];
                $getdocdod=$row['ind_docdod'];
              }
        }
}

$users = [];
$user_sql = "SELECT user_Fname, user_MInitial, user_Lname FROM tbl_users ORDER BY user_Lname ASC"; 
$user_result = $conn->query($user_sql);

if ($user_result && $user_result->num_rows > 0) {
    while ($user_row = $user_result->fetch_assoc()) {
        // Trim strings and cleanly combine First Name, Middle Initial, and Last Name
        $firstName = trim($user_row['user_Fname']);
        $middleInitial = trim($user_row['user_MInitial']);
        $lastName = trim($user_row['user_Lname']);
        
        // Formulate full name format: "First M. Last"
        $fullName = $firstName;
        if (!empty($middleInitial)) {
            $fullName .= ' ' . $middleInitial;
        }
        $fullName .= ' ' . $lastName;

        // Save the full string to the array
        $users[] = $fullName; 
    }
}
 ?>


<div style="width:50%;  margin:auto; margin-top: 100px;">
  <center><h3><strong>Update Document</strong></h3>
  </center><hr>

  <form  action="includes/dts_reg.inc.php" method="post">
    <input type="text" class="form-control " name="getid" value="<?php echo $getID;?>" hidden>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Control Number:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getctrlNum;?>" readonly>
    </div>
    
  </div>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Document Type:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getdoctyp;?>" readonly>
    </div>
    
  </div>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Subject:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getdocsub;?>" readonly>
    </div>
    
  </div>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Addressee:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getdocadr;?>" readonly>
    </div>
    
  </div>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Date Received:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getdocsig;?>" readonly>
    </div>
    
  </div>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Deadline:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getdocdod;?>" readonly>
    </div>
    
  </div>



  <hr>


<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Recipient/Addressee:</strong></label>
<div class="col-sm-4">
<select class="custom-select" name="updateadr" required>
    <option selected value="">Choose...</option>
    <?php
    foreach ($users as $user) {
        echo '<option value="' . htmlspecialchars($user) . '">' . htmlspecialchars($user) . '</option>';
    }
    ?>
</select>
    </div>

<?php $getdate = date("m/d/y"); ?>
    <label class="col-sm-2 col-form-label"><strong>Date Received:</strong></label>
     <div class="col-sm-4">
      <input type="text" class="form-control" name="updatesig" value="<?php echo $getdate; ?>" readonly>
    </div>
</div>



<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Action Required:</strong></label>
    <div class="col-sm-10">
      <textarea class="form-control" rows="3"  style="resize: none;" name="updaterem" required></textarea>
    </div>
</div><hr>




    <div class="form-group text-right">
              <button class="btn btn-primary btn-lg" type="submit" name="Update">Submit</button>
     </div>
</form>
<hr>

</div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
