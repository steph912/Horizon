<form action="booking_controller.php" method="POST">
    <ul class="timeslot-list">
        <?php foreach ($availableTimeslots as $index => $slot) :
            $start = strtotime($slot['start_time']);
            $startTime = date('H:i', $start);

            if (!empty($slot['duration_minutes'])) {
                $duration = $slot['duration_minutes'];
            } else {
                $duration = null;
            }

            $activity = htmlspecialchars($slot['activity_name']);
            $capacity = (int) $slot['capacity'];
        ?>
            <li>
                <label>
                    <input type="radio" name="selected_index" value="<?= $index ?>" required>
                    <strong><?= $activity ?></strong><br>
                    Start: <?= $startTime ?><br>
                    <?= $duration !== null ? "Duration: {$duration} min<br>" : '' ?>
                    Capacity: <?= $capacity ?> guests
                </label>
                <!-- Include corresponding hidden values for each index -->
                <input type="hidden" name="start_time[<?= $index ?>]" value="<?= htmlspecialchars($slot['start_time']) ?>">
                <input type="hidden" name="duration[<?= $index ?>]" value="<?= $duration ?>">
                <input type="hidden" name="activity_id[<?= $index ?>]" value="<?= (int) $slot['activity_id'] ?>">
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Static fields -->
    <input type="hidden" name="date" value="<?= htmlspecialchars($_GET['date']) ?>">
    <input type="hidden" name="guests" value="<?= (int) $_GET['guests'] ?>">

    <button type="submit">Book Selected Timeslot</button>
</form>