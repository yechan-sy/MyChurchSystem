<?php
include "db.php";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
    $gender   = mysqli_real_escape_string($conn, $_POST['gender']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $contact  = mysqli_real_escape_string($conn, $_POST['contact']);
    $ministry = mysqli_real_escape_string($conn, $_POST['ministry']);
    $group_id = intval($_POST['group_id']);

    if ($fullname == "") {
        $error = "Full name is required.";
    } else {
        $sql = "INSERT INTO members (fullname, birthday, gender, address, contact, ministry, group_id) 
                VALUES ('$fullname','$birthday','$gender','$address','$contact','$ministry',$group_id)";
        mysqli_query($conn, $sql);
        header("Location: index.php");
        exit;
    }
}

$groups = mysqli_query($conn, "SELECT * FROM attendance_group ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Member</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-4">
  <div class="card p-4 shadow-sm">
    <h2 class="mb-3">Add Member</h2>
    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="fullname" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Birthday</label>
        <input type="date" name="birthday" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select">
          <option value="">-- Select Gender --</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Contact</label>
        <input type="text" name="contact" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Ministry</label>
        <input type="text" name="ministry" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Group</label>
        <select name="group_id" class="form-select">
          <option value="">-- Select Group --</option>
          <?php while($g = mysqli_fetch_assoc($groups)) { ?>
            <option value="<?= $g['id']; ?>"><?= htmlspecialchars($g['name']); ?></option>
          <?php } ?>
        </select>
      </div>
      <button class="btn btn-success">Save</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>
