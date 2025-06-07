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

function getAllActivitiesInCity($city_id) {
    global $db;
    $sql = "
    SELECT * 
    FROM activity 
    WHERE city_id = :city_id 
    AND availability = TRUE";

    $query = $db->prepare($sql);
    $query->bindValue(':city_id', $city_id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll();
}

function searchActivities($filters) {
    global $db;

    $sql = "SELECT DISTINCT a.*
            FROM activity a
            LEFT JOIN activity_theme at ON a.activity_id = at.activity_id
            LEFT JOIN theme t ON at.theme_id = t.theme_id
            WHERE 1 = 1";

    $params = [];

    // Filter: Themes
    if (!empty($filters['themes']) && is_array($filters['themes'])) {
        $placeholders = implode(',', array_fill(0, count($filters['themes']), '?'));
        $sql .= " AND at.theme_id IN ($placeholders)";
        $params = array_merge($params, $filters['themes']);
    }

    // Filter: is_reservable
    if (isset($filters['is_reservable'])) {
        $sql .= " AND a.is_reservable = ?";
        $params[] = $filters['is_reservable'] ? 1 : 0;
    }

    // // Filter: availability
    // if (isset($filters['availability'])) {
    //     $sql .= " AND a.availability = ?";
    //     $params[] = $filters['availability'] ? 1 : 0;
    // }

    // Filter: keywords
    if (!empty($filters['keywords'])) {
        $sql .= " AND (a.activity_name LIKE ? OR a.description LIKE ?)";
        $keyword = '%' . $filters['keywords'] . '%';
        $params[] = $keyword;
        $params[] = $keyword;
    }

    $sql .= " ORDER BY a.activity_name";

    $query = $db->prepare($sql);
    $query->execute($params);
    return $query->fetchAll();
}
