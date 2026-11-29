<?php 
  include 'includes/dts_conn.inc.php';
  $limit = isset($_POST["limit-records"]) ? $_POST["limit-records"] : 5000;
  $page = isset($_GET['page']) ? $_GET['page'] : 1;
  $start = ($page - 1) * $limit;
  $result = $conn->query("SELECT * FROM tbl_incoming LIMIT $start, $limit");
  $customers = $result->fetch_all(MYSQLI_ASSOC);

  $result1 = $conn->query("SELECT count(ind_id) AS id FROM tbl_incoming");
  $custCount = $result1->fetch_all(MYSQLI_ASSOC);
  $total = $custCount[0]['id'];
  $pages = ceil( $total / $limit );

  $Previous = $page - 1;
  $Next = $page + 1;

 ?>




<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap-4.3.1-dist\css\bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script type="text/javascript" src="../js/jquery-3.4.1.min.js"></script>
	<link rel="stylesheet" type="text/css" href="CSS/styleA.css">
    <title>INCOMING</title>
  </head>
  
  
  <body>
  
<!-- navbar here -->

<nav class="navbar navbar-expand-lg navbar navbar-dark bg-primary">
  <a class="navbar-brand" href="Home.php">Documents Tracking System</a>
  <a class="navbar-brand" href="Home.php">
    <img src="IMG/PNG/TESD TRANS.png" width="35" height="35" alt="">
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
  
      <li class="nav-item ">
        <a class="nav-link" href="Home.php">Home </a>
      </li>
      <li class="nav-item active">
        <a class="nav-link" href="Incoming.php">Incoming Documents<span class="sr-only">(current)</span></a>
      </li>
    <li class="nav-item">
        <a class="nav-link" href="Outgoing.php">Outgoing Documents</a>
      </li>
     <li class="nav-item">
        <a class="nav-link" href="Users.php">Users</a>
      </li>
      
    </ul>
    
   <a class="nav-item nav-link my-2 my-lg-0" href="incoming2.php">Logout</a>
  </div>
</nav>
<main>

  <div class="container well">
    <h1 class="text-center">Bootstrap Pagination in PHP and MySQL</h1>
    <div class="row">
      <div class="col-md-10">
        <nav aria-label="Page navigation">
          <ul class="pagination">
            <li>
              <a href="incoming2.php?page=<?= $Previous; ?>" aria-label="Previous">
                <span aria-hidden="true">&laquo; Previous</span>
              </a>
            </li>
            <?php for($i = 1; $i<= $pages; $i++) : ?>
              <li><a href="incoming2.php?page=<?= $i; ?>"><?= $i; ?></a></li>
            <?php endfor; ?>
            <li>
              <a href="incoming2.php?page=<?= $Next; ?>" aria-label="Next">
                <span aria-hidden="true">Next &raquo;</span>
              </a>
            </li>
          </ul>
        </nav>
      </div>
      <div class="text-center" style="margin-top: 20px; " class="col-md-2">
        <form method="post" action="incoming2.php">
            <select name="limit-records" id="limit-records">
              <option disabled="disabled" selected="selected">---Limit Records---</option>
              <?php foreach([10,100,500,1000,5000] as $limit): ?>
                <option <?php if( isset($_POST["limit-records"]) && $_POST["limit-records"] == $limit) echo "selected" ?> value="<?= $limit; ?>"><?= $limit; ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>
    </div>
  </div>
<div style="width:80%;  margin:auto; margin-top: 100px;">
 








<table class="table table-hover table-bordered">
  <tr>
      <th class="align-middle text-center" scope="col" >#</th>
      <th class="align-middle text-center" scope="col" col width="150px">Control Number</th>
      <th class="align-middle text-center" scope="col" >Type of Document</th>
      <th class="align-middle text-center" scope="col" >Subject</th>
      <th class="align-middle text-center" scope="col" >From</th>
      <th class="align-middle text-center" scope="col" >Source</th>
      <th class="align-middle text-center" scope="col" >Received By</th>
      <th class="align-middle text-center" scope="col" >Date Received</th>
      <th class="align-middle text-center" scope="col" >Recipient/Addressee</th>
      <th class="align-middle text-center" scope="col" >Date Received</th>
      <th class="align-middle text-center" scope="col" >Date Received</th>
      <th class="align-middle text-center" scope="col" >Insert</th>
    </tr>
    <tbody>
      <?php 
      $counter=1;
      foreach($customers as $customer) :  ?>
                <tr>
                  <td><?php echo $counter; ?></td>
                  <td><?= $customer['ind_ctrlnum']; ?></td>
                  <td><?= $customer['ind_doctyp']; ?></td>
                  <td><?= $customer['ind_docsub']; ?></td>
                  <td><?= $customer['ind_docfrm']; ?></td>
                  <td><?= $customer['ind_docsrc']; ?></td>
                </tr>
              <?php endforeach; ?>
    </tbody>
    
      <?php
      require 'includes/dts_conn.inc.php';






      $sql ="SELECT * FROM tbl_incoming ORDER BY ind_ctrlnum DESC";
      $result = $conn-> query($sql);

        if($result-> num_rows > 0){
          $counter=1;
          while ($row = $result-> fetch_assoc()){
              echo "<tr>";
              echo "<td>".$counter."</td>";
              echo "<td>".$row['ind_ctrlnum']."</td>";
              echo "<td>".$row['ind_doctyp']."</td>";
              echo "<td>".$row['ind_docsub']."</td>";
              echo "<td>".$row['ind_docfrm']."</td>";
              echo "<td>".$row['ind_docsrc']."</td>";
              echo "<td>".$row['ind_docrec']."</td>";
              echo "<td>".$row['ind_docdte']."</td>";
              echo "<td>".$row['ind_docadr']."</td>";
              echo "<td>".$row['ind_docsig']."</td>";?>
              <td> <a href="Insert.php?Insert=<?php echo $row["ind_id"] ?>" class="btn btn-primary btn-sm">Insert</a></td>
              <?php
              echo "</tr>";
          $counter ++;
          }
        }






      ?>
    
</table>
</div>
</div>
</main>


<script type="text/javascript">
  $(document).ready(function(){
    $("#limit-records").change(function(){
      $('form').submit();
    })
  })
</script>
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