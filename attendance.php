<?php
include "db.php";   // DB connection
include "navbar.php"; // optional: include navbar at top

// --- Handle POST (save attendance) ---
$alert = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['group_id'])) {
    $group_id = intval($_POST['group_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date'] ?? '');

    if (empty($group_id) || empty($date)) {
        $alert = "<div class='alert alert-danger'>Please select a group and date.</div>";
    } else {
        // delete existing attendance for that group and date to avoid duplicates
        mysqli_query($conn, "DELETE FROM attendance WHERE group_id = $group_id AND date = '$date'");

        // Insert new attendance rows sent via attendance[member_id] => status
        if (!empty($_POST['attendance']) && is_array($_POST['attendance'])) {
            foreach ($_POST['attendance'] as $member_id => $status) {
                $mid = intval($member_id);
                $allowed = ['Present', 'Absent', 'Late', 'Excused'];
$status_safe = in_array($status, $allowed) ? $status : 'Absent';

                $ins = "INSERT INTO attendance (member_id, group_id, date, status) VALUES ($mid, $group_id, '$date', '$status_safe')";
                mysqli_query($conn, $ins);
            }
        }

        $alert = "<div class='alert alert-success'>✅ Attendance saved for the selected group and date.</div>";
    }
}

// --- Fetch groups for dropdown ---
$groups_result = mysqli_query($conn, "SELECT * FROM attendance_group ORDER BY name");

// If user selected a group via GET (or after POST we can keep showing selected)
$selected_group = isset($_GET['group_id']) ? intval($_GET['group_id']) : (isset($_POST['group_id']) ? intval($_POST['group_id']) : 0);
// Pre-fill date: prefer GET date, then POST date, then today
$selected_date = isset($_GET['date']) ? $_GET['date'] : (isset($_POST['date']) ? $_POST['date'] : date('Y-m-d'));
?>
<!DOCTYPE html>
<html>
<head>
  <title>Attendance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm p-4">
    <h2 class="text-center text-success mb-3">🗓 Attendance Module</h2>

    <!-- Alert -->
    <?php if(!empty($alert)) echo $alert; ?>

    <!-- Group selector (GET) -->
    <form method="GET" class="row g-2 align-items-end mb-4">
      <div class="col-md-6">
        <label class="form-label">Select Attendance Group</label>
        <select name="group_id" class="form-select" onchange="this.form.submit()">
          <option value="">-- Select Group --</option>
          <?php
          // rewind groups_result pointer if needed
          mysqli_data_seek($groups_result, 0);
          while ($g = mysqli_fetch_assoc($groups_result)) {
            $sel = ($selected_group == $g['id']) ? "selected" : "";
            echo "<option value='".$g['id']."' $sel>".htmlspecialchars($g['name'])."</option>";
          }
          ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($selected_date); ?>">
      </div>

      <div class="col-md-2 d-grid">
        <button class="btn btn-primary">Show</button>
      </div>
    </form>

    <?php
    if (empty($selected_group)) {
        echo "<div class='alert alert-info'>Please select a group to record attendance.</div>";
    } else {
        // Fetch selected group info
        $gq = mysqli_query($conn, "SELECT * FROM attendance_group WHERE id = $selected_group");
        $group_info = mysqli_fetch_assoc($gq);
        if (!$group_info) {
            echo "<div class='alert alert-warning'>Selected group not found.</div>";
        } else {
            // Fetch members in this group (members.group_id)
            $members_q = mysqli_query($conn, "SELECT * FROM members WHERE group_id = $selected_group ORDER BY fullname");
            if (mysqli_num_rows($members_q) == 0) {
                echo "<div class='alert alert-warning'>No members found for <strong>".htmlspecialchars($group_info['name'])."</strong>. Add members or assign group first.</div>";
            } else {
                // Show attendance form for the selected group
                ?>
                <div class="mb-3">
                  <h5>Group: <span class="badge bg-secondary"><?= htmlspecialchars($group_info['name']); ?></span></h5>
                </div>

                <form method="POST" action="">
                  <input type="hidden" name="group_id" value="<?= $selected_group; ?>">
                  <div class="mb-3">
                    <label class="form-label fw-bold">Date</label>
                    <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($selected_date); ?>" required>
                  </div>

                  <table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Member Name</th>
      <th class="text-center">Present</th>
      <th class="text-center">Late</th>
      <th class="text-center">Excused</th>
      <th class="text-center">Absent</th>
    </tr>
  </thead>
  <tbody>
    <?php
    // load existing attendance
    $existing = [];
    $safe_date = mysqli_real_escape_string($conn, $selected_date);
    $res_exist = mysqli_query($conn, "SELECT member_id, status FROM attendance WHERE group_id = $selected_group AND date = '$safe_date'");
    while ($er = mysqli_fetch_assoc($res_exist)) {
        $existing[intval($er['member_id'])] = $er['status'];
    }

    while ($m = mysqli_fetch_assoc($members_q)) {
        $mid = $m['id'];
        $current = isset($existing[$mid]) ? $existing[$mid] : '';
        ?>
        <tr>
          <td><?= htmlspecialchars($m['fullname']); ?></td>
          <td class="text-center">
            <input type="radio" name="attendance[<?= $mid; ?>]" value="Present" <?= ($current === 'Present') ? 'checked' : ''; ?> required>
          </td>
          <td class="text-center">
            <input type="radio" name="attendance[<?= $mid; ?>]" value="Late" <?= ($current === 'Late') ? 'checked' : ''; ?>>
          </td>
          <td class="text-center">
            <input type="radio" name="attendance[<?= $mid; ?>]" value="Excused" <?= ($current === 'Excused') ? 'checked' : ''; ?>>
          </td>
          <td class="text-center">
            <input type="radio" name="attendance[<?= $mid; ?>]" value="Absent" <?= ($current === 'Absent') ? 'checked' : ''; ?>>
          </td>
        </tr>
        <?php
    }
    ?>
  </tbody>
</table>


                  <div class="d-flex justify-content-between">
                    <a href="manage_group.php" class="btn btn-outline-secondary">Manage Groups</a>
                    <button type="submit" class="btn btn-success">Save Attendance</button>
                  </div>
                </form>
                <?php
            } // end members found
        } // end group found
    } // end selected group else
    ?>

  </div> <!-- card -->
</div> <!-- container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
