document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        selectable: true,
        validRange: {
            start: new Date().toISOString().split('T')[0] // Prevent past dates
        },
        dateClick: function (info) {
            const selectedDate = info.dateStr;
            document.getElementById('selectedDate').value = selectedDate;
            document.getElementById('bookingForm').style.display = 'block';
            window.scrollTo({ top: document.getElementById('bookingForm').offsetTop, behavior: 'smooth' });
        }
    });

    calendar.render();
});
