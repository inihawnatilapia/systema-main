<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['username'])) {
    header("Location: ../admin-login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Users</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/eonasdan-bootstrap-datetimepicker@4.17.47/build/css/bootstrap-datetimepicker.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="../css/side-bar.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    
    <?php
$key = "hhdsfs1263z";
include "inc/side-nav.php";
?>
    <div class="main-table">
        <h3 class="mb-3 heading-padding">All Schedule 
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-create">
                <i class="glyphicon glyphicon-plus"></i> Add New
            </button>
        </h3>
        <div class="alert alert-warning" style="display:none;">
            Error message goes here.
        </div>
        <div class="alert alert-success" style="display:none;">
            Success message goes here.
        </div>
        <?php
        require 'api/db.php';
        $stmt = $pdo->query('SELECT * FROM events ORDER BY start DESC');
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <div class="container-fluid px-4 mt-4">
            <table  id="eventsTable" class="table t1 table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Title</th>
                        <th scope="col">Start</th>
                        <th scope="col">End</th>
                        <th scope="col">Content</th>
                        <th scope="col">Category</th>
                        <th scope="col" class="text-center">Action</th>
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
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm btn-edit"
                                data-id="<?= htmlspecialchars($event['id']) ?>"
                                data-title="<?= htmlspecialchars($event['title']) ?>"
                                data-start="<?= htmlspecialchars($event['start']) ?>"
                                data-end="<?= htmlspecialchars($event['end']) ?>"
                                data-content="<?= htmlspecialchars($event['content']) ?>"
                                data-category="<?= htmlspecialchars($event['category']) ?>">
                                <i class="fa fa-pencil"></i> Edit
                            </button>
                            <button class="btn btn-danger btn-sm btn-delete"
                                data-id="<?= htmlspecialchars($event['id']) ?>">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div
      id="modal-create"
      class="modal fade"
      tabindex="-1"
      role="dialog"
      data-backdrop="static"
    >
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title">Create an event</h4>
          </div>
          <div class="modal-body">
            <form id="form-create" class="form">
              <input
                type="text"
                placeholder="From"
                class="start form-control dtp"
                required
              />
              <br />
              <input
                type="text"
                placeholder="To"
                class="end form-control dtp"
                required
              />
              <br />
              <input
                type="text"
                placeholder="Title"
                class="title form-control"
                required
              />
              <br />
              <textarea
                placeholder="Content"
                class="content form-control"
              ></textarea>
              <br />
              <input
                type="text"
                placeholder="Category"
                class="category form-control"
              />
              <br />
              <input type="hidden" class="event-id" name="id" />
              <button type="submit" class="btn btn-success">
                <i class="glyphicon glyphicon-plus"></i> Create
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script>
    var navList = document.getElementById('navList').children;
    navList.item(3).classList.add("active");
    </script>
    <script>
        
    </script>
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/eonasdan-bootstrap-datetimepicker@4.17.47/build/js/bootstrap-datetimepicker.min.js"></script>
    <script>
    $(function () {
      $('.dtp').datetimepicker({
        format: 'YYYY-MM-DD HH:mm:ss',
        showTodayButton: true,
        showClear: true,
        showClose: true
      });

      $('#form-create').on('submit', function (e) {
        e.preventDefault();
        var form = $(this);

        var startDate = form.find('.start').data("DateTimePicker").date();
        var endDate = form.find('.end').data("DateTimePicker").date();

        if (!startDate || !endDate) {
          alert('Please select valid start and end dates.');
          return;
        }

        var eventData = {
          start: startDate.format('YYYY-MM-DD HH:mm:ss'),
          end: endDate.format('YYYY-MM-DD HH:mm:ss'),
          title: form.find('.title').val(),
          content: form.find('.content').val().replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1<br>$2'),
          category: form.find('.category').val()
        };

        $.ajax({
          url: 'api/create_event.php',
          method: 'POST',
          data: eventData,
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              $('#modal-create').modal('hide');
              form[0].reset();
              location.reload(); 
            } else {
              alert('Error creating event');
            }
          },
          error: function () {
            alert('Failed to create event.');
          }
        });
      });

      
      $('.btn-delete').on('click', function () {
        if (!confirm('Are you sure you want to delete this event?')) return;
        var id = $(this).data('id');
        $.ajax({
          url: 'api/delete_event.php',
          method: 'POST',
          data: { id: id },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              location.reload();
            } else {
              alert('Error deleting event: ' + (response.error || 'Unknown error'));
            }
          },
          error: function () {
            alert('Failed to delete event.');
          }
        });
      });

      
      $('.btn-edit').on('click', function () {
        var btn = $(this);
        $('#modal-create .event-id').val(btn.data('id'));
        $('#modal-create .title').val(btn.data('title'));
        $('#modal-create .start').data("DateTimePicker").date(moment(btn.data('start')));
        $('#modal-create .end').data("DateTimePicker").date(moment(btn.data('end')));
        $('#modal-create .content').val(btn.data('content'));
        $('#modal-create .category').val(btn.data('category'));
        $('#modal-create').modal('show');
        $('#form-create button[type="submit"]').text('Update');
      });

      
      $('#form-create').off('submit').on('submit', function (e) {
        e.preventDefault();
        var form = $(this);
        var startDate = form.find('.start').data("DateTimePicker").date();
        var endDate = form.find('.end').data("DateTimePicker").date();
        if (!startDate || !endDate) {
          alert('Please select valid start and end dates.');
          return;
        }
        var eventData = {
          start: startDate.format('YYYY-MM-DD HH:mm:ss'),
          end: endDate.format('YYYY-MM-DD HH:mm:ss'),
          title: form.find('.title').val(),
          content: form.find('.content').val().replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1<br>$2'),
          category: form.find('.category').val()
        };
        var eventId = form.find('.event-id').val();
        var url = 'api/create_event.php';
        if (eventId) {
          eventData.id = eventId;
          url = 'api/update_event.php';
        }
        $.ajax({
          url: url,
          method: 'POST',
          data: eventData,
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              $('#modal-create').modal('hide');
              form[0].reset();
              location.reload();
            } else {
              alert('Error saving event');
            }
          },
          error: function () {
            alert('Failed to save event.');
          }
        });
      });

      
      $('#modal-create').on('hidden.bs.modal', function () {
        $('#form-create')[0].reset();
        $('#form-create .event-id').val('');
        $('#form-create button[type="submit"]').text('Create');
        $('.dtp').each(function() {
          $(this).data("DateTimePicker").clear();
        });
      });
    });
    </script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
          $('#eventsTable').DataTable({
      "order": [[ 2, "desc" ]], // Sort by "Start" column by default
      "columnDefs": [
        { "orderable": false, "targets": 6 } // Disable sort on "Action" column
      ]
    });
    </script>

</body>
</html>



