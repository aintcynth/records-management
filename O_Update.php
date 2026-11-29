<?php require_once __DIR__ . '/includes/auth_guard.php'; ?>
!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap-4.3.1-dist\css\bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="CSS/styleA.css">
    <title>UPDATE OUTGOING DOCUMENT</title>
  </head>
  
  
  <body>
  
<!-- navbar here -->


<main>

 <?php
if(isset($_GET['Update'])){
  $getID=$_GET['Update'];

   require 'includes/dts_conn.inc.php';
      $sql ="SELECT * FROM tbl_outgoing WHERE oud_id = '$getID'";
      $result = $conn-> query($sql);
        if($result-> num_rows > 0){
           while ($row = $result-> fetch_assoc()){
                $getctrlNum=$row['oud_ctrlnum'];
                $getdoctyp=$row['oud_doctype'];
                $getdocnum=$row['oud_docnum'];
                $getdocsub=$row['oud_docsub'];
                $getdocdte=$row['oud_docdte'];
                $getdocloc=$row['oud_docloc'];
              }
        }





}
 ?>


<div style="width:50%;  margin:auto; margin-top: 100px;">
  <center><h3><strong>Update Document</strong></h3>
  </center><hr>

  <form  action="includes/dts_reg.inc.php" method="post">
    <input type="text" class="form-control " name="getid" value="<?php echo $getID;?>">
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
    <label class="col-sm-2 col-form-label"><strong>Document Number:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getdocnum;?>" readonly>
    </div>
    
  </div>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Document Subject:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getdocsub;?>" readonly>
    </div>
    
  </div>
  <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Recipient:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="ctrlnum" value="<?php echo $getdocloc;?>" readonly>
    </div>
    
  </div>
  
  <hr>
    <div class="form-group row">
    <label class="col-sm-2 col-form-label"><strong>Action Taken:</strong></label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="docact" required>
    </div>
  </div>

<div class="form-group row">
    

    <label class="col-sm-2 col-form-label"><strong>Document Filed:</strong></label>
     <div class="col-sm-10">
    <select class="custom-select" name="docfld" required>
    <option selected value="">Location...</option>
    <option value="Outgoing from Central Office">Outgoing from Central Office</option>
    <option value="Outgoing from Regional Office">Outgoing from Regional Office</option>
    <option value="Outgoing from TESDA Training Institutions">Outgoing from TESDA Training Institutions</option>
    <option value="Outgoing from Technical-Vocational Institutions">Outgoing from Technical-Vocational Institutions</option>
    <option value="Outgoing from Local Government Units">Outgoing from Local Government Units</option>
    <option value="Outgoing from National Government Agencies">Outgoing from National Government Agencies</option>
    <option value="Outgoing from Non Government Organizations">Outgoing from Non Government Organizations</option>
    <option value="Outgoing TESDA Circulars">Outgoing TESDA Circulars</option>
    <option value="Outgoing TESDA/Office Orders">Outgoing TESDA/Office Orders</option>
    <option value="Not Yet Filed">Not Yet Filed</option>
    </select>
    </div>
</div>





  <hr>

    <div class="form-group text-right">
              <button class="btn btn-primary btn-lg" type="submit" name="Update-outgoing">Submit</button>
     </div>
</form>


</div>
</main>



<div class="footer">
    <!-- Copyright -->
    <div class="footer-copyright text-center py-3">© 2019 Copyright:
      <a href="https://sites.google.com/a/tesda.gov.ph/tesda-cagayan-provincial-office/home"> TESDA Cagayan Provincial Office - Region II</a> &nbsp; &nbsp;
      <img src="IMG/PNG/B and W abot lahat.png" height="50px">
    </div>
    <!-- Copyright -->

  </footer>
  <!-- Footer -->

  </div>	
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="bootstrap-4.3.1-dist\js\bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  
  </body>
</html>