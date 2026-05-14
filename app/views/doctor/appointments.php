<?php
// app/views/doctor/appointments.php
// $appointments = [...], $statusFilter = ''

// Organiser les RDV par date
$appointmentsByDate = [];
foreach ($appointments as $appt) {
    $dateKey = isset($appt->date) ? $appt->date : null;
    if ($dateKey) {
        if (!isset($appointmentsByDate[$dateKey])) {
            $appointmentsByDate[$dateKey] = [];
        }
        $appointmentsByDate[$dateKey][] = $appt;
    }
}
?>

<div class="dash-layout">
    <aside class="dash-sidebar dash-sidebar--doctor">
        <div class="sidebar-logo"><span class="brand-icon">✚</span> Allo<span>Tabib</span></div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Tableau de bord</div>
            <a href="<?= URLROOT ?>/?url=doctor/dashboard" class="nav-item"><span class="nav-icon">📊</span> Vue d'ensemble</a>
            <div class="nav-section-label">Agenda</div>
            <a href="<?= URLROOT ?>/?url=doctor/manageAvailabilities" class="nav-item"><span class="nav-icon">🗓️</span> Mes disponibilités</a>
            <a href="<?= URLROOT ?>/?url=doctor/appointments" class="nav-item active"><span class="nav-icon">📅</span> Mes rendez-vous</a>
            <div class="nav-section-label">Patients</div>
            <a href="<?= URLROOT ?>/?url=doctor/reviews" class="nav-item"><span class="nav-icon">⭐</span> Avis patients</a>
            <div class="nav-section-label">Compte</div>
            <a href="<?= URLROOT ?>/?url=doctor/profile" class="nav-item"><span class="nav-icon">👤</span> Mon Profil</a>
        </nav>
        <div class="sidebar-user">
            <div class="su-avatar su-avatar--teal"><?= strtoupper(substr($_SESSION['user_name'] ?? 'D', 0, 1)) ?></div>
            <div class="su-info"><strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Docteur') ?></strong><span>Médecin</span></div>
            <a href="<?= URLROOT ?>/?url=auth/logout" class="su-logout">⏏</a>
        </div>
    </aside>

    <main class="dash-main">
        <header class="dash-header">
            <div>
                <h1 class="dash-title">Mes rendez-vous</h1>
                <p class="dash-date"><?= count($appointments ?? []) ?> rendez-vous total</p>
            </div>
        </header>

        <?php if (!empty($success)): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <!-- Status filter tabs -->
        <div class="tab-filters">
            <a href="<?= URLROOT ?>/?url=doctor/appointments" class="tab-filter <?= empty($statusFilter) ? 'active' : '' ?>">Tous</a>
            <a href="<?= URLROOT ?>/?url=doctor/appointments&status=pending" class="tab-filter <?= $statusFilter === 'pending' ? 'active' : '' ?>">⏳ En attente</a>
            <a href="<?= URLROOT ?>/?url=doctor/appointments&status=confirmed" class="tab-filter <?= $statusFilter === 'confirmed' ? 'active' : '' ?>">✅ Confirmés</a>
            <a href="<?= URLROOT ?>/?url=doctor/appointments&status=completed" class="tab-filter <?= $statusFilter === 'completed' ? 'active' : '' ?>">🏁 Terminés</a>
            <a href="<?= URLROOT ?>/?url=doctor/appointments&status=cancelled" class="tab-filter <?= $statusFilter === 'cancelled' ? 'active' : '' ?>">❌ Annulés</a>
        </div>

        <!-- Calendar + Table Layout -->
        <div class="appointments-layout">
            <!-- Calendar Panel -->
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

            <!-- Appointments Table -->
            <section class="appointments-table-panel">
                <div class="atp-header">
                    <h2>Rendez-vous du jour</h2>
                    <p class="atp-date" id="selectedDateLabel">Sélectionnez un jour</p>
                </div>

                <div class="table-card table-card--no-top">
                    <table class="data-table data-table--full">
                        <thead>
                            <tr>
                                
                                <th>Patient</th>
                                <th>Horaire</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="appointmentsTableBody">
                            <tr><td colspan="5" class="td-empty">Sélectionnez un jour pour voir les rendez-vous.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

