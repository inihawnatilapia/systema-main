<?php 
session_start();

if (isset($_SESSION['admin_id']) && isset($_SESSION['username'])) {
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Users</title>
  <link 
    rel="stylesheet" 
    href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"
  />
  <link 
    rel="stylesheet" 
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
  />
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css"
    rel="stylesheet"
  />
  <link 
    rel="stylesheet" 
    href="https://cdn.jsdelivr.net/npm/eonasdan-bootstrap-datetimepicker@4.17.47/build/css/bootstrap-datetimepicker.min.css"
  />
  <script 
    src="https://code.jquery.com/jquery-3.3.1.min.js">
  </script>

  <script 
    src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js">
  </script>

  <script 
    src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.1/moment.min.js">
  </script>

  <script
    src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"
  ></script>

  <script 
    src="https://cdn.jsdelivr.net/npm/eonasdan-bootstrap-datetimepicker@4.17.47/build/js/bootstrap-datetimepicker.min.js">
  </script>

  <link rel="stylesheet" href="../css/side-bar.css" />
  <link rel="stylesheet" href="../css/style.css" />


  <style>

    #calendar {
      max-width: 1080px;
      margin: 0 auto;
    }
  </style>
</head>
<body>
<?php 
  $key = "hhdsfs1263z";
  include "inc/side-nav.php"; 
  include_once("../db_conn.php");
?>

<div class="container-fluid">
  <div class="row">
    <div class="col-xs-12">
      <h1>Calendar <small></small></h1>
    </div>
  </div>

  <div class="row">
    <div class="col-xs-12">
      <button
        type="button"
        class="btn btn-primary"
        data-toggle="modal"
        data-target="#modal-create"
      >
        <i class="glyphicon glyphicon-plus"></i> Create an event
      </button>
      <hr class="featurette-divider" />
    </div>
  </div>

  <div class="row">
    <div class="col-xs-12">
      <div id="calendar"></div>
    </div>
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
          <button type="submit" class="btn btn-success">
            <i class="glyphicon glyphicon-plus"></i> Create
          </button>
        </form>
      </div>
    </div>
  </div>
</div>


<div
  id="modal-update"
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
        <h4 class="modal-title">Update an event</h4>
      </div>
      <div class="modal-body">
        <form id="form-update" class="form">
          <input type="hidden" class="_id" />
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
          <button type="submit" class="btn btn-warning">
            <i class="glyphicon glyphicon-pencil"></i> Update
          </button>
          <button
            type="button"
            class="btn btn-danger pull-right delete"
          >
            <i class="glyphicon glyphicon-trash"></i> Delete
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
$(function () {
  $('.dtp').datetimepicker({
    format: 'YYYY-MM-DD HH:mm:ss',
    showTodayButton: true,
    showClear: true,
    showClose: true
  });

  $('#calendar').fullCalendar({
    header: {
      left: 'prev,next today',
      center: 'title',
      right: 'month,agendaWeek,agendaDay'
    },
    defaultView: 'month',
    editable: false,
    eventLimit: true,
    events: function (start, end, timezone, callback) {
      $.ajax({
        url: 'api/get_events.php',
        dataType: 'json',
        data: {
          start: start.format(),
          end: end.format()
        },
        success: function (events) {
       
          var fcEvents = events.map(function(evt) {
            return {
              id: evt._id || evt.id,
              title: evt.title,
              start: evt.start,
              end: evt.end,
              description: evt.content,
              category: evt.category
            };
          });
          callback(fcEvents);
        },
        error: function () {
          alert('Failed to load events.');
        }
      });
    },
    eventClick: function(event) {
      var form = $('#form-update');
      form.find('._id').val(event.id);
      form.find('.start').data('DateTimePicker').date(moment(event.start));
      form.find('.end').data('DateTimePicker').date(event.end ? moment(event.end) : null);
      form.find('.title').val(event.title);
      form.find('.content').val(event.description ? event.description.replace(/<br>/g, "\n") : '');
      form.find('.category').val(event.category);
      $('#modal-update').modal('show');
    }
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
          eventData.id = response.id;
          $('#calendar').fullCalendar('renderEvent', {
            id: eventData.id,
            title: eventData.title,
            start: eventData.start,
            end: eventData.end,
            description: eventData.content,
            category: eventData.category
          }, true);

          $('#modal-create').modal('hide');
          form[0].reset();
        } else {
          alert('Error creating event');
        }
      },
      error: function () {
        alert('Failed to create event.');
      }
    });
  });

  $('#form-update').on('submit', function (e) {
    e.preventDefault();
    var form = $(this);

    var startDate = form.find('.start').data("DateTimePicker").date();
    var endDate = form.find('.end').data("DateTimePicker").date();

    if (!startDate || !endDate) {
      alert('Please select valid start and end dates.');
      return;
    }

    var eventData = {
      id: form.find('._id').val(),
      start: startDate.format('YYYY-MM-DD HH:mm:ss'),
      end: endDate.format('YYYY-MM-DD HH:mm:ss'),
      title: form.find('.title').val(),
      content: form.find('.content').val().replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1<br>$2'),
      category: form.find('.category').val()
    };

    $.ajax({
      url: 'api/update_event.php',
      method: 'POST',
      data: eventData,
      dataType: 'json',
      success: function (response) {
        if (response.success) {

          var event = $('#calendar').fullCalendar('clientEvents', eventData.id)[0];
          if (event) {
            event.title = eventData.title;
            event.start = eventData.start;
            event.end = eventData.end;
            event.description = eventData.content;
            event.category = eventData.category;
            $('#calendar').fullCalendar('updateEvent', event);
          }
          $('#modal-update').modal('hide');
        } else {
          alert('Error updating event');
        }
      },
      error: function () {
        alert('Failed to update event.');
      }
    });
  });

  $('#form-update .delete').on('click', function () {
    if (!confirm('Are you sure you want to delete this event?')) return;

    var id = $('#form-update').find('._id').val();
    $.ajax({
      url: 'api/delete_event.php',
      method: 'POST',
      data: { id: id },
      dataType: 'json',
      success: function (response) {
        if (response.success) {
          $('#calendar').fullCalendar('removeEvents', id);
          $('#modal-update').modal('hide');
        } else {
          alert('Error deleting event');
        }
      },
      error: function () {
        alert('Failed to delete event.');
      }
    });
  });
});
</script>
	 <script>
	 	var navList = document.getElementById('navList').children;
	 	navList.item(3).classList.add("active");
	 </script>
</body>
</html>

<?php
} else {
  header("Location: ../index.php");
  exit();
}
?>
