<?php
$page_title = 'INSERT OUTGOING';
$active_page = 'ODInsert';
$hide_logout = false;
require_once __DIR__ . '/header.php';
// Use Philippine time for any date() outputs on this page
date_default_timezone_set('Asia/Manila');
?>

<?php

if(isset($_GET['viewid'])){
  $getid=$_GET['viewid'];
  
  $sql="SELECT * FROM tbl_incoming WHERE ind_id='$getid'";
  $result=$conn-> query($sql);
    if($result -> num_rows > 0){
      while($row = $result-> fetch_assoc()){
        $getfilepath=$row['ind_upload'];
      }
    }

}elseif (isset($_GET['viewidd'])) {
  $getid=$_GET['viewidd'];
  $sql="SELECT * FROM tbl_outgoing WHERE oud_id='$getid'";
  $result=$conn-> query($sql);
    if($result -> num_rows > 0){
      while($row = $result-> fetch_assoc()){
        $getfilepath=$row['oud_upload'];
      }
    }
}

?>



<div style="width:100%;  margin:auto;">

<iframe width="100%" height="768" src="<?php echo $getfilepath; ?>"></iframe>
</div>
  
</main>



<?php require_once __DIR__ . '/footer.php'; ?>