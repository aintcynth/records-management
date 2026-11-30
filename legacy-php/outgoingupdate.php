<?php
$page_title = 'INCOMING';
$active_page = 'Incoming';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>

<?php
      require 'includes/dts_conn.inc.php';
      $sql ="SELECT * FROM tbl_outgoing WHERE oud_docsnt= '' ORDER BY oud_ctrlnum DESC";
      $result = $conn-> query($sql);

        if($result-> num_rows > 0){
          $counter=0;
          while ($row = $result-> fetch_assoc()){
            $counter++;
          }
        }
        ?>

<div class="table-responsive">
  <h5><strong><?php echo $counter;?> Pending Updates</strong></h5><br>
<table class="table table-hover table-bordered">
  <tr>
      <th class="align-middle text-center" scope="col" >#</th>
      <th class="align-middle text-center" scope="col" >Control Number</th>
      <th class="align-middle text-center" scope="col" >Type of Document</th>
       <th class="align-middle text-center" scope="col" >Document Number</th>
      <th class="align-middle text-center" scope="col" >Subject</th>
      <th class="align-middle text-center" scope="col" >Date of Document</th>
      <th class="align-middle text-center" scope="col" >Recipient</th>
      <th class="align-middle text-center" scope="col" >Update</th>
    </tr>
    
      <?php
      require 'includes/dts_conn.inc.php';
      $sql ="SELECT * FROM tbl_outgoing WHERE oud_docsnt= '' ORDER BY oud_ctrlnum DESC";
      $result = $conn-> query($sql);

        if($result-> num_rows > 0){
          $counter=1;
          while ($row = $result-> fetch_assoc()){
              echo "<tr>";
              echo "<td>".$counter."</td>";
              echo "<td>".$row['oud_ctrlnum']."</td>";
              echo "<td>".$row['oud_doctype']."</td>";
              echo "<td>".$row['oud_docnum']."</td>";
              echo "<td>".$row['oud_docsub']."</td>";
              echo "<td>".$row['oud_docdte']."</td>";
              echo "<td>".$row['oud_docloc']."</td>";?>
              <td> <a href="O_Update.php?Update=<?php echo $row["oud_id"] ?>" class="btn btn-primary btn-sm">Update</a></td>
              <?php
              echo "</tr>";
          $counter ++;
          }
        }
      ?>
    
</table>
</div>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>