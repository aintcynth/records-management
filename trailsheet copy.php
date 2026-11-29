<?php
require_once __DIR__ . '../../includes/auth_guard.php';
require 'includes/dts_conn.inc.php';

$id = $_GET['id'] ?? 0;

$sql = "SELECT * FROM tbl_incoming WHERE ind_id='$id'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    $office      = $row['ind_ctrlnum'];
    $control_no  = $row['ind_ctrlnum'];
    $received    = $row['ind_docdte'];
    $subject     = $row['ind_docsub'];

    $from        = $row['ind_docfrm'];
    $recipient   = $row['ind_docadr'];
    $action      = $row['ind_docact'];
    $remarks     = $row['ind_docrem'];

}else{

    die("Record not found.");

}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Trail Sheet</title>

<style>

@page{
    size:A4 portrait;
    margin:0;
}

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:times new roman, arial;
    background:#fff;
}

.sheet{
    width:210mm;
    height:290mm;
    padding:18mm;
}

.form{
    width:100%;
    height:100%;
    border:1.5px solid #000;
    position:relative;
}

/* HEADER */

.header{
    height:95px;
    border-bottom:2px solid #000;
    position:relative;
}

.top-left{
    position:absolute;
    left:8px;
    top:5px;
    font-size:10px;
    line-height:15px;
}

.top-right{
    position:absolute;
    right:10px;
    top:5px;
    text-align:right;
    font-size:10px;
}

.office{
    position:absolute;
    left:8px;
    top:48px;
    font-size:10px;
}

.office strong{
    font-size:14px;
}

.control{
    position:absolute;
    right:0px;
    top:55px;
    font-size:10px;
}

.control strong{
    font-size:14px;
}

/* TO SECTION */

.to-section{
    height:310px;
    border-bottom:1px solid #000;
    position:relative;
}

.to-label{
    position:absolute;
    left:60px;
    top:3px;
    font-size: 12px;
    font-weight:bold;
}

.vertical{
    position:absolute;
    left:0;
    top:0;
    width:58px;
    height:100%;
    border-right:1px solid #000;
}

.vertical-title{
    writing-mode:vertical-rl;
    transform:rotate(180deg);
    position:absolute;
    left:12px;
    top:30px;
    font-size:22px;
    font-weight:bold;
    letter-spacing:8px;
    font-family: arial;
}

.vertical-sub{
    writing-mode:vertical-rl;
    transform:rotate(180deg);
    position:absolute;
    right:4px;
    top:45px;
    font-size:10px;
    font-family: arial;
}

.recipients{
    margin-left:60px;
    padding:35px 15px 0;
    display:flex;
    justify-content:space-between;
}

.col{
    width:31%;
}

.col-title{
    font-size:12px;
    display:flex;
    font-weight:bold;
    text-align:left;
    margin-bottom:18px;
}

.person{
    display:flex;
    margin-bottom:18px;
    align-items:flex-center;
}

.box{
    width:30px;
    height:30px;
    border:1px solid #000;
    margin-right:8px;
    flex-shrink:0;
}

.box-title{
    width:35px;
    height:35px;
    border:1px solid #000;
    margin-right:8px;
    flex-shrink:0;
}

.name{
    font-size:12px;
    line-height:1.2;
}

.name strong{
    font-size:12px;
}

/* SUBJECT */

.subject{
    height:220px;
    border-bottom:1px solid #000;
    position:relative;
    font-family: arial;
}

.subject-content{
    height:100%;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    align-items:center;
    padding:70px 15px 20px;
}

.subject-content h3{
    font-size:14px;
    margin:0;
    width:95%;
    text-align:center;
    line-height:1.3;
    word-wrap:break-word;
    overflow-wrap:break-word;
}

.subject-line{
    width:75%;
    border-bottom:2px solid #000;
    margin:8px auto;
}

.subject-label{
    position:absolute;
    left:3px;
    top:2px;
    font-size: 12px;
    font-weight:bold;
}

.actions{
    display:flex;
    justify-content:center;
    gap:80px;
    flex-shrink:0;
    margin-top:auto;
    font-size: 12px;
}

.action{
    display:flex;
    align-items:center;
    gap:10px;
}