<script>
const appointmentsByDate = <?= json_encode($appointmentsByDate, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const statusFilter = '<?= htmlspecialchars($statusFilter ?? '') ?>';
const monthNames = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
const weekStart = 1; // Lundi
let currentDate = new Date();
let selectedDate = null;

const calendarTitle = document.getElementById('calendarTitle');
const calendarDays = document.getElementById('calendarDays');
const appointmentsTableBody = document.getElementById('appointmentsTableBody');
const selectedDateLabel = document.getElementById('selectedDateLabel');
const prevMonth = document.getElementById('prevMonth');
const nextMonth = document.getElementById('nextMonth');

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startDay = (firstDay.getDay() + 6) % 7;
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
        if (appointmentsByDate[dateKey]) cell.classList.add('calendar-cell--has-appointments');
        cell.dataset.date = dateKey;
        cell.innerHTML = `<span class="calendar-day">${day}</span>${appointmentsByDate[dateKey] ? `<span class="appt-count">${appointmentsByDate[dateKey].length} RDV</span>` : ''}`;
        cell.addEventListener('click', () => selectDate(dateKey, cell));
        calendarDays.appendChild(cell);
    }
}

function selectDate(dateKey, clickedCell) {
    // Remove selected from all cells
    document.querySelectorAll('.calendar-cell--selected').forEach(c => c.classList.remove('calendar-cell--selected'));
    // Add selected to clicked cell
    if (clickedCell) clickedCell.classList.add('calendar-cell--selected');

    selectedDate = dateKey;
    const appointments = appointmentsByDate[dateKey] || [];
    
    selectedDateLabel.textContent = new Date(dateKey).toLocaleDateString('fr-FR', {weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'});
    appointmentsTableBody.innerHTML = '';

    if (!appointments.length) {
        appointmentsTableBody.innerHTML = '<tr><td colspan="5" class="td-empty">Aucun rendez-vous ce jour.</td></tr>';
        return;
    }

    appointments.forEach(appt => {
        const statusClass = {'confirmed': 'success', 'cancelled': 'danger', 'pending': 'warning', 'completed': 'info'}[appt.status] || 'warning';
        const statusLabel = {'confirmed': 'Confirmé', 'cancelled': 'Annulé', 'pending': 'En attente', 'completed': 'Terminé'}[appt.status] || appt.status;
        const startTime = appt.startTime ? new Date('2000-01-01 ' + appt.startTime).toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}) : '—';
        const endTime = appt.endTime ? new Date('2000-01-01 ' + appt.endTime).toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}) : '—';
        
        let actions = '—';
        if (appt.status === 'pending') {
            actions = `<a href="<?= URLROOT ?>/?url=doctor/confirmAppointment/${appt.id}" class="td-btn td-btn--success">✔ Confirmer</a>
                       <a href="<?= URLROOT ?>/?url=doctor/cancelAppointment/${appt.id}" class="td-btn td-btn--danger" onclick="return confirm('Annuler ce RDV ?')">✖</a>`;
        } else if (appt.status === 'confirmed') {
            actions = `<a href="<?= URLROOT ?>/?url=doctor/completeAppointment/${appt.id}" class="td-btn td-btn--info">✔ Terminer</a>`;
        }

        const row = `<tr>
            
            <td>
                <div class="td-user">
                    <div class="td-avatar td-avatar--sm">${(appt.patientName || 'P').charAt(0).toUpperCase()}</div>
                    ${appt.patientName || '—'}
                </div>
            </td>
            <td class="td-muted">${startTime} – ${endTime}</td>
            <td><span class="status-badge status-badge--${statusClass}">${statusLabel}</span></td>
            <td><div class="td-actions">${actions}</div></td>
        </tr>`;
        appointmentsTableBody.innerHTML += row;
    });
}

prevMonth.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
});

nextMonth.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

renderCalendar();
</script>

<script src="<?= URLROOT ?>/js/app.js"></script>
</body>
</html>