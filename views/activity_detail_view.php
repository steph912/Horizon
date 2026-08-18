<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($activity['activity_name']) ?></title>
    <link rel="stylesheet" href="/horizon/public/css/activity_detail.css">
    <link rel="stylesheet" href="/horizon/public/css/home.css">
    <link rel="stylesheet" href="/horizon/public/css/header.css">
    <link rel="stylesheet" href="/horizon/public/css/footer.css">
    <link rel="stylesheet" href="/horizon/public/css/calendar.css">
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>

<div class="activity-main-container">
    <div class="activity-main-grid">
        <!-- LEFT SIDE -->
        <div class="activity-info-column">
            <div class="title"><?= htmlspecialchars($activity['activity_name']) ?></div>
            <div class="description"><?= htmlspecialchars($activity['description']) ?></div>
            <?php if (!is_null($activity['price'])): ?>
                <p class="price">Prix : <?= htmlspecialchars($activity['price']) ?>€</p>
            <?php endif; ?>

            <?php if ($activity['activity_type'] === 'venue'){ ?>
                <div class="hours">
                    <strong>Horaires d'ouverture</strong><br>
                    <?php
                        $daysOpen = array_column($activity['timeslots'], 'day');
                        foreach (['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'] as $day) {
                            $found = false;
                            foreach ($activity['timeslots'] as $slot) {
                                if ($slot['day'] === $day) {
                                    echo "$day : {$slot['start']} - {$slot['end']}<br>";
                                    $found = true;
                                }
                            }
                            if (!$found) {
                                echo "$day : Fermé<br>";
                            }
                        }
                    ?>
                </div>

            <?php } elseif ($activity['activity_type'] === 'scheduled_event'){ ?>
                <div class="duration-section">
                    <strong>Durée :</strong>
                    <?php
                        if (!empty($activity['timeslots'])) {
                            $minutes = isset($activity['timeslots'][0]['duration_minutes']) ? (int) $activity['timeslots'][0]['duration_minutes'] : 0;
                            $hours = floor($minutes / 60);
                            $mins = $minutes % 60;
                            $formatted = $hours . 'h' . ($mins > 0 ? ' ' . $mins . 'm' : '');
                            echo htmlspecialchars($formatted);
                        } else {
                            echo "N/A";
                        }
                    ?>
                </div>
            <?php } ?>
        </div>

        <!-- RIGHT SIDE: availability -->
        <?php if ($activity['activity_type'] === 'scheduled_event'){ ?>
            <div class="availability-column">
                <div class="availability-card">
                    <div class="availability-title">Sélectionnez une date</div>

                    <form id="availabilityForm" class="availability-form" action="/horizon/controllers/activity_checkAvailability_controller.php" method="GET">
                        <input type="hidden" name="date" id="selectedDateInput">

                        <div class="input-wrapper" id="date-picker-toggle">
                            <span class="icon">📅</span>
                            <div class="date-display" id="selected-date"></div>

                            <div class="calendar-dropdown" id="calendar-wrapper" style="display: none;">
                                <div class="calendar-container">
                                    <div class="calendar-header">
                                        <span class="nav" id="prev-month">&#8592;</span>
                                        <span id="calendar-month"></span>
                                        <span class="nav" id="next-month">&#8594;</span>
                                    </div>
                                    <div class="calendar-grid" id="calendar-days"></div>
                                </div>
                            </div>
                        </div>

                        <div class="input-wrapper">
                            <span class="icon">👥</span>
                            <input type="number" name="guests" value="2" min="1" max="20" required>
                        </div>

                        <input type="hidden" name="activity_id" value="<?php echo htmlspecialchars($activity['activity_id']); ?>">
                        <button type="submit" class="check-btn">Vérifier la disponibilité</button>
                    </form>
                </div>

                <div id="availabilityResults" style="display: none;"></div>
            </div>
        <?php } ?>

        <!-- Flexible activity notes -->
        <?php if ($activity['activity_type'] === 'flexible'){ ?>
            <div class="note-section">
                <strong>Note</strong><br>
                <?php foreach ($activity['notes'] as $note){ ?>
                    <div><?= htmlspecialchars($note) ?></div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

</body>

<script>
    const timeslots = <?= json_encode($activity['timeslots']) ?>;
</script>

<script>
        const PRICING = <?= $activity['price'] ?>;
        let currentMonth = 5; // June
        let currentYear = 2025;
        let dayOfWeekSlots = new Set();
        let dateRanges = [];
        let selectedDate = new Date(currentYear, currentMonth, 18); //default

        const calendarWrapper = document.getElementById('calendar-wrapper');
        const selectedDateDisplay = document.getElementById('selected-date');
        const selectedDateInput = document.getElementById('selectedDateInput');

        function formatDateLocalISO(date) {
            // Ensures date string is in yyyy-mm-dd using local time
            const offsetDate = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
            return offsetDate.toISOString().split('T')[0];
        }

        document.getElementById('date-picker-toggle').addEventListener('click', (e) => {
            e.stopPropagation();
            calendarWrapper.style.display = calendarWrapper.style.display === 'block' ? 'none' : 'block';
        });

        document.addEventListener('click', function (e) {
            if (!document.getElementById('date-picker-toggle').contains(e.target)) {
                calendarWrapper.style.display = 'none';
            }
        });

        document.getElementById('prev-month').addEventListener('click', (e) => {
            e.stopPropagation();
            updateCalendar(-1);
        });

        document.getElementById('next-month').addEventListener('click', (e) => {
            e.stopPropagation();
            updateCalendar(1);
        });

        function formatDateLabel(date) {
            return date.toLocaleDateString('fr-FR', {
                weekday: 'short',
                month: 'short',
                day: 'numeric'
            });
        }

        function formatMonth(month, year) {
            return new Date(year, month).toLocaleString('default', { month: 'long', year: 'numeric' });
        }

        function isDateAvailable(date) {
            const dow = date.getDay() === 0 ? 7 : date.getDay();            
            if (dayOfWeekSlots.has(dow)) return true;

            return dateRanges.some(range => {
                const start = new Date(range.start_date);
                const end = new Date(range.end_date);
                return date >= start && date <= end;
            });
        }

        function generateCalendar(month, year) {
            const container = document.getElementById('calendar-days');
            const header = document.getElementById('calendar-month');
            container.innerHTML = '';
            header.textContent = formatMonth(month, year);

            const firstDay = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();

            const weekdayNames = ['L', 'M', 'M', 'J', 'V', 'S', 'D'];
            weekdayNames.forEach(day => {
                const label = document.createElement('div');
                label.className = 'calendar-day';
                label.textContent = day;
                container.appendChild(label);
            });

            for (let i = 0; i < firstDay; i++) {
                const blank = document.createElement('div');
                container.appendChild(blank);
            }

            for (let day = 1; day <= totalDays; day++) {
                const date = new Date(year, month, day);
                const isAvailable = isDateAvailable(date);

                const div = document.createElement('div');
                div.className = 'day';
                if (!isAvailable) {
                    div.classList.add('inactive');
                } else {
                    div.classList.add('available');
                    div.addEventListener('click', () => {
                        selectedDate = date;
                        selectedDateDisplay.textContent = formatDateLabel(date);
                        selectedDateInput.value = formatDateLocalISO(date);
                        calendarWrapper.style.display = 'none';
                        generateCalendar(month, year);
                    });
                }

                if (
                    selectedDate &&
                    selectedDate.getDate() === day &&
                    selectedDate.getMonth() === month &&
                    selectedDate.getFullYear() === year
                ) {
                    div.classList.add('selected');
                }

                div.innerHTML = `${day}<br/>${isAvailable ? '$' + PRICING : ''}`;
                container.appendChild(div);
            }
        }

        function updateCalendar(direction) {
            currentMonth += direction;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            } else if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            generateCalendar(currentMonth, currentYear);
        }

        // Initialize available slots and ranges
        dayOfWeekSlots.clear();
        dateRanges = [];

        timeslots.forEach(slot => {
            if (slot.day !== undefined && typeof slot.day === 'string') {
                const dayMap = {
                    'Lundi': 1, 'Mardi': 2, 'Mercredi': 3, 'Jeudi': 4, 'Vendredi': 5, 'Samedi': 6, 'Dimanche': 7
                };
                if (dayMap[slot.day] !== undefined) {
                    dayOfWeekSlots.add(dayMap[slot.day]);
                }
            }

            if (slot.start_date && slot.end_date) {
                dateRanges.push({
                    start_date: slot.start_date,
                    end_date: slot.end_date
                });
            }
        });

        // Initial render
        selectedDateDisplay.textContent = formatDateLabel(selectedDate);
        selectedDateInput.value = formatDateLocalISO(selectedDate);
        generateCalendar(currentMonth, currentYear);

    document.getElementById('availabilityForm').addEventListener('submit', function(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const params = new URLSearchParams(formData).toString();
        const resultDiv = document.getElementById('availabilityResults');

        fetch(form.action + '?' + params)
            .then(response => response.text())
            .then(html => {
                resultDiv.innerHTML = html;
                resultDiv.style.display = 'block';
            })
            .catch(() => {
                resultDiv.innerHTML = "<p>Error fetching availability.</p>";
                resultDiv.style.display = 'block';
            });
    });
</script>

</html>