<?php 
session_start();
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Users</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>


    <link rel="stylesheet" href="../css/side-bar.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<?php
$key = "hhdsfs1263z";
include "side/side-nav.php";
require "api/db.php";
$stmt = $pdo->query('SELECT * FROM events ORDER BY start DESC');
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="main-table">
    <h3 class="mb-3 heading-padding">All Schedule</h3>
    <div class="alert alert-warning" style="display:none;">Error message goes here.</div>
    <div class="alert alert-success" style="display:none;">Success message goes here.</div>
    <div class="table-responsive">
        <table id="eventsTable" class="table t1 table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Title</th>
                    <th scope="col">Start</th>
                    <th scope="col">End</th>
                    <th scope="col">Content</th>
                    <th scope="col">Category</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach($events as $event): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($event['title']) ?></td>
                    <td><?= htmlspecialchars($event['start']) ?></td>
                    <td><?= htmlspecialchars($event['end']) ?></td>
                    <td><?= htmlspecialchars($event['content']) ?></td>
                    <td><?= htmlspecialchars($event['category']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
  $(document).ready(function() {
      $('#eventsTable').DataTable({
          responsive: true
      });
  });

  var navList = document.getElementById('navList').children;
  navList.item(1).classList.add("active");
</script>

    
</body>
</html>

<?php 
} else {
  header("Location: ../admin-login.php");
  exit;
}
?>
