<?php
$page_title = 'INSERT OUTGOING';
$active_page = 'ODInsert';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>



<?php
if(isset($_POST['insertoutgoing'])){
    

$getrecentid=$_POST['getrecentdocid'];
$getrecentdoctyp=$_POST['getrecentdoctyp'];
$getctrlnum=$_POST['getctrlnum'];
$getdoctyp=$_POST['getdoctyp'];
$getdate=$_POST['getdate'];
$getalphaseries=$_POST['getalphaseries'];
$getyear=$_POST['getyear'];
$getseries=$_POST['getseries'];
$getdocnumb=$_POST['getdocnum'];
$getalphanum='';
$getdocnum='';
$finddocnum='';
$finddoctyp='';
$findalphanum='';
$condition='';
$recentnum='';
$recnetalphanum='';

//echo $getrecentid."<br>".$getrecentdoctyp."<br>".$getctrlnum."<br>".$getdoctyp."<br>".$getdate."<br>".$getalphaseries."<br>".$getyear."<br>".$getseries."<br>".$getdocnumb."<br>";




require 'includes/dts_conn.inc.php';


$sql ="SELECT * FROM tbl_outgoing WHERE oud_doctype=? ORDER BY oud_docnum DESC LIMIT 1";
$stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)){
            header("Location: ../insertoutgoing.php?error=sqlerror");         
            exit();
        }
    else{
            mysqli_stmt_bind_param($stmt, "s", $getdoctyp);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            $resultCheck = mysqli_stmt_num_rows($stmt);
            if ($resultCheck > 0) {
                //echo "meron"."<br>";
                $x=$getrecentid;
                do{
                  
                    if($x>0){
                        

                        $sql ="SELECT * FROM tbl_outgoing WHERE oud_id = '$x'";
                        $result = $conn-> query($sql);
                        if($result-> num_rows > 0){
                                while ($row = $result-> fetch_assoc()){
                                $finddoctyp=$row['oud_doctype'];
                                $finddocnum=$row['oud_doccnt'];
                                $findalphanum=$row['oud_alphanum'];
                                }   
                            }

                        if($getdoctyp != $finddoctyp){
                            $condition="di parehas";
                            //echo $condition."<br>";
                        }else{
                             $condition="parehas";
                            //echo $condition."<br>";
                        }
                    }else{
                        $condition="tama na";
                        //echo $condition."<br>";
                    }
                      $x--;
                }
                while($condition=="di parehas");        

                $sql ="SELECT * FROM tbl_outgoing WHERE oud_doctype='$getdoctyp' ORDER BY oud_docnum DESC LIMIT 1";
                        $result = $conn-> query($sql);
                        if($result-> num_rows > 0){
                                while ($row = $result-> fetch_assoc()){
                                $recnetalphanum=$row['oud_alphanum'];
                                $recentnum=$row['oud_doccnt'];
                                }   
                            }
                       
                if($findalphanum=='A'){
            
                    $findalphanum='B';
                    }
                elseif ($findalphanum=='B') {
                $findalphanum='C';
                }
                elseif ($findalphanum=='C') {
                $findalphanum='D';
                }
                elseif ($findalphanum=='D') {
                $findalphanum='E';
                }
                elseif ($findalphanum=='E') {
                $findalphanum='F';
                }
                elseif ($findalphanum=='F') {
                $findalphanum='G';
                }
                elseif ($findalphanum=='G') {
                $findalphanum='H';
                }
                elseif ($findalphanum=='H') {
                $findalphanum='I';
                }
                elseif ($findalphanum=='I') {
                $findalphanum='J';
                }
                elseif ($findalphanum=='J') {
                $findalphanum='K';
                }
                elseif ($findalphanum=='K') {
                $findalphanum='L';
                }
                elseif ($findalphanum=='L') {
                $findalphanum='M';
                }
                elseif ($findalphanum=='M') {
                $findalphanum='N';
                }
                elseif ($findalphanum=='N') {
                $findalphanum='O';
                }
                elseif ($findalphanum=='O') {
                $findalphanum='P';
                }
                elseif ($findalphanum=='P') {
                $findalphanum='Q';
                }
                elseif ($findalphanum=='R') {
                $findalphanum='S';
                }
                elseif ($findalphanum=='S') {
                $findalphanum='T';
                }
                elseif ($findalphanum=='T') {
                $findalphanum='U';
                }
                elseif ($findalphanum=='U') {
                $findalphanum='V';
                }
                elseif ($findalphanum=='V') {
                $findalphanum='W';
                }
                elseif ($findalphanum=='W') {
                $findalphanum='X';
                }
                elseif ($findalphanum=='X') {
                $findalphanum='Y';
                }
                elseif ($findalphanum=='Y') {
                $findalphanum='Z';
                }
                elseif ($findalphanum=='Z') {
                $findalphanum='AA';
                }
                else{
                $findalphanum='A';  
                } 
           
                $getdocnum=$finddocnum." - ".$findalphanum;
            
                
            }
            else{
                //echo "wala"."<br>";
                $getdocnum="1";
                $finddocnum="1";
            }
    }

      

        

