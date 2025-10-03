<?php
include "db.php";
$groups = mysqli_query($conn, "SELECT * FROM attendance_group ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Groups</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-4">
  <h2>Manage Groups</h2>
  <?php while($g = mysqli_fetch_assoc($groups)) { ?>
    <div class="card mb-3">
      <div class="card-header bg-dark text-white d-flex justify-content-between">
        <span><?= htmlspecialchars($g['name']) ?></span>
        <a href="add_member_group.php?group_id=<?= $g['id'] ?>" class="btn btn-sm btn-light">+ Add Member</a>
      </div>
      <div class="card-body">
        <?php
          $gid = $g['id'];
          $members = mysqli_query($conn, "SELECT * FROM members WHERE group_id=$gid");
          if (mysqli_num_rows($members) > 0) {
        ?>
          <ul class="list-group">
            <?php while($m = mysqli_fetch_assoc($members)) { ?>
              <li class="list-group-item d-flex justify-content-between">
                <?= htmlspecialchars($m['fullname']) ?>
                <a href="remove_member.php?id=<?= $m['id'] ?>&group_id=<?= $gid ?>" class="btn btn-sm btn-danger">Remove</a>
              </li>
            <?php } ?>
          </ul>
        <?php } else { ?>
          <p class="text-muted">No members in this group yet.</p>
        <?php } ?>
      </div>
    </div>
  <?php } ?>
</div>
</body>
</html>
