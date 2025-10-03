<?php
include "db.php";
include "navbar.php";

// Fetch distinct group + date combinations
$result = mysqli_query($conn, "
  SELECT g.name AS group_name, a.date, a.group_id
  FROM attendance a
  JOIN attendance_group g ON a.group_id = g.id
  GROUP BY a.group_id, a.date
  ORDER BY a.date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Attendance History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card shadow-sm p-4">
    <h2 class="text-center text-primary mb-4">📊 Attendance History</h2>

    <?php if(mysqli_num_rows($result) == 0): ?>
      <div class="alert alert-info">No attendance records yet.</div>
    <?php else: ?>
      <?php while($row = mysqli_fetch_assoc($result)): ?>
        <?php
        $gid = $row['group_id'];
        $date = $row['date'];

        // Count per status
        $count_q = mysqli_query($conn, "
          SELECT status, COUNT(*) AS total
          FROM attendance
          WHERE group_id = $gid AND date = '$date'
          GROUP BY status
        ");

        $counts = ["Present"=>0,"Late"=>0,"Excused"=>0,"Absent"=>0];
        while($c = mysqli_fetch_assoc($count_q)) {
          $counts[$c['status']] = $c['total'];
        }

        // Get members with status
        $members_q = mysqli_query($conn, "
          SELECT m.fullname, a.status 
          FROM attendance a
          JOIN members m ON a.member_id = m.id
          WHERE a.group_id = $gid AND a.date = '$date'
          ORDER BY m.fullname
        ");
        ?>
        <div class="card mb-4">
          <div class="card-header bg-dark text-white d-flex justify-content-between">
            <span><?= htmlspecialchars($row['group_name']) ?> — <?= htmlspecialchars($date) ?></span>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <span class="badge bg-success">Present: <?= $counts['Present'] ?></span>
              <span class="badge bg-warning text-dark">Late: <?= $counts['Late'] ?></span>
              <span class="badge bg-info text-dark">Excused: <?= $counts['Excused'] ?></span>
              <span class="badge bg-danger">Absent: <?= $counts['Absent'] ?></span>
            </div>

            <table class="table table-bordered table-sm">
              <thead class="table-secondary">
                <tr>
                  <th>Member Name</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php while($m = mysqli_fetch_assoc($members_q)): ?>
                  <tr>
                    <td><?= htmlspecialchars($m['fullname']) ?></td>
                    <td>
                      <?php
                        $s = $m['status'];
                        $badge = "secondary";
                        if ($s=="Present") $badge="success";
                        if ($s=="Late") $badge="warning text-dark";
                        if ($s=="Excused") $badge="info text-dark";
                        if ($s=="Absent") $badge="danger";
                      ?>
                      <span class="badge bg-<?= $badge ?>"><?= $s ?></span>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
