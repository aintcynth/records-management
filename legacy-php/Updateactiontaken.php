<?php
$page_title = 'INSERT OUTGOING';
$active_page = 'ODInsert';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>
  

<main>

 

<div style="width:50%;  margin:auto; margin-top: 100px;">
  <center><h3><strong>Action Taken</strong></h3>
  </center><hr>

  <form  action="includes/dts_reg.inc.php" method="post">
    
<div class="form-group row">
   
<?php
if(isset($_GET['Update'])){
$getID=$_GET['Update'];
}



?>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ID" value="<?php echo $getID;?>" readonly>
    </div>
    
  </div>

<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Action Taken:</strong></label>
    <div class="col-sm-10">
      <textarea class="form-control" rows="3"  style="resize: none;" name="TEXT" required></textarea>
    </div>
</div><hr>




    <div class="form-group text-right">
              <button class="btn btn-primary btn-lg" type="submit" name="updateactiontaken">Submit</button>
     </div>
</form>
<hr>

</div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>