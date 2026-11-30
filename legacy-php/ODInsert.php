<?php
$page_title = 'INSERT OUTGOING';
$active_page = 'ODInsert';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>
  <?php
if(isset($_GET['Insert'])){
$getid=$_GET['Insert'];
$docnumseries='';
$docctrlseries='';


  



require 'includes/dts_conn.inc.php';
        $sql ="SELECT * FROM tbl_outgoing WHERE oud_id = '$getid'";
        $result = $conn-> query($sql);

        if($result-> num_rows > 0){
          while ($row = $result-> fetch_assoc()){
            $ctrlid=$row['oud_id'];
            $ctrlyear=$row['oud_ctrlyear'];
            $ctrlseries=$row['oud_ctrlseries'];
            $ctrldocnum=$row['oud_doccnt'];
            $ctrlalp=$row['oud_alphaseries'];
            $getdate=$row['oud_docdte'];
            $ctrldoctyp=$row['oud_doctype'];
            $ctrlalpnum=$row['oud_alphanum'];
          }
        }
       


       

        if($ctrlalp=='A'){
        	
        	$ctrlalp='B';
        }
        elseif ($ctrlalp=='B') {
        	$ctrlalp='C';
        }
        elseif ($ctrlalp=='C') {
        	$ctrlalp='D';
        }
        elseif ($ctrlalp=='D') {
        	$ctrlalp='E';
        }
        elseif ($ctrlalp=='E') {
        	$ctrlalp='F';
        }
        elseif ($ctrlalp=='F') {
        	$ctrlalp='G';
        }
        elseif ($ctrlalp=='G') {
        	$ctrlalp='H';
        }
        elseif ($ctrlalp=='H') {
        	$ctrlalp='I';
        }
        elseif ($ctrlalp=='I') {
        	$ctrlalp='J';
        }
        elseif ($ctrlalp=='J') {
        	$ctrlalp='K';
        }
        elseif ($ctrlalp=='K') {
        	$ctrlalp='L';
        }
        elseif ($ctrlalp=='L') {
        	$ctrlalp='M';
        }
        elseif ($ctrlalp=='M') {
        	$ctrlalp='N';
        }
        elseif ($ctrlalp=='N') {
        	$ctrlalp='O';
        }
        elseif ($ctrlalp=='O') {
        	$ctrlalp='P';
        }
        elseif ($ctrlalp=='P') {
        	$ctrlalp='Q';
        }
        elseif ($ctrlalp=='Q') {
        	$ctrlalp='R';
        }
        elseif ($ctrlalp=='R') {
        	$ctrlalp='S';
        }
        elseif ($ctrlalp=='S') {
        	$ctrlalp='T';
        }
        elseif ($ctrlalp=='T') {
        	$ctrlalp='U';
        }
        elseif ($ctrlalp=='U') {
        	$ctrlalp='V';
        }
        elseif ($ctrlalp=='V') {
        	$ctrlalp='W';
        }
        elseif ($ctrlalp=='W') {
        	$ctrlalp='X';
        }
        elseif ($ctrlalp=='X') {
        	$ctrlalp='Y';
        }
        elseif ($ctrlalp=='Y') {
        	$ctrlalp='Z';
        }
        elseif ($ctrlalp=='Z') {
        	$ctrlalp='AA';
        }
        else{
        	$ctrlalp='A';
        }




//filter by document type
$sql ="SELECT * FROM tbl_outgoing WHERE oud_doctype='$ctrldoctyp' ORDER BY oud_docnum DESC LIMIT 1";
        $result = $conn-> query($sql);

        if($result-> num_rows > 0){
          while($row=$result -> fetch_assoc()){
            $docnum=$row['oud_docnum'];
            
          }

        }


if($docnum==$ctrldocnum){
    $docnumctr=$docnum + 1;
}else{
    $docnumctr=$ctrldocnum;
            if($ctrlalpnum=='A'){
           
            $ctrlalpnum='B';
        }
        elseif ($ctrlalpnum=='B') {
            $ctrlalpnum='C';
        }
        elseif ($ctrlalpnum=='C') {
            $ctrlalpnum='D';
        }
        elseif ($ctrlalpnum=='D') {
            $ctrlalpnum='E';
        }
        elseif ($ctrlalpnum=='E') {
            $ctrlalpnum='F';
        }
        elseif ($ctrlalpnum=='F') {
            $ctrlalpnum='G';
        }
        elseif ($ctrlalpnum=='G') {
            $ctrlalpnum='H';
        }
        elseif ($ctrlalpnum=='H') {
            $ctrlalpnum='I';
        }
        elseif ($ctrlalpnum=='I') {
            $ctrlalpnum='J';
        }
        elseif ($ctrlalpnum=='J') {
            $ctrlalpnum='K';
        }
        elseif ($ctrlalpnum=='K') {
            $ctrlalpnum='L';
        }
        elseif ($ctrlalpnum=='L') {
            $ctrlalpnum='M';
        }
        elseif ($ctrlalpnum=='M') {
            $ctrlalpnum='N';
        }
        elseif ($ctrlalpnum=='N') {
            $ctrlalpnum='O';
        }
        elseif ($ctrlalpnum=='O') {
            $ctrlalpnum='P';
        }
        elseif ($ctrlalpnum=='P') {
            $ctrlalpnum='Q';
        }
        elseif ($ctrlalpnum=='Q') {
            $ctrlalpnum='R';
        }
        elseif ($ctrlalpnum=='R') {
            $ctrlalpnum='S';
        }
        elseif ($ctrlalpnum=='S') {
            $ctrlalpnum='T';
        }
        elseif ($ctrlalpnum=='T') {
            $ctrlalpnum='U';
        }
        elseif ($ctrlalpnum=='U') {
            $ctrlalpnum='V';
        }
        elseif ($ctrlalpnum=='V') {
            $ctrlalpnum='W';
        }
        elseif ($ctrlalpnum=='W') {
            $ctrlalpnum='X';
        }
        elseif ($ctrlalpnum=='X') {
            $ctrlalpnum='Y';
        }
        elseif ($ctrlalpnum=='Y') {
            $ctrlalpnum='Z';
        }
        elseif ($ctrlalpnum=='Z') {
            $ctrlalpnum='AA';
        }
        else{
            $ctrlalpnum='A';
        }
}        

/*
        
        echo $ctrlyear."<br>";
        echo $ctrlseries."<br>";
        echo $ctrlalp."<br>";
        echo $getdate."<br>";    
        echo $ctrldocnum."<br>";
        echo $ctrlalpnum."<br>";
        echo $docnum."<br>";
        echo $docnumctr."<br>";
        echo $ctrldoctyp."<br>";
        echo $ctrlid;

*/
          

       
  
   }
        




  ?>

