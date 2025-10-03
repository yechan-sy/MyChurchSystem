<?php
include "db.php";
$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM members WHERE id=$id");
header("Location: index.php");
exit;
?>
