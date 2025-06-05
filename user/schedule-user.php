<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Users</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
    <link rel="stylesheet" href="../css/side-bar.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<?php
session_start();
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
        <table class="table t1 table-bordered table-hover align-middle">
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
    var navList = document.getElementById('navList').children;
    navList.item(1).classList.add("active");
</script>
</body>
</html>



