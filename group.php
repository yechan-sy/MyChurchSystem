<?php
include "db.php";
$groups = mysqli_query($conn, "SELECT * FROM attendance_group ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Groups</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-4">
  <h2>Groups <a href="add_group.php" class="btn btn-success btn-sm">+ Add Group</a></h2>
  <table class="table table-bordered mt-3">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Actions</th>
    </tr>
    <?php while($g = mysqli_fetch_assoc($groups)) { ?>
      <tr>
        <td><?= $g['id'] ?></td>
        <td><?= htmlspecialchars($g['name']) ?></td>
        <td>
          <a href="edit_group.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="delete_group.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Delete this group?')">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>
