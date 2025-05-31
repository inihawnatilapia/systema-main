<?php 
session_start();
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Users</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/moment@2.22.1/min/moment-with-locales.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../css/side-bar.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<style>
  #calendar {
    max-width: 70%;
    margin: 20px auto;
    padding: 10px;
  }
</style>
<body>
  <?php 
    include "./side/side-nav.php";
    include_once("../db_conn.php");
  ?>
  <div class="container-fluid">
    <div class="row">
      <div class="col-xs-12">
        <h1>Calendar</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-xs-12">
        <div id="calendar"></div>
      </div>
    </div>
  </div>
  <div id="eventModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 10px;">
      <div class="modal-header bg-dark text-white">
        <h4 class="modal-title" id="modalTitle"></h4>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">

        <div class="form-group">
          <label><strong>Start Time</strong></label>
          <input type="text" id="modalStart" class="form-control" readonly />
        </div>

        <div class="form-group">
          <label><strong>End Time</strong></label>
          <input type="text" id="modalEnd" class="form-control" readonly />
        </div>

        <div class="form-group">
          <label><strong>Description</strong></label>
          <textarea id="modalDescription" class="form-control" rows="4" readonly></textarea>
        </div>

      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

  <script>
  $(document).ready(function () {
    $('#calendar').fullCalendar({
      header: {
        left: 'prev,next today',
        center: 'title',
        right: 'month,agendaWeek,agendaDay'
      },
      editable: false,
      eventLimit: true,
      events: {
        url: 'api/get_events.php',
        type: 'GET',
        error: function() {
          alert('Failed to load events.');
        }
      },
      eventClick: function(event) {
  if (event) {
    $('#modalTitle').text(event.title || 'Event Details');
    $('#modalStart').val(moment(event.start).format('MMM D YYYY hh:mm A'));
    $('#modalEnd').val(moment(event.end).format('MMM D YYYY hh:mm A'));
    $('#modalDescription').val(event.description || 'No description');
    $('#eventModal').modal();
  }
}
    });
  });
  </script>

  <script>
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
