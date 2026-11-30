<?php
$page_title = 'INSERT';
$active_page = 'Insert';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>

  <?php
if(isset($_GET['Insert'])){
$getid=$_GET['Insert'];


  



require 'includes/dts_conn.inc.php';
        $sql ="SELECT * FROM tbl_incoming WHERE ind_id = '$getid'";
        $result = $conn-> query($sql);

        if($result-> num_rows > 0){
          while ($row = $result-> fetch_assoc()){
            $ctrlyear=$row['ind_ctrlyear'];
            $ctrlseries=$row['ind_ctrlseries'];
            $ctrlalp=$row['ind_docalp'];
            $getdate=$row['ind_docdte'];
          }
        }
       

        //echo $ctrlyear."<br>";
        //echo $ctrlseries."<br>";
        //echo $ctrlalp."<br>";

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
        elseif ($ctrlalp=='AA') {
            $ctrlalp='AB';
        }
        elseif ($ctrlalp=='AB') {
            $ctrlalp='AC';
        }
        elseif ($ctrlalp=='AC') {
            $ctrlalp='AD';
        }
        elseif ($ctrlalp=='AD') {
            $ctrlalp='AE';
        }
        elseif ($ctrlalp=='AE') {
            $ctrlalp='AF';
        }
        elseif ($ctrlalp=='AF') {
            $ctrlalp='AG';
        }
        elseif ($ctrlalp=='AG') {
            $ctrlalp='AH';
        }
        elseif ($ctrlalp=='AH') {
            $ctrlalp='AI';
        }
        elseif ($ctrlalp=='AI') {
            $ctrlalp='AJ';
        }
        elseif ($ctrlalp=='AJ') {
            $ctrlalp='AK';
        }
        elseif ($ctrlalp=='AK') {
            $ctrlalp='AL';
        }
        elseif ($ctrlalp=='AL') {
            $ctrlalp='AM';
        }
        elseif ($ctrlalp=='AM') {
            $ctrlalp='AN';
        }
        elseif ($ctrlalp=='AN') {
            $ctrlalp='AO';
        }
        elseif ($ctrlalp=='AO') {
            $ctrlalp='AP';
        }
        elseif ($ctrlalp=='AP') {
            $ctrlalp='AQ';
        }
        elseif ($ctrlalp=='AQ') {
            $ctrlalp='AR';
        }
        elseif ($ctrlalp=='AR') {
            $ctrlalp='AS';
        }
        elseif ($ctrlalp=='AS') {
            $ctrlalp='AT';
        }
        elseif ($ctrlalp=='AT') {
            $ctrlalp='AU';
        }
        elseif ($ctrlalp=='AU') {
            $ctrlalp='AV';
        }
        elseif ($ctrlalp=='AV') {
            $ctrlalp='AW';
        }
        elseif ($ctrlalp=='AW') {
            $ctrlalp='AX';
        }
        elseif ($ctrlalp=='AX') {
            $ctrlalp='AY';
        }
        elseif ($ctrlalp=='AY') {
            $ctrlalp='AZ';
        }
        elseif ($ctrlalp=='AZ') {
            $ctrlalp=='BA';
        }
        else{
        	$ctrlalp='A';
        }


        
            
          


  
   }
  

  ?>

<div style="width:80%;  margin:auto; margin-top: 100px;">
  <center><h3><strong>Insert Document</strong></h3>

  </center><hr>
  <form  action="includes/dts_reg.inc.php" method="post">
  <input type="text" class="form-control " name="ctrlyear" value="<?php echo $ctrlyear;?>" hidden>
  <input type="text" class="form-control " name="ctrlseries" value="<?php echo $ctrlseries;?>" hidden>
  <input type="text" class="form-control " name="docalp" value="<?php echo $ctrlalp;?>" hidden>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Control Number:</strong></label>
    <div class="col-sm-4">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $ctrlyear."-".$ctrlseries."-".$ctrlalp;?>" readonly>
    </div>
    <label class="col-sm-2 col-form-label"><strong>Document Type:</strong></label>
    <div class="col-sm-4" >
  <select class="custom-select" name="doctyp" required>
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
    <option value="Application Documents">Application Documents</option>
    <option value="After Activity Report">After Activity Report</option>
    <option value="Others">Others</option>
  </select>
