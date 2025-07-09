<?php
require_once __DIR__ . '/connection_db.php';

function getRandomActivities() {
    global $db;
    $sql = "
    SELECT * 
    FROM activity 
    ORDER BY RAND() 
    LIMIT 8";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function getActivitiesInCity($city_id) {
    global $db;
    $sql = "
    SELECT * 
    FROM activity 
    JOIN city ON city.city_id = activity.city_id
    WHERE city.city_id = :city_id
    AND availability = TRUE";

    $query = $db->prepare($sql);
    $query->bindValue(':city_id', $city_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll();
}

function getThemesInCity($city_id){
    global $db;
    $sql = "
    SELECT DISTINCT theme.*
    FROM theme
    JOIN activity_theme ON activity_theme.theme_id = theme.theme_id
    JOIN activity ON activity.activity_id = activity_theme.activity_id
    JOIN city ON city.city_id = activity.city_id
    WHERE city.city_id = :city_id
    ";

    $query = $db->prepare($sql);
    $query->bindValue(':city_id', $city_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll();
}

function getActivitiesByTheme($city_id, $theme_id){
    global $db;
    $sql = "
    SELECT activity.*
    FROM activity 
    JOIN city ON city.city_id = activity.city_id
    JOIN activity_theme on activity_theme.activity_id = activity.activity_id
    JOIN theme ON activity_theme.theme_id = theme.theme_id
    WHERE city.city_id = :city_id
    AND theme.theme_id = :theme_id
    AND availability = TRUE
    ";

    $query = $db->prepare($sql);
    $query->bindValue(':city_id', $city_id, PDO::PARAM_INT);
    $query->bindValue(':theme_id', $theme_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getActivityById($activity_id) {
    global $db;

    $sql = "
        SELECT 
            activity.*,
            timeslot.*
        FROM activity 
        LEFT JOIN timeslot ON activity.activity_id = timeslot.activity_id
        WHERE activity.activity_id = :activity_id
        ORDER BY timeslot.day_of_week, timeslot.start_time
    ";

    $query = $db->prepare($sql);
    $query->bindValue(':activity_id', $activity_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getTimeslotById($activity_id) {
    global $db;

    $sql = " 
    SELECT day_of_week, start_time, duration_minutes, start_date, end_date
    FROM timeslot
    WHERE activity_id = :activity_id
    ";
    
    $query = $db->prepare($sql);
    $query->bindValue(':activity_id', $activity_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getAvailableTimeslots($activity_id, $date, $guests) {
    global $db;

    $dayOfWeek = date('w', strtotime($date));

    $sql = "
        SELECT timeslot.*, activity.*
        FROM timeslot
        JOIN activity ON activity.activity_id = timeslot.activity_id
        WHERE timeslot.activity_id = :activity_id
        AND day_of_week = :day_of_week
        AND capacity >= :guests
        AND EXISTS (
            SELECT 1 FROM activity 
            WHERE activity.activity_id = :activity_id AND availability = TRUE
        )
        ORDER BY start_time
    ";

    $query = $db->prepare($sql);
    $query->bindValue(':activity_id', $activity_id, PDO::PARAM_INT);
    $query->bindValue(':day_of_week', $dayOfWeek, PDO::PARAM_INT);
    $query->bindValue(':guests', $guests, PDO::PARAM_INT);
    $query->execute();

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getThemeByCity($city) {
    global $db;
    $sql = "
    SELECT DISTINCT theme.*
    FROM theme
    JOIN activity_theme ON theme.theme_id = activity_theme.theme_id
    JOIN activity ON activity.activity_id = activity_theme.activity_id
    JOIN city ON activity.city_id = city.city_id
    WHERE LOWER(city.city_name) LIKE :city";

    $query = $db->prepare($sql);
    $query->bindValue(':city', '%' . strtolower($city) . '%', PDO::PARAM_STR);
    $query->execute();
    return $query->fetchAll();
}

function getMainActivityImage($activity_id) {
    global $db;
    $sql = "
    SELECT img_URL 
    FROM activity_image 
    WHERE activity_id = :activity_id 
    AND is_main = TRUE LIMIT 1";
    $query = $db->prepare($sql);
    $query->execute([':activity_id' => $activity_id]);
    $result = $query->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['img_URL'] : null;
}

function getActivityImages($activity_id) {
    global $db;
    $sql = "
    SELECT img_URL, is_main 
    FROM activity_image 
    WHERE activity_id = :activity_id";
    $query = $db->prepare($sql);
    $query->execute([':activity_id' => $activity_id]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}