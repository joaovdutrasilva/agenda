document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    var eventos = fetch('../php/rendenizarEventos.php').then(response => response.json());
    alert(eventos.title);

    var calendar = new FullCalendar.Calendar(calendarEl, {
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        locale: 'pt-br',
        navLinks: true,
        selectable: true,
        selectMirror: true,

        dateClick: function (info) {
            // Exibe a div do formulário e preenche a data de início
            document.getElementById("novo-evento").style.display = "block";
            document.getElementById("txtDataInicio").value = info.dateStr;
        },
        editable: true,
        dayMaxEvents: true, // allow "more" link when too many events
        events: eventos,
    });

    calendar.render();
});

// Função para fechar o formulário
function closeEventForm() {
    document.getElementById("novo-evento").style.display = "none";
}