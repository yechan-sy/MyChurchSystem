<?php
include "db.php";
$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM attendance_group WHERE id=$id");
header("Location: groups.php");
exit;
?>
