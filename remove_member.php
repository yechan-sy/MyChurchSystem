<?php
include "db.php";
$id = intval($_GET['id']);
mysqli_query($conn, "UPDATE members SET group_id=NULL WHERE id=$id");
header("Location: manage_group.php");
exit;
?>
