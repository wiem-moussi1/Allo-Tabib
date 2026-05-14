<?php
// app/views/doctor/availabilities_public.php
// $doctor, $availabilities
$availabilityByDate = [];
foreach ($availabilities as $slot) {
    $availabilityByDate[$slot['date']][] = $slot;
}
$calendarMonth = date('F Y');
?>

<div class="availabilities-public">
    <div class="availabilities-public__topbar">
        <a href="<?= URLROOT ?>/?url=doctor/list" class="btn-back">← Retour à la liste</a>
        <div>
            <div class="doctor-card-mini">
                <div class="doctor-avatar doctor-avatar--large"><?= strtoupper(substr($doctor['firstName'] ?? 'D', 0, 1) . substr($doctor['lastName'] ?? '', 0, 1)) ?></div>
                <div>
                    <h1>Dr. <?= htmlspecialchars($doctor['firstName'] ?? '') ?> <?= htmlspecialchars($doctor['lastName'] ?? '') ?></h1>
                    <p class="doctor-meta"><?= htmlspecialchars($doctor['speciality'] ?? 'Médecin généraliste') ?></p>
                </div>
            </div>
            <p class="doctor-subtitle">Choisissez un créneau libre sur le calendrier et demandez un rendez-vous.</p>
        </div>
    </div>

    <div class="calendar-layout">
        <section class="calendar-panel">
            <header class="calendar-header">
                <button type="button" id="prevMonth" class="btn-secondary btn-small">Précédent</button>
                <div class="calendar-title" id="calendarTitle"></div>
                <button type="button" id="nextMonth" class="btn-secondary btn-small">Suivant</button>
            </header>

            <div class="calendar-grid calendar-weekdays">
                <?php foreach (['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'] as $weekday): ?>
                    <div class="calendar-weekday"><?= $weekday ?></div>
                <?php endforeach; ?>
            </div>

            <div class="calendar-grid calendar-days" id="calendarDays"></div>
        </section>

        <aside class="slots-panel">
            <div class="slots-panel__header">
                <h2>Créneaux libres</h2>
                <p class="slots-note">Cliquez sur un jour pour afficher les disponibilités.</p>
            </div>
            <div class="slot-list" id="slotList">
                <?php if (empty($availabilityByDate)): ?>
                    <p class="slot-empty">Ce médecin n'a pas encore de créneaux disponibles.</p>
                <?php else: ?>
                    <p class="slot-empty">Aucun jour sélectionné.</p>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</div>

<script>
const availabilityByDate = <?= json_encode($availabilityByDate, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const monthNames = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
const weekStart = 1; // Lundi
let currentDate = new Date();

const calendarTitle = document.getElementById('calendarTitle');
const calendarDays = document.getElementById('calendarDays');
const slotList = document.getElementById('slotList');
const prevMonth = document.getElementById('prevMonth');
const nextMonth = document.getElementById('nextMonth');

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startDay = (firstDay.getDay() + 6) % 7; // Lundi=0
    const totalDays = lastDay.getDate();

    calendarTitle.textContent = `${monthNames[month]} ${year}`;
    calendarDays.innerHTML = '';

    for (let i = 0; i < startDay; i++) {
        const cell = document.createElement('div');
        cell.className = 'calendar-cell calendar-cell--empty';
        calendarDays.appendChild(cell);
    }

    for (let day = 1; day <= totalDays; day++) {
        const dateKey = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const cell = document.createElement('button');
        cell.type = 'button';
        cell.className = 'calendar-cell';
        const isToday = new Date().toDateString() === new Date(year, month, day).toDateString();
        if (isToday) cell.classList.add('calendar-cell--today');
        if (availabilityByDate[dateKey]) cell.classList.add('calendar-cell--available');
        cell.dataset.date = dateKey;
        cell.innerHTML = `<span class="calendar-day">${day}</span>${availabilityByDate[dateKey] ? `<span class="availability-count">${availabilityByDate[dateKey].length} créneau${availabilityByDate[dateKey].length > 1 ? 'x' : ''}</span>` : ''}`;
        cell.addEventListener('click', () => selectDate(dateKey, cell));
        calendarDays.appendChild(cell);
    }
}

function selectDate(dateKey, clickedCell) {
    document.querySelectorAll('.calendar-cell--selected').forEach(c => c.classList.remove('calendar-cell--selected'));
    if (clickedCell) clickedCell.classList.add('calendar-cell--selected');

    const slots = availabilityByDate[dateKey] || [];
    slotList.innerHTML = '';

    if (!slots.length) {
        slotList.innerHTML = `<p class="slot-empty">Aucun créneau libre pour le ${dateKey}.</p>`;
        return;
    }

    slots.forEach(slot => {
        const item = document.createElement('div');
        item.className = 'slot-item';
        item.innerHTML = `
            <div>
                <strong>${slot.startTime} - ${slot.endTime}</strong>
                <span class="slot-date-label">${dateKey}</span>
            </div>
            <a href="<?= URLROOT ?>/?url=patient/book/${slot.id}" class="btn-slot">Prendre RDV</a>
        `;
        slotList.appendChild(item);
    });
}

prevMonth.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
    slotList.innerHTML = '<p class="slot-empty">Cliquez sur un jour pour voir les disponibilités.</p>';
});
nextMonth.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
    slotList.innerHTML = '<p class="slot-empty">Cliquez sur un jour pour voir les disponibilités.</p>';
});

renderCalendar();
</script>