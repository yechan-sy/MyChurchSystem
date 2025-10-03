<?php
include "db.php";
$id = intval($_GET['id']);
$group = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM attendance_group WHERE id=$id"));
if (!$group) die("Group not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  mysqli_query($conn, "UPDATE attendance_group SET name='$name' WHERE id=$id");
  header("Location: groups.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Group</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-4">
  <h2>Edit Group</h2>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Group Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($group['name']) ?>" required>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="groups.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
