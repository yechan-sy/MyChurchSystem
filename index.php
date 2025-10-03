<?php
include "db.php";
$members = mysqli_query($conn, "SELECT m.*, g.name AS group_name 
                                FROM members m 
                                LEFT JOIN attendance_group g ON m.group_id = g.id
                                ORDER BY m.fullname");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Members List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-4">
  <h2>Church Members</h2>
  <a href="add.php" class="btn btn-success mb-3">+ Add Member</a>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Birthday</th>
        <th>Gender</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Ministry</th>
        <th>Group</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($members)) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['fullname']) ?></td>
        <td><?= $row['birthday'] ?></td>
        <td><?= $row['gender'] ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td><?= htmlspecialchars($row['contact']) ?></td>
        <td><?= htmlspecialchars($row['ministry']) ?></td>
        <td><?= $row['group_name'] ?: '-' ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>

          <!-- Trigger Delete Modal -->
          <button type="button" class="btn btn-sm btn-danger" 
                  data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id'] ?>">
            Delete
          </button>
        </td>
      </tr>

      <!-- Delete Confirmation Modal -->
      <div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header bg-danger text-white">
              <h5 class="modal-title">Confirm Delete</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              Are you sure you want to delete 
              <strong><?= htmlspecialchars($row['fullname']); ?></strong>?
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger">Yes, Delete</a>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