</div>
  </div><hr>


<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Subject:</strong></label>
    <div class="col-sm-10">
      <textarea class="form-control" rows="3" id="comment" style="resize: none;" name="docsub" required></textarea>
    </div>
</div><hr>

<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>From:</strong></label>
    <div class="col-sm-4">
      <input type="text" class="form-control " name="docfrm" required>
    </div>
    <label class="col-sm-2 col-form-label"><strong>Source:</strong></label>
     <div class="col-sm-4">
  <select class="custom-select" name="docsrc" required>
    <option selected value="">Choose...</option>
    <option value="E-mail">E-mail</option>
    <option value="Personal">Personal</option>
  </select>
</div>
</div><hr>

<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Received by:</strong></label>
    <div class="col-sm-4">
    <select class="custom-select" name="docrec" required>
    <option selected value="">Choose...</option>
    <option value="Genaro Ronald C. Ibay (Provincial Director)">Genaro Ronald C. Ibay (Provincial Director) </option>
    <option value="Josephine N. Cabrera">Josephine N. Cabrera</option>
    <option value="Annette B. Acorda">Annette B. Acorda</option>
    <option value="Giovanni G. Ventura">Giovanni G. Ventura</option>
    <option value="Vinz Perry P. Curibang">Vinz Perry P. Curibang</option>
    <option value="Jezh Christian T. Rivera">Jezh Christian T. Rivera</option>
    <option value="Rayza B. Magora">Rayza B. Magora</option>
    <option value="Mario G. Hertrudes">Mario G. Hertrudes</option>
    <option value="Ritchie A. Pastoral">Ritchie A. Pastoral</option>
    <option value="Jhon Bernanrd F. Ubay">Jhon Bernanrd F. Ubay</option>
    <option value="Paul Ryan C. Estrella">Paul Ryan C. Estrella</option>
    <option value="Maria Kristina D. Mateo">Maria Kristina D. Mateo</option>
    <option value="Jonathan B. Cabrera">Jonathan B. Cabrera</option>
    <option value="Rosana B. Reyes">Rosana B. Reyes</option>
    <option value="Sarah Jane P. Lorenzo">Sarah Jane P. Lorenzo</option>
    </select>
    </div>

    <label class="col-sm-2 col-form-label"><strong>Date Received:</strong></label>
     <div class="col-sm-4">
      <input type="text" class="form-control" name="docdte" value="<?php echo $getdate; ?>" readonly >
    </div>
</div><hr>


<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Recipient/Addressee:</strong></label>
    <div class="col-sm-4">
    <select class="custom-select" name="docadr" required>
    <option selected value="">Choose...</option>
    <option value="Genaro Ronald C. Ibay (Provincial Director)">Genaro Ronald C. Ibay (Provincial Director) </option>
    <option value="Josephine N. Cabrera">Josephine N. Cabrera</option>
    <option value="Annette B. Acorda">Annette B. Acorda</option>
    <option value="Giovanni G. Ventura">Giovanni G. Ventura</option>
    <option value="Vinz Perry P. Curibang">Vinz Perry P. Curibang</option>
    <option value="Jezh Christian T. Rivera">Jezh Christian T. Rivera</option>
    <option value="Rayza B. Magora">Rayza B. Magora</option>
    <option value="Mario G. Hertrudes">Mario G. Hertrudes</option>
    <option value="Ritchie A. Pastoral">Ritchie A. Pastoral</option>
    <option value="Jhon Bernanrd F. Ubay">Jhon Bernanrd F. Ubay</option>
    <option value="Paul Ryan C. Estrella">Paul Ryan C. Estrella</option>
    <option value="Maria Kristina D. Mateo">Maria Kristina D. Mateo</option>
    <option value="Jonathan B. Cabrera">Jonathan B. Cabrera</option>
    <option value="Rosana B. Reyes">Rosana B. Reyes</option>
    <option value="Sarah Jane P. Lorenzo">Sarah Jane P. Lorenzo</option>
    </select>
    </div>

    <label class="col-sm-2 col-form-label"><strong>Date Received:</strong></label>
     <div class="col-sm-4">
      <input type="text" class="form-control" name="docsig" value="<?php echo $getdate; ?>" readonly>
    </div>
