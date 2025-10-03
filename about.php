<!DOCTYPE html>
<html>
<head>
  <title>About</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .about-card {
      border-radius: 15px;
      background: white;
      padding: 30px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .about-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    .feature-icon {
      font-size: 2rem;
      color: #0d6efd;
    }
  </style>
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="about-card text-center">
        <h2 class="mb-4 text-primary"><i class="bi bi-people-fill"></i> About This System</h2>
        <p class="lead">This <strong>Church Management System</strong> is designed to make church administration easier, faster, and more organized.</p>
        
        <div class="row mt-4">
          <div class="col-md-4 mb-3">
            <div class="p-3 border rounded bg-light">
              <i class="bi bi-person-lines-fill feature-icon"></i>
              <h5 class="mt-2">Manage Members</h5>
              <p class="small">Easily add, edit, and organize church member details.</p>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="p-3 border rounded bg-light">
              <i class="bi bi-people feature-icon"></i>
              <h5 class="mt-2">Attendance Groups</h5>
              <p class="small">Create groups and assign members for events or services.</p>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="p-3 border rounded bg-light">
              <i class="bi bi-calendar-check feature-icon"></i>
              <h5 class="mt-2">Track Attendance</h5>
              <p class="small">Record and monitor attendance for better participation tracking.</p>
            </div>
          </div>
        </div>

        <hr class="my-4">
        <p class="fw-bold">Made with ❤️ by Dhaniel Gwapo</p>
      </div>
    </div>
  </div>
</div>
</body>
</html>
