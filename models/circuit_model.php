<?php

class CircuitModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getOffers($city, $startDate, $endDate, $hebergementType, $activities) {
        $placeholders = str_repeat('?,', count($activities) - 1) . '?';

        $query = "
            SELECT 
                flight.flight_id, 
                flight.flight_depart_time, 
                flight.flight_arrive_time, 
                city.city_name AS destination_city, 
                hotel.hotel_name, 
                hotel.hotel_category, 
                activities.activity_name, 
                theme.theme_name
            FROM flight
            INNER JOIN city ON flight.city_arrive_id = city.city_id
            INNER JOIN hotel ON hotel.city_id = city.city_id
            INNER JOIN activities ON activities.city_id = city.city_id
            INNER JOIN activities_theme ON activities.activity_id = activities_theme.activity_id
            INNER JOIN theme ON activities_theme.theme_id = theme.theme_id
            WHERE city.city_name = ?
              AND flight.flight_depart_time >= ?
              AND flight.flight_arrive_time <= ?
              AND hotel.hotel_type = ?
              AND theme.theme_name IN ($placeholders)
        ";

        $stmt = $this->db->prepare($query);
        $params = array_merge([$city, $startDate, $endDate, $hebergementType], $activities);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}