</div><hr>


<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Remarks:</strong></label>
    <div class="col-sm-4">
      <textarea class="form-control" rows="3" id="comment" style="resize: none;" name="docrem"></textarea>
    </div>

    <label class="col-sm-2 col-form-label"><strong>Action Taken:</strong></label>
     <div class="col-sm-4">
    <select class="custom-select" name="docact" required>
    <option selected value="">Choose...</option>
    <option value="For information/guidance">For information/guidance</option>
    <option value="For CSW">For CSW</option>
    <option value="For appropriate action">For appropriate action</option>
    </select>
    </div>
</div><hr>

<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Document Filed:</strong></label>
    <div class="col-sm-4">
    <select class="custom-select" name="docfld" required>
    <option selected value="">Choose...</option>
    <option value="Yes">Yes</option>
    <option value="No">No</option>
    </select>
    </div>

    <label class="col-sm-2 col-form-label"><strong>Location:</strong></label>
     <div class="col-sm-4">
    <select class="custom-select" name="docloc" required>
    <option selected value="">Choose...</option>
    <option value="Incoming from Central Office">Incoming from Central Office</option>
    <option value="Incoming from Regional Office">Incoming from Regional Office</option>
    <option value="Incoming from TESDA Training Institutions">Incoming from TESDA Training Institutions</option>
    <option value="Incoming from Technical-Vocational Institutions">Incoming from Technical-Vocational Institutions</option>
    <option value="Incoming from Local Government Units">Incoming from Local Government Units</option>
    <option value="Incoming from National Government Agencies">Incoming from National Government Agencies</option>
    <option value="Incoming from Non Government Organizations">Incoming from Non Government Organizations</option>
    <option value="Incoming TESDA Circulars">Incoming TESDA Circulars</option>
    <option value="Incoming TESDA/Office Orders">Incoming TESDA/Office Orders</option>
    <option value="Incoming Others">Incoming Others</option>
    </select>
    </div>
</div><hr>
<div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Document Deadline:</strong></label>
    <div class="col-sm-4">
    <select class="custom-select" name="docded" required>
    <option selected value="">Choose...</option>
    <option value="Yes">Yes</option>
    <option value="No">No</option>
    </select>
    </div>

    <label class="col-sm-2 col-form-label"><strong>Date of Deadline:</strong></label>
     <div class="col-sm-2">
    <select class="custom-select" name="docmon">
    <option selected value="">Month</option>
    <option value="1">January</option>
    <option value="2">February</option>
    <option value="3">March</option>
    <option value="4">April</option>
    <option value="5">May</option>
    <option value="6">June</option>
    <option value="7">July</option>
    <option value="8">August</option>
    <option value="9">September</option>
    <option value="10">October</option>
    <option value="11">November</option>
    <option value="12">December</option>
    </select>
    </div>
    <div class="col-sm-1">
    <select class="custom-select" name="docday">
    <option selected value="">Day</option>
    <?php
    for($x=1;$x<=31;$x++){
      echo "<option>".$x."</option>";
    }
    ?>
    </select>
    </div>
    <div class="col-sm-1">
     <input type="text" class="form-control" name="docyer" value="<?php echo date("Y");?>" readonly>
    </div>
</div><hr>

<div class="form-group">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" value="" id="invalidCheck2" required>
      <label class="form-check-label" for="invalidCheck2">
        Please check all inputs before you submit! <label style="color:red;">(Note: If the document has a deadline please fill out the date of deadline)</label>
      </label>
    </div>
  </div>
    <div class="form-group text-right">
              <button class="btn btn-primary btn-lg" type="submit" name="insert">Insert</button>
     </div>
</form>

</div>
<?php require_once __DIR__ . '/footer.php'; ?>