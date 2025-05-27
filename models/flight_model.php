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

function getAirportIDbyIATA($iata_code) {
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
          SELECT flight.*, 
               a1.iata_code AS depart_iata,
               t1.timezone_name AS depart_timezone,
               c1.city_name AS depart_city,
               a2.iata_code AS arrive_iata,
               t2.timezone_name AS arrive_timezone,
               c2.city_name AS arrive_city,
               flight_company.flight_company_name
        FROM flight

        JOIN airport a1 ON flight.airport_depart_id = a1.airport_id
        JOIN airport a2 ON flight.airport_arrive_id = a2.airport_id
        JOIN city c1 ON c1.city_id = a1.city_id
        JOIN city c2 ON c2.city_id = a2.city_id
        JOIN timezone t1 ON t1.iata_code = a1.iata_code
        JOIN timezone t2 ON t2.iata_code = a2.iata_code
        JOIN flight_company ON flight.flight_company_id = flight_company.flight_company_id

        WHERE flight.airport_depart_id = :depart_id
          AND flight.airport_arrive_id = :arrive_id
          AND DATE(flight.flight_depart_time) = :flight_date
          AND flight.flight_availability = 1
    ";

    if ($sort === 'prix_asc') {
        $sql .= " ORDER BY flight.flight_price ASC";
    } elseif ($sort === 'prix_desc') {
        $sql .= " ORDER BY flight.flight_price DESC";
    } 

    $query = $db->prepare($sql);
    $query->execute([
        ':depart_id' => $depart_id,
        ':arrive_id' => $arrive_id,
        ':flight_date' => $date
    ]);

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

//get timezone by airportID
function getTZByAirportID($airport_id){
    global $db;
    $query = $db->prepare("
    SELECT timezone.timezone_name
    FROM airport
    JOIN timezone ON airport.iata_code = timezone.iata_code 
    WHERE airport.airport_id = :airport_id
    ");
    $query->execute([':airport_id' => $airport_id]);
    return $query->fetchColumn();
}

function convertTZ($utc_datetime, $timezone_name){
    $utc = new DateTime($utc_datetime, new DateTimeZone('UTC'));
    $utc->setTimezone(new DateTimeZone($timezone_name));
    return $utc->format('D, d M Y h:i A');
}

function getFlightById($flightId){
    global $db; 
    $sql = "
    SELECT 
            f.flight_id,
            f.flight_depart_time,
            f.flight_arrive_time,
            f.flight_price,
            f.flight_capacity,
            f.flight_availability,
            t1.timezone

            a1.airport_name AS depart_airport_name,
            a2.airport_name AS arrive_airport_name,
            flight_company.flight_company_name

        FROM flight f
        JOIN airport a1 ON f.airport_depart_id = a1.airport_id
        JOIN airport a2 ON f.airport_arrive_id = a2.airport_id
        JOIN timezone t1 ON t1.iata_code = a1.iata_code
        JOIN timezone t2 ON t2.iata_code = a2.iata_code
        JOIN flight_company ON flight.flight_company_id = flight_company.flight_company_id

        WHERE f.flight_id = :flight_id
            ";
    $query = $db->prepare($sql);
    $query->execute(['flight_id' => $flightId]);
    $flight = $query->fetch();
    return $flight ?: null;
}

function extract_iata($input) {
    preg_match('/- (\w{3})/', $input, $matches);
    return $matches[1] ?? null;
}