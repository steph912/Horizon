<?php
require_once 'connection_db.php';

function getAllActivities() {
    global $db;
    $sql = "
    SELECT * 
    FROM activity 
    ORDER BY RAND() 
    LIMIT 10";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function getActivitiesInCity($city) {
    global $db;
    $sql = "
    SELECT * 
    FROM activity 
    JOIN city ON city.city_id = activity.city_id
    WHERE LOWER(city.city_name) LIKE :city
    AND availability = TRUE";

    $query = $db->prepare($sql);
    $query->bindValue(':city', '%' . strtolower($city) . '%', PDO::PARAM_STR);
    $query->execute();
    return $query->fetchAll();
}


function getActivityById($activity_id) {
    global $db;

    $sql = "
        SELECT 
            a.activity_id,
            a.activity_name,
            a.description,
            a.is_reservable,
            a.activity_type,
            t.day_of_week,
            t.start_time,
            t.end_time,
            t.duration_minutes,
            t.start_date,
            t.end_date,
            t.note
        FROM activity a
        LEFT JOIN timeslot t ON a.activity_id = t.activity_id
        WHERE a.activity_id = :activity_id
        ORDER BY t.day_of_week, t.start_time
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

function getTimeslotsByDay($activity_id, $dayOfWeek, $date) {
    global $db;

    $sql = "
        SELECT * FROM timeslot
        WHERE activity_id = :activity_id
        AND (
            (day_of_week = :dayOfWeek)
            OR (:date BETWEEN start_date AND end_date)
        )
        ORDER BY start_time ASC
    ";

    $query = $db->prepare($sql);
    $query->bindValue(':activity_id', $activity_id, PDO::PARAM_INT);
    $query->bindValue(':dayOfWeek', $dayOfWeek, PDO::PARAM_INT);
    $query->bindValue(':date', $date);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}