/*
echo $getdocnum."<br>";
echo "Latest Number ".$finddocnum."<br>"; 
echo "Latest Document Type ".$finddoctyp."<br>";
echo "Latest Alphanumeric ".$findalphanum."<br>";
echo "Last input Document Number ".$recentnum."<br>";
echo "Last input Alpha ".$recnetalphanum;*/

}
//end of code

?>

 
<div style="width:80%;  margin:auto; margin-top: 100px;">
  <center><h3><strong>Insert Document Details</strong></h3>
</center><hr>

 <form  action="includes/dts_reg.inc.php" method="post">
  <div class="form-group row">
    <input type="text" class="form-control " name="getyyear" value="<?php echo $getyear;?>" hidden>
  <input type="text" class="form-control " name="getseries" value="<?php echo $getseries;?>" hidden>
  <input type="text" class="form-control " name="getalphaseries" value="<?php echo $getalphaseries;?>" hidden>
  <input type="text" class="form-control " name="getalphanum" value="<?php echo $findalphanum;?>" hidden>
  <input type="text" class="form-control " name="getdoccnt" value="<?php echo $finddocnum;?>" hidden>
    <label class="col-sm-2 col-form-label"><strong>Control Number:</strong></label>
    <div class="col-sm-2">
      <input type="text" class="form-control" name="getctrlnum" value="<?php echo $getctrlnum;?>" readonly>
    </div>
    <label class="col-sm-2 col-form-label"><strong>Document Type:</strong></label>
    <div class="col-sm-2" >
    <input type="text" class="form-control" name="doctyp" value="<?php echo $getdoctyp;?>" readonly>
    </div>
    <label class="col-sm-2 col-form-label"><strong>Document Number:</strong></label>
    <div class="col-sm-2">
      <input type="text" class="form-control" name="getdocnum" value="<?php echo $getdocnum;?>" readonly>
    </div>

  </div><hr>



<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Subject:</strong></label>
    <div class="col-sm-10">
      <textarea class="form-control" rows="3" id="comment" style="resize: none;" name="docsub" required></textarea>
    </div>
</div><hr>




<div class="form-group row">
    

    <label class="col-sm-2 col-form-label"><strong>Date of Document:</strong></label>
    <div class="col-sm-2">
     <input type="text" class="form-control" name="docmon" value="<?php echo $getdate;?>" readonly>
     
    </div>
    

    <label class="col-sm-2 col-form-label"><strong>Recipient:</strong></label>
    <div class="col-sm-6">
      <input type="text" class="form-control " name="docloc" required>
    </div>
</div><hr>

<div class="form-group">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" value="" id="invalidCheck2" required>
      <label class="form-check-label" for="invalidCheck2">
        Please check all inputs before you submit! 
    </div>
  </div>
    <div class="form-group text-right">
              <button class="btn btn-primary btn-lg" type="submit" name="outgoing-insert">Submit</button>
     </div>
</form>

  
  

</div>
<?php require_once __DIR__ . '/footer.php'; ?>