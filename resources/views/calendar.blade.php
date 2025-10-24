<x-layout>
    <x-slot:heading>
        Calendar Page
    </x-slot:heading>

    <div class="text-white" id="calendar"></div>

    <!-- FullCalendar CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const calendarEl = document.getElementById('calendar');

            // Inject Laravel data into JS as JSON
            const projects = @json($projects);

            // Convert Laravel data to FullCalendar event format
            const events = projects.map(p => ({
                title: p.name,
                start: p.deadline // assumes this is a valid date string (YYYY-MM-DD)
            }));

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: '80vh',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: events
            });

            calendar.render();
        });
    </script>
</x-layout>