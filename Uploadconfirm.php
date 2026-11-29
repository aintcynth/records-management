<?php

if(isset($_POST['save'])){
	require 'includes/dts_conn.inc.php';
	$getID=$_POST['getID'];
	$gettitle=$_POST['gettitle'];
	$getdestination;
    // test if the variables are fetched
    echo $getID;
    echo $gettitle;


    // if your uploading in incoming
    if($gettitle=="Upload Incoming"){

        // select the target file to store the upload
        $sql="SELECT * FROM tbl_incoming WHERE ind_id='$getID'";
        $result = $conn-> query($sql);

        // fetch the data
        if($result-> num_rows > 0){
            while ($row = $result-> fetch_assoc()){
            $getdestination=$row['ind_upload'];
            }
        }


        //check if it has already an uploaded file
        if(empty($getdestination)){


                //get the file type
	           $filename = $_FILES['myfile']['name'];

               // get the destination
                $destination = '../uploads/incoming/' . $filename;

                // get the file extension
                $extension = pathinfo($filename, PATHINFO_EXTENSION);

                //get the file size
                $file = $_FILES['myfile']['tmp_name'];
                $size = $_FILES['myfile']['size'];

                // limit the upload to pdf
                if (!in_array($extension, ['pdf'])) {
        
                    header("location:Upload.php?error=notpdf&ID=".$getID."&title=".$gettitle);
		              exit();
                } 
                else {
                // move the uploaded (temporary) file to the specified destination
                    if (move_uploaded_file($file, $destination)) {
                        $sql = "UPDATE tbl_incoming SET ind_upload = ? WHERE ind_id = ?";
                        $stmt = mysqli_stmt_init($conn);

                        if (!mysqli_stmt_prepare($stmt, $sql)){
                            header("Location:Upload.php?error=SQL ERROR&ID=".$getID."&title=".$gettitle);
                            exit();
                        } else {
                            mysqli_stmt_bind_param($stmt, "ss", $destination, $getID);
                            mysqli_stmt_execute($stmt);
                            header("Location:Incoming.php?error=upload&ID=".$getID."&title=".$gettitle);
                            exit();
                        }
                    }else {
                        echo "Failed to upload file.";
                    }
                }
            echo $destination;
        }
        else {
            header("Location:Upload.php?error=duplicate&ID=".$getID."&title=".$gettitle);
			exit();	
        }

    }elseif ($gettitle=="Upload Outgoing") {
        echo "Outgoing";
        // select the target file to store the upload
        $sql="SELECT * FROM tbl_outgoing WHERE oud_id='$getID'";
        $result = $conn-> query($sql);

        // fetch the data
        if($result-> num_rows > 0){
            while ($row = $result-> fetch_assoc()){
            $getdestination=$row['oud_upload'];
            }
        }


        //check if it has already an uploaded file
        if(empty($getdestination)){


                //get the file type
               $filename = $_FILES['myfile']['name'];

               // get the destination
                $destination = '../uploads/outgoing/' . $filename;

                // get the file extension
                $extension = pathinfo($filename, PATHINFO_EXTENSION);

                //get the file size
                $file = $_FILES['myfile']['tmp_name'];
                $size = $_FILES['myfile']['size'];

                // limit the upload to pdf
                if (!in_array($extension, ['pdf'])) {
        
                    header("location:Upload.php?error=notpdf&ID=".$getID."&title=".$gettitle);
                      exit();
                } 
                else {
                // move the uploaded (temporary) file to the specified destination
                    if (move_uploaded_file($file, $destination)) {
                        $sql = "UPDATE tbl_outgoing SET oud_upload = ? WHERE oud_id = ?";
                        $stmt = mysqli_stmt_init($conn);

                        if (!mysqli_stmt_prepare($stmt, $sql)){
                            header("Location:Upload.php?error=SQL ERROR&ID=".$getID."&title=".$gettitle);
                            exit();
                        } else {
                            mysqli_stmt_bind_param($stmt, "ss", $destination, $getID);
                            mysqli_stmt_execute($stmt);
                            header("Location:Outgoing.php?error=upload&ID=".$getID."&title=".$gettitle);
                            exit();
                        }
                    }else {
                        echo "Failed to upload file.";
                    }
                }
            echo $destination;
        }
        else {
            header("Location:Upload.php?error=duplicate&ID=".$getID."&title=".$gettitle);
            exit(); 
        }
    }    
}
