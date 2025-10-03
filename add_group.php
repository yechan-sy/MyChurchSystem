<?php
include "db.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  mysqli_query($conn, "INSERT INTO attendance_group (name) VALUES ('$name')");
  header("Location: groups.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Group</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-4">
  <h2>Add Group</h2>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Group Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
    <a href="groups.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