/* REMARKS */

.remarks{
    height:130px;
    border-bottom:1px solid #000;
    position:relative;
    font-family: arial;
}

.remarks-title{
    position:relative;
    left:5px;
    font-weight:bold;
    font-size:12px;
}

.remark-line{
    width:70%;
    border-bottom:1px solid #999;
    margin:16px auto 0;
}

.signatory{
    text-align:center;
    margin-top:30px;
    font-size:16px;
    font-weight:bold;
    text-decoration:underline;

}

.date{
    position:absolute;
    right:10px;
    bottom:8px;
    font-size:12px;
}

/* LOG TABLE */

.log{
    height:60px;
}

.log table{
    width:100%;
    border-collapse:collapse;
}

.log td{
    border:1px solid #000;
    height:40px;
    font-size:8px;
    vertical-align:top;
    padding:3px;
}

/* FOOTER */

.footer{
    height:160px;
    position:relative;
}

.footer-line{
    width:76%;
    border-bottom:1px solid #999;
    margin:22px auto;
}

.slogan{
    position:absolute;
    bottom:50px;
    width:100%;
    text-align:center;
    font-size:28px;
    font-weight:900;
    color:#0d24ff;
    font-family:arial;
}

.recipient-name{
    font-size:12px;
    font-weight:bold;
    line-height:1.2;
}

.recipient-position{
    font-size:10px;
    font-style:italic;
    color:#444;
    margin-top:2px;
    line-height:1.1;
}

.person{
    display:flex;
    align-items:flex-start;
    margin-bottom:14px;
}

.box{
    width:25px;
    height:25px;
    border:1px solid #000;
    margin-right:8px;
    margin-top:2px;
    flex-shrink:0;
}
</style>
</head>

<body>

<div class="sheet">

<div class="form">

    <div class="header">

        <div class="top-left">
            DO NOT DETACH<br>
            Always place on top of documents
        </div>

        <div class="top-right">
            TESDA-QP-02-F02<br>
            Rev. No. 00 - 01/15/2021
        </div>

        <div class="office">
            Originating Office:
            <strong><?= $from ?></strong>
        </div>

        <div class="control">
            Control No.:
            <strong><?= $control_no ?></strong><br>

            Date and Time Received:
            <strong><?= $received ?></strong>
        </div>

    </div>

<div class="to-section">

        <div class="to-label">TO:</div>

        <div class="vertical">
            <div class="vertical-title">
                TRAIL SHEET
            </div>

            <div class="vertical-sub">
                Track, Route, Act Immediately and Look-Up
            </div>
        </div>

<?php
        // Initialize arrays for the 3 columns
        $technical = [];
        $finance = [];
        $management = []; // Holds your TTI unit users

        // 1. Fetch Users from tbl_users[cite: 1]
        $user_sql = "SELECT user_Fname, user_Lname, user_position, user_unit FROM tbl_users";
        $user_result = mysqli_query($conn, $user_sql);[cite: 1]

        if ($user_result && mysqli_num_rows($user_result) > 0) {[cite: 1]
            while ($user_row = mysqli_fetch_assoc($user_result)) {[cite: 1]
                
                // Combine First Name and Last Name safely
                $fullName = trim(($user_row['user_Fname'] ?? '') . ' ' . ($user_row['user_Lname'] ?? ''));
                if (empty($fullName)) {
                    continue; // Skip if user has no name
                }

                $position = $user_row['user_position'] ?? '';
                $pos_lower = strtolower($position);

                // Define Hierarchy Weights (Lower number = Higher up on the sheet)
                // Adjust these keywords to match your exact position titles!
                if (strpos($pos_lower, 'administrator') !== false || strpos($pos_lower, 'oic') !== false || strpos($pos_lower, 'chief') !== false) {
                    $hierarchy = 1; // Top priority (e.g., PTC/RTC/LIT Administrators)
                } elseif (strpos($pos_lower, 'analyst') !== false || strpos($pos_lower, 'officer') !== false) {
                    $hierarchy = 2; // Mid-level priority
                } else {
                    $hierarchy = 3; // Default rank (staff, drivers, others)
                }

                $userData = [
                    'name' => $fullName,
                    'position' => $position,
                    'hierarchy' => $hierarchy
                ];

                // Normalize the unit text to lowercase
                $unit = strtolower($user_row['user_unit'] ?? '');

                // 2. Classify users based on Technical, Admin, and TTI
                if (strpos($unit, 'tech') !== false) {
                    $technical[] = $userData;
                } elseif (strpos($unit, 'adm') !== false || strpos($unit, 'fin') !== false) {
                    $finance[] = $userData;
                } elseif (strpos($unit, 'tti') !== false) {
                    $management[] = $userData;
                }
            }
        }

        // 3. Custom sorting function to sort by Hierarchy weight first, then by Last Name alphabetically
        $hierarchySort = function($a, $b) {
            if ($a['hierarchy'] === $b['hierarchy']) {
                // If they have the same position rank, sort alphabetically by name
                return strcmp($a['name'], $b['name']);
            }
            // Otherwise, sort by hierarchy weight ascending (1 comes before 3)
            return ($a['hierarchy'] < $b['hierarchy']) ? -1 : 1;
        };

        // Sort each array using the hierarchy rule
        usort($technical, $hierarchySort);
        usort($finance, $hierarchySort);
        usort($management, $hierarchySort);

        // 4. Finally, append "Others" to the bottom of Technical and Finance columns[cite: 1]
        $technical[] = ['name' => 'Others', 'position' => ''];[cite: 1]
        $finance[] = ['name' => 'Others', 'position' => ''];[cite: 1]
        ?>
