<?php
include "db.php";

$group_id = $_GET['group_id'];

// Get group name
$group = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM attendance_group WHERE id=$group_id"));

// Pag-save ng mga napiling members
if (isset($_POST['save'])) {
    if (!empty($_POST['members'])) {
        foreach ($_POST['members'] as $member_id) {
            mysqli_query($conn, "UPDATE members SET group_id=$group_id WHERE id=$member_id");
        }
        echo "<div class='alert alert-success'>Members added to group successfully!</div>";
    } else {
        echo "<div class='alert alert-warning'>No members selected.</div>";
    }
}

// Kunin lahat ng members na wala pang group
$members = mysqli_query($conn, "SELECT * FROM members WHERE group_id IS NULL");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Member to Group</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-4">
  <h2>Add Members to <?= htmlspecialchars($group['name']); ?></h2>

  <form method="POST">
    <div class="mb-3">
      <?php if (mysqli_num_rows($members) > 0) { ?>
        <ul class="list-group">
          <?php while ($m = mysqli_fetch_assoc($members)) { ?>
            <li class="list-group-item">
              <input type="checkbox" name="members[]" value="<?= $m['id'] ?>">
              <?= htmlspecialchars($m['fullname']); ?> - <?= htmlspecialchars($m['contact']); ?>
            </li>
          <?php } ?>
        </ul>
      <?php } else { ?>
        <p class="text-muted">All members are already assigned to groups.</p>
      <?php } ?>
    </div>
    <button type="submit" name="save" class="btn btn-primary">Save Selected</button>
  </form>
</div>
</body>
</html>
