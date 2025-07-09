<?php
session_start();
require_once __DIR__ . '/../models/activity_model.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Activité introuvable.";
    exit;
}

$id = (int) $_GET['id'];

$rows = getActivityById($id);

if (empty($rows)) {
    echo "Aucune activité trouvée.";
    exit;
}

//stock les données de la premiere row envoyé par $rows
$activity = [
    'activity_id' => $rows[0]['activity_id'],
    'activity_name' => $rows[0]['activity_name'],
    'description' => $rows[0]['description'],
    'is_reservable' => $rows[0]['is_reservable'],
    'activity_type' => $rows[0]['activity_type'],
    'price' => $rows[0]['price'],
    'timeslots' => [],
    'notes' => []
];

// $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
$days = [
    1 => 'Lundi',
    2 => 'Mardi',
    3 => 'Mercredi',
    4 => 'Jeudi',
    5 => 'Vendredi',
    6 => 'Samedi',
    7 => 'Dimanche'
];

foreach ($rows as $row) {
    if (!is_null($row['day_of_week'])) {
        //if duration_minutes is not NULL -> cast it to integer -> if not 0
        $minutes = isset($row['duration_minutes']) ? (int) $row['duration_minutes'] : 0;

        //formatter duration into human readable format
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        $formattedDuration = $hours . 'h' . ($mins > 0 ? ' ' . $mins . 'm' : '');

        //formatter start_time from '10:00' -> 10:00
        $startFormatted = date('H:i', strtotime($row['start_time']));

        //store newly handled data in activity
        $timeslot = [
            'day' => $days[$row['day_of_week']] ?? 'Jour inconnu',            'start' => $startFormatted,
            'duration_minutes' => $minutes,
            'duration' => $formattedDuration,
            'note' => $row['note'] ?? ''
        ];

        //handle activities where end_time is NULL
         if (!is_null($row['end_time'])) {
            $timeslot['end'] = date('H:i', strtotime($row['end_time']));
        }
        $activity['timeslots'][] = $timeslot;
        

    } elseif (!empty($row['note'])) {
        $activity['notes'][] = $row['note'];
    }


}


require_once __DIR__ . '/../views/activity_detail_view.php';