<div class="recipients">

    <div class="col">
        <div class="col-title">
            <div class="box-title"></div>
            Technical Unit
        </div>

        <?php foreach($technical as $p): ?>
        <div class="person">
            <div class="box"></div>
            <div class="name">
                <div class="recipient-name"><?= htmlspecialchars($p['name']); ?></div>
                <?php if(!empty($p['position'])): ?>
                <div class="recipient-position"><?= htmlspecialchars($p['position']); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="col">
        <div class="col-title">
            <div class="box-title"></div>
            Finance & Admin.<br>
            Services Unit
        </div>

        <?php foreach($finance as $p): ?>
        <div class="person">
            <div class="box"></div>
            <div class="name">
                <div class="recipient-name"><?= htmlspecialchars($p['name']); ?></div>
                <?php if(!empty($p['position'])): ?>
                <div class="recipient-position"><?= htmlspecialchars($p['position']); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="col">
        <div class="col-title">
            <br><br><br>
        </div>

        <?php foreach($management as $p): ?>
        <div class="person">
            <div class="box"></div>
            <div class="name">
                <div class="recipient-name"><?= htmlspecialchars($p['name']); ?></div>
                <?php if(!empty($p['position'])): ?>
                <div class="recipient-position"><?= htmlspecialchars($p['position']); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>

    </div>

    </div>

    <div class="subject">

        <div class="subject-label">SUBJECT:</div>

        <div class="subject-content">

            <h3>
                <?= $subject ?>
            </h3>

            <div class="subject-line"></div>

            <div class="actions">

                <div class="action">
                    <div class="box-title"></div>
                    For Information / Guidance
                </div>

                <div class="action">
                    <div class="box-title"></div>
                    For Appropriate Action
                </div>

            </div>

        </div>

    </div>

    <div class="remarks">

        <div class="remarks-title">REMARKS:</div>

        <div class="remark-line"></div>
        <div class="remark-line"></div>

        <div class="signatory">
            GENARO RONALD C. IBAY
        </div>

        <div class="date">
            Date: ___________
        </div>

    </div>

    <div class="log">

        <table>

            <tr>
                <td width="6%">Date &<br>Time<br>Received</td>
                <td width="16%">Received By:</td>
                <td width="56%">Action Needed</td>
                <td width="22%">Remarks:</td>
            </tr>

        </table>

    </div>

    <div class="footer">

        <div class="footer-line"></div>
        <div class="footer-line"></div>
        <div class="footer-line"></div>
        <div class="footer-line"></div>
        <div class="slogan">
            Cagayan, Kaya Natin Yan!
        </div>

    </div>

</div>

</div>

</body>
</html>