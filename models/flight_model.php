<?php

require_once 'connection_db.php';

//afficher un menu de villes pour recommander aux users les villes disponible (?)
function getAllAirports(){
    global $db;
    $sql = "
            SELECT airport.*, city.city_name, country.country_name
            FROM airport
            JOIN city ON airport.city_id = city.city_id
            JOIN country ON city.country_id = country.country_id 
            ORDER BY airport_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function get_airport_id_by_iata($iata_code) {
    global $db;
    $sql = "SELECT airport_id FROM airport WHERE iata_code = :iata";
    $query = $db->prepare($sql);
    $query->execute([':iata' => $iata_code]);
    $result = $query->fetch();
    return $result ? $result['airport_id'] : null;
}

function search_flights($depart_id, $arrive_id, $date, $sort = '') {
    global $db;

    $sql = "
        SELECT f.*, 
               a1.airport_name AS depart_name,
               a2.airport_name AS arrive_name,
               fc.flight_company_name
        FROM flight f
        JOIN airport a1 ON f.airport_depart_id = a1.airport_id
        JOIN airport a2 ON f.airport_arrive_id = a2.airport_id
        JOIN flight_company fc ON f.flight_company_id = fc.flight_company_id
        WHERE f.airport_depart_id = :depart_id
          AND f.airport_arrive_id = :arrive_id
          AND DATE(f.flight_depart_time) = :flight_date
          AND f.flight_availability = 1
    ";

    if ($sort === 'prix_asc') {
        $sql .= " ORDER BY f.flight_price ASC";
    } elseif ($sort === 'prix_desc') {
        $sql .= " ORDER BY f.flight_price DESC";
    } elseif ($sort === 'étoiles') {
        $sql .= " ORDER BY fc.flight_company_name ASC"; // placeholder for future rating support
    }

    $query = $db->prepare($sql);
    $query->execute([
        ':depart_id' => $depart_id,
        ':arrive_id' => $arrive_id,
        ':flight_date' => $date
    ]);

    return $query->fetchAll(PDO::FETCH_ASSOC);
}
