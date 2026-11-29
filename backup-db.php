<?php
// Secure the script with a secret token in the URL (e.g., backup-db.php?token=YOUR_SECRET_KEY)
$secret_token = "myB@ckupS3cr3tkey";
if (!isset($_GET['token']) || $_GET['token'] !== $secret_token) {
    header("HTTP/1.0 403 Forbidden");
    exit("Access Denied");
}

// Database configuration (get these from your InfinityFree control panel / VistaPanel)
$db_host = 'sql206.infinityfree.com'; // Your MySQL hostname
$db_user = 'if0_40212448';     // Your MySQL username
$db_pass = 'T3sd4C4gay4n';        // Your MySQL password
$db_name = 'if0_40212448_dbts';  // Your database name


// Connect and export
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$tables = [];
$result = $mysqli->query("SHOW TABLES");
while ($row = $result->fetch_row()) {
    $tables[] = $row[0];
}

$sql_script = "";
foreach ($tables as $table) {
    $result = $mysqli->query("SELECT * FROM `$table`");
    $num_fields = $result->field_count;
    
    $sql_script .= "DROP TABLE IF EXISTS `$table`;";
    $row2 = $mysqli->query("SHOW CREATE TABLE `$table`")->fetch_row();
    $sql_script .= "\n\n" . $row2[1] . ";\n\n";

    while ($row = $result->fetch_row()) {
        $sql_script .= "INSERT INTO `$table` VALUES(";
        for ($j = 0; $j < $num_fields; $j++) {
            $row[$j] = $mysqli->real_escape_string($row[$j]);
            $sql_script .= '"' . $row[$j] . '"';
            if ($j < ($num_fields - 1)) {
                $sql_script .= ',';
            }
        }
        $sql_script .= ");\n";
    }
    $sql_script .= "\n\n";
}

// Save the file locally on the server
$backup_file_name = 'db_backup_' . date('Y-m-d_H-i-s') . '.sql';
$save_path = __DIR__ . '/backups/' . $backup_file_name;

// Ensure backups directory exists
if (!file_exists(__DIR__ . '/backups')) {
    mkdir(__DIR__ . '/backups', 0755, true);
}

file_put_contents($save_path, $sql_script);

echo "Database backup successfully created: " . $backup_file_name;
?>