<form action="/horizon/controllers/booking_controller.php" method="POST">
    <ul class="timeslot-list">
        <?php foreach ($availableTimeslots as $index => $slot): 
            $start = strtotime($slot['start_time']);
            $startTime = date('H:i', $start);

            $duration = !empty($slot['duration_minutes']) ? (int) $slot['duration_minutes'] : 0;
            $hours = intdiv($duration, 60);
            $minutes = $duration % 60;
            $durationFormatted = $hours ? "{$hours}h " : '';
            $durationFormatted .= $minutes ? "{$minutes}min" : '';

            $activity = htmlspecialchars($slot['activity_name']);
            $capacity = (int) $slot['capacity'];
        ?>
            <li>
                <label>
                    <input type="radio" name="selected_index" value="<?= $index ?>" required>
                    <strong><?= $activity ?></strong><br>
                    Start: <?= $startTime ?><br>
                    <?= $duration ? "Duration: $durationFormatted<br>" : '' ?>
                    Capacity: <?= $capacity ?> guests
                </label>
                <input type="hidden" name="activity_id[<?= $index ?>]" value="<?= (int)$slot['activity_id'] ?>">
                <input type="hidden" name="timeslot_id[<?= $index ?>]" value="<?= (int)$slot['timeslot_id'] ?>">
                <input type="hidden" name="price[<?= $index ?>]" value="<?= (int)$slot['price'] ?>">
            </li>
        <?php endforeach; ?>
    </ul>

    <input type="hidden" name="date" value="<?= htmlspecialchars($_GET['date']) ?>">
    <input type="hidden" name="guests" value="<?= (int)$_GET['guests'] ?>">
    <button type="submit" name="submit_activity">Book Selected Timeslot</button>
</form>