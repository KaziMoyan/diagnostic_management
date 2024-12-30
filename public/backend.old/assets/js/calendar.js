(function($) {
  'use strict';
  $(function() {
    if ($('#calendar').length) {
      $('#calendar').fullCalendar({
        header: {
          left: 'prev,next today',
          center: 'title',
          right: 'month,basicWeek,basicDay'
        },
        defaultDate: Date.now(),
        navLinks: true,
        editable: true,
        eventLimit: true,
        events: generateDummyEvents(10),
        eventClick: function(calEvent, jsEvent, view) {
          alert('Event: ' + calEvent.title);
          // Display more event details or handle event click as needed
        },
        eventRender: function(event, element) {
          // Customize event rendering here, e.g., add icons or additional information
          element.find('.fc-title').append("<br/>" + event.description);
        },
        eventResize: function(event, delta, revertFunc) {
          // Handle event resize
          alert(event.title + " end is now " + event.end.format());
        },
        eventDragStop: function(event, jsEvent, ui, view) {
          // Handle event drag and drop
          if (isEventOverDiv(jsEvent.clientX, jsEvent.clientY)) {
            $('#calendar').fullCalendar('removeEvents', event._id);
            var el = $("<div class='fc-event'>").appendTo('#external-events-listing').text(event.title);
            el.draggable({
              zIndex: 999,
              revert: true,
              revertDuration: 0
            });
            el.data('event', {
              title: event.title,
              id: event.id,
              stick: true
            });
          }
        }
      });
    }
  });

  function generateDummyEvents(numEvents) {
    var events = [];
    var currentDate = new Date();

    for (var i = 0; i < numEvents; i++) {
      var randomOffset = Math.floor(Math.random() * 14);
      var randomStartHour = Math.floor(Math.random() * 24);
      var randomStartMinute = Math.floor(Math.random() * 60);
      var randomDuration = Math.floor(Math.random() * 4) + 1;

      var start = new Date(
        currentDate.getFullYear(),
        currentDate.getMonth(),
        currentDate.getDate() + randomOffset,
        randomStartHour,
        randomStartMinute
      );

      var end = new Date(start.getTime() + (randomDuration * 60 * 60 * 1000));

      var colors = ['#007bff', '#6610f2', '#6f42c1', '#e83e8c', '#dc3545', '#fd7e14', '#ffc107', '#28a745', '#20c997', '#17a2b8'];
      var randomColor = colors[Math.floor(Math.random() * colors.length)];

      events.push({
        title: 'Dummy Event ' + (i + 1),
        start: start,
        end: end,
        color: randomColor,
        description: 'Description ' + (i + 1)
      });
    }

    return events;
  }

  function isEventOverDiv(x, y) {
    var external_events = $('#external-events');
    var offset = external_events.offset();
    offset.right = external_events.width() + offset.left;
    offset.bottom = external_events.height() + offset.top;

    // Compare
    if (x >= offset.left &&
      y >= offset.top &&
      x <= offset.right &&
      y <= offset.bottom) {
      return true;
    }
    return false;
  }
})(jQuery);
