<?php
require_once 'config/database.php';

$result = mysqli_query($conn, "SHOW TABLES LIKE 'messages'");
if(mysqli_num_rows($result) > 0) {
    echo "Table 'messages' exists.";
} else {
    echo "Table 'messages' does not exist.";
}
?>