<div style="width:80%;  margin:auto; margin-top: 100px;">
  <center><h3><strong>Insert Document</strong></h3>
</center><hr>



  <form  action="InsOutgoing.php" method="post">
    <input type="text" class="form-control" name="getrecentdocid" value="<?php echo $ctrlid;?>" hidden>
<input type="text" class="form-control" name="getrecentdoctyp" value="<?php echo $ctrldoctyp;?>" hidden>
<input type="text" class="form-control" name="getalphaseries" value="<?php echo $ctrlalp;?>" hidden>
<input type="text" class="form-control" name="getyear" value="<?php echo $ctrlyear;?>" hidden>
<input type="text" class="form-control" name="getseries" value="<?php echo $ctrlseries;?>" hidden>
<input type="text" class="form-control" name="getdocnum" value="<?php echo $ctrldocnum;?>" hidden>

  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Control Number:</strong></label>
    <div class="col-sm-2">
      <input type="text" class="form-control" name="getctrlnum" value="<?php echo $ctrlyear."-".$ctrlseries."-".$ctrlalp;?>" readonly>
    </div>
  
    <label class="col-sm-2 col-form-label"><strong>Document Type:</strong></label>
    <div class="col-sm-2" >
  <select class="custom-select" name="getdoctyp" id="getdoctyp" required>
    <option selected value="">Choose...</option>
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
<label class="col-sm-2 col-form-label"><strong>Date of Document:</strong></label>
    <div class="col-sm-2">
      <input type="text" class="form-control" name="getdate" value="<?php echo $getdate;?>" readonly>
    </div>
</div>
    <div class="form-group text-right">
              <button class="btn btn-primary btn" type="submit" name="insertoutgoing">Submit</button>
     </div>
     
</form>
  
  

</div>

<?php require_once __DIR__ . '/footer.php'; ?>