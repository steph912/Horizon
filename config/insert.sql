USE horizon;

INSERT INTO `users` (`id`, `email`, `password`) VALUES (NULL, 'test@gmail.com', 'test');

-- Insert data into country
INSERT INTO country (country_iso_code, country_name)
VALUES 
('US', 'United States'),
('FR', 'France'),
('DE', 'Germany'),
('JP', 'Japan'),
('IN', 'India'),
('BR', 'Brazil'),
('CN', 'China'),
('ZA', 'South Africa'),
('AU', 'Australia'),
('CA', 'Canada'),
('IT', 'Italy'),
('ES', 'Spain'),
('RU', 'Russia'),
('MX', 'Mexico'),
('KR', 'South Korea'),
('AR', 'Argentina'),
('EG', 'Egypt'),
('NG', 'Nigeria'),
('TR', 'Turkey'),
('SA', 'Saudi Arabia'),
('GB', 'United Kingdom'),
('SE', 'Sweden'),
('NO', 'Norway'),
('CH', 'Switzerland'),
('NL', 'Netherlands'),
('BE', 'Belgium'),
('PL', 'Poland'),
('GR', 'Greece'),
('PT', 'Portugal'),
('ID', 'Indonesia'),
('PK', 'Pakistan'),
('BD', 'Bangladesh'),
('VN', 'Vietnam'),
('PH', 'Philippines'),
('TH', 'Thailand'),
('MY', 'Malaysia'),
('SG', 'Singapore'),
('KE', 'Kenya'),
('DZ', 'Algeria'),
('MA', 'Morocco'),
('UA', 'Ukraine'),
('CL', 'Chile'),
('CO', 'Colombia'),
('PE', 'Peru'),
('VE', 'Venezuela'),
('IL', 'Israel'),
('IQ', 'Iraq'),
('IR', 'Iran'),
('AE', 'United Arab Emirates'),
('QA', 'Qatar'),
('NZ', 'New Zealand'),
('ET', 'Ethiopia'),
('GH', 'Ghana'),
('SN', 'Senegal'),
('SD', 'Sudan'),
('UG', 'Uganda'),
('TZ', 'Tanzania'),
('CM', 'Cameroon'),
('CD', 'Democratic Republic of the Congo'),
('KE', 'Kenya'),
('MG', 'Madagascar'),
('AO', 'Angola'),
('ZW', 'Zimbabwe'),
('ZM', 'Zambia'),
('MW', 'Malawi'),
('MZ', 'Mozambique'),
('BW', 'Botswana'),
('NA', 'Namibia'),
('GA', 'Gabon'),
('CG', 'Republic of the Congo'),
('CI', 'Ivory Coast'),
('BF', 'Burkina Faso'),
('ML', 'Mali'),
('NE', 'Niger'),
('SL', 'Sierra Leone'),
('LR', 'Liberia'),
('GM', 'Gambia'),
('GN', 'Guinea'),
('GW', 'Guinea-Bissau'),
('GQ', 'Equatorial Guinea'),
('BJ', 'Benin'),
('TD', 'Chad'),
('CF', 'Central African Republic'),
('SS', 'South Sudan'),
('LY', 'Libya'),
('TN', 'Tunisia'),
('YE', 'Yemen'),
('OM', 'Oman'),
('KW', 'Kuwait'),
('BH', 'Bahrain'),
('AF', 'Afghanistan'),
('KZ', 'Kazakhstan'),
('UZ', 'Uzbekistan'),
('TM', 'Turkmenistan'),
('KG', 'Kyrgyzstan'),
('TJ', 'Tajikistan'),
('GE', 'Georgia'),
('AM', 'Armenia'),
('AZ', 'Azerbaijan'),
('LV', 'Latvia'),
('LT', 'Lithuania'),
('EE', 'Estonia'),
('FI', 'Finland'),
('DK', 'Denmark'),
('IE', 'Ireland'),
('IS', 'Iceland'),
('AL', 'Albania'),
('MK', 'North Macedonia'),
('RS', 'Serbia'),
('ME', 'Montenegro'),
('BA', 'Bosnia and Herzegovina'),
('HR', 'Croatia'),
('SI', 'Slovenia'),
('SK', 'Slovakia'),
('CZ', 'Czech Republic'),
('HU', 'Hungary'),
('RO', 'Romania'),
('BG', 'Bulgaria'),
('BY', 'Belarus'),
('MD', 'Moldova'),
('CY', 'Cyprus'),
('MT', 'Malta'),
('LU', 'Luxembourg'),
('MC', 'Monaco'),
('SM', 'San Marino'),
('LI', 'Liechtenstein'),
('VA', 'Vatican City'),
('AD', 'Andorra'),
('BT', 'Bhutan'),
('NP', 'Nepal'),
('LK', 'Sri Lanka'),
('MM', 'Myanmar'),
('KH', 'Cambodia'),
('LA', 'Laos'),
('MN', 'Mongolia'),
('NC', 'New Caledonia'),
('FJ', 'Fiji'),
('PG', 'Papua New Guinea'),
('VU', 'Vanuatu'),
('SB', 'Solomon Islands'),
('TO', 'Tonga'),
('WS', 'Samoa'),
('TV', 'Tuvalu'),
('KI', 'Kiribati'),
('FM', 'Micronesia'),
('MH', 'Marshall Islands'),
('NR', 'Nauru'),
('PW', 'Palau'),
('NR', 'Nauru'),
('ST', 'Sao Tome and Principe'),
('SC', 'Seychelles'),
('CV', 'Cape Verde'),
('KM', 'Comoros'),
('MV', 'Maldives'),
('SG', 'Singapore'),
('BN', 'Brunei'),
('TL', 'Timor-Leste'),
('MO', 'Macau'),
('HK', 'Hong Kong'),
('QA', 'Qatar'),
('AE', 'United Arab Emirates'),
('PS', 'Palestine'),
('JO', 'Jordan'),
('LB', 'Lebanon'),
('SY', 'Syria'),
('IQ', 'Iraq'),
('IR', 'Iran'),
('PK', 'Pakistan'),
('BD', 'Bangladesh'),
('PH', 'Philippines'),
('TH', 'Thailand'),
('VN', 'Vietnam'),
('MY', 'Malaysia'),
('ID', 'Indonesia');

-- Insert data into city
INSERT INTO city (city_id, city_name, country_id)
VALUES
(1, 'New York', 1),
(2, 'Los Angeles', 1),
(3, 'Paris', 2),
(4, 'Lyon', 2),
(5, 'Berlin', 3),
(6, 'Munich', 3),
(7, 'Tokyo', 4),
(8, 'Osaka', 4),
(9, 'Mumbai', 5),
(10, 'Delhi', 5),
(11, 'São Paulo', 6),
(12, 'Rio de Janeiro', 6),
(13, 'Beijing', 7),
(14, 'Shanghai', 7),
(15, 'Cape Town', 8),
(16, 'Johannesburg', 8),
(17, 'Sydney', 9),
(18, 'Melbourne', 9),
(19, 'Toronto', 10),
(20, 'Vancouver', 10),
(21, 'Rome', 11),
(22, 'Milan', 11),
(23, 'Madrid', 12),
(24, 'Barcelona', 12),
(25, 'Moscow', 13),
(26, 'Saint Petersburg', 13),
(27, 'Mexico City', 14),
(28, 'Guadalajara', 14),
(29, 'Seoul', 15),
(30, 'Busan', 15),
(31, 'Buenos Aires', 16),
(32, 'Córdoba', 16),
(33, 'Cairo', 17),
(34, 'Alexandria', 17),
(35, 'Lagos', 18),
(36, 'Abuja', 18),
(37, 'Istanbul', 19),
(38, 'Ankara', 19),
(39, 'Riyadh', 20),
(40, 'Jeddah', 20),
(41, 'London', 21),
(42, 'Manchester', 21),
(43, 'Stockholm', 22),
(44, 'Gothenburg', 22),
(45, 'Oslo', 23),
(46, 'Bergen', 23),
(47, 'Zurich', 24),
(48, 'Geneva', 24),
(49, 'Amsterdam', 25),
(50, 'Rotterdam', 25),
(51, 'Brussels', 26),
(52, 'Antwerp', 26),
(53, 'Warsaw', 27),
(54, 'Krakow', 27),
(55, 'Athens', 28),
(56, 'Thessaloniki', 28),
(57, 'Lisbon', 29),
(58, 'Porto', 29),
(59, 'Jakarta', 30),
(60, 'Surabaya', 30),
(61, 'Karachi', 31),
(62, 'Lahore', 31),
(63, 'Dhaka', 32),
(64, 'Chittagong', 32),
(65, 'Ho Chi Minh City', 33),
(66, 'Hanoi', 33),
(67, 'Manila', 34),
(68, 'Cebu', 34),
(69, 'Bangkok', 35),
(70, 'Chiang Mai', 35),
(71, 'Kuala Lumpur', 36),
(72, 'George Town', 36),
(73, 'Singapore', 37),
(74, 'Nairobi', 38),
(75, 'Mombasa', 38),
(76, 'Algiers', 39),
(77, 'Oran', 39),
(78, 'Casablanca', 40),
(79, 'Rabat', 40),
(80, 'Kyiv', 41),
(81, 'Kharkiv', 41),
(82, 'Santiago', 42),
(83, 'Valparaíso', 42),
(84, 'Bogotá', 43),
(85, 'Medellín', 43),
(86, 'Lima', 44),
(87, 'Arequipa', 44),
(88, 'Caracas', 45),
(89, 'Maracaibo', 45),
(90, 'Tel Aviv', 46),
(91, 'Jerusalem', 46),
(92, 'Baghdad', 47),
(93, 'Basra', 47),
(94, 'Tehran', 48),
(95, 'Mashhad', 48),
(96, 'Dubai', 49),
(97, 'Abu Dhabi', 49),
(98, 'Doha', 50),
(99, 'Al Rayyan', 50),
(100, 'Auckland', 51),
(101, 'Wellington', 51),
(102, 'Addis Ababa', 52),
(103, 'Gondar', 52),
(104, 'Accra', 53),
(105, 'Kumasi', 53),
(106, 'Dakar', 54),
(107, 'Touba', 54),
(108, 'Khartoum', 55),
(109, 'Omdurman', 55),
(110, 'Kampala', 56),
(111, 'Gulu', 56),
(112, 'Dar es Salaam', 57),
(113, 'Dodoma', 57),
(114, 'Douala', 58),
(115, 'Yaoundé', 58),
(116, 'Kinshasa', 59),
(117, 'Lubumbashi', 59),
(118, 'Antananarivo', 60),
(119, 'Toamasina', 60),
(120, 'Luanda', 61),
(121, 'Huambo', 61),
(122, 'Harare', 62),
(123, 'Bulawayo', 62),
(124, 'Lusaka', 63),
(125, 'Ndola', 63),
(126, 'Lilongwe', 64),
(127, 'Blantyre', 64),
(128, 'Maputo', 65),
(129, 'Beira', 65),
(130, 'Gaborone', 66),
(131, 'Francistown', 66),
(132, 'Windhoek', 67),
(133, 'Swakopmund', 67),
(134, 'Libreville', 68),
(135, 'Port-Gentil', 68),
(136, 'Brazzaville', 69),
(137, 'Pointe-Noire', 69),
(138, 'Abidjan', 70),
(139, 'Bouaké', 70),
(140, 'Ouagadougou', 71),
(141, 'Bobo-Dioulasso', 71),
(142, 'Bamako', 72),
(143, 'Sikasso', 72),
(144, 'Niamey', 73),
(145, 'Zinder', 73),
(146, 'Freetown', 74),
(147, 'Bo', 74),
(148, 'Monrovia', 75),
(149, 'Gbarnga', 75),
(150, 'Banjul', 76),
(151, 'Serekunda', 76),
(152, 'Conakry', 77),
(153, 'Kankan', 77),
(154, 'Bissau', 78),
(155, 'Bafatá', 78),
(156, 'Malabo', 79),
(157, 'Bata', 79),
(158, 'Porto-Novo', 80),
(159, 'Cotonou', 80),
(160, 'N\'Djamena', 81), -- N'Djamena
(161, 'Moundou', 81),
(162, 'Bangui', 82),
(163, 'Bimbo', 82),
(164, 'Juba', 83),
(165, 'Wau', 83),
(166, 'Tripoli', 84),
(167, 'Benghazi', 84),
(168, 'Tunis', 85),
(169, 'Sfax', 85),
(170, 'Sana\'a', 86), -- Sana'a
(171, 'Aden', 86),
(172, 'Muscat', 87),
(173, 'Salalah', 87),
(174, 'Kuwait City', 88),
(175, 'Hawalli', 88),
(176, 'Manama', 89),
(177, 'Riffa', 89),
(178, 'Kabul', 90),
(179, 'Kandahar', 90),
(180, 'Almaty', 91),
(181, 'Nur-Sultan', 91),
(182, 'Tashkent', 92),
(183, 'Samarkand', 92),
(184, 'Ashgabat', 93),
(185, 'Türkmenabat', 93),
(186, 'Bishkek', 94),
(187, 'Osh', 94),
(188, 'Dushanbe', 95),
(189, 'Khujand', 95),
(190, 'Tbilisi', 96),
(191, 'Batumi', 96),
(192, 'Yerevan', 97),
(193, 'Gyumri', 97),
(194, 'Baku', 98),
(195, 'Ganja', 98),
(196, 'Riga', 101),
(197, 'Daugavpils', 101),
(198, 'Vilnius', 102),
(199, 'Kaunas', 102),
(200, 'Tallinn', 103),
(201, 'Tartu', 103),
(202, 'Helsinki', 104),
(203, 'Espoo', 104),
(204, 'Copenhagen', 105),
(205, 'Aarhus', 105),
(206, 'Dublin', 106),
(207, 'Cork', 106),
(208, 'Reykjavík', 107),
(209, 'Akureyri', 107),
(210, 'Tirana', 108),
(211, 'Durrës', 108),
(212, 'Skopje', 109),
(213, 'Bitola', 109),
(214, 'Belgrade', 110),
(215, 'Novi Sad', 110),
(216, 'Podgorica', 111),
(217, 'Nikšić', 111),
(218, 'Sarajevo', 112),
(219, 'Banja Luka', 112),
(220, 'Zagreb', 113),
(221, 'Split', 113),
(222, 'Ljubljana', 114),
(223, 'Maribor', 114),
(224, 'Bratislava', 115),
(225, 'Košice', 115),
(226, 'Prague', 116),
(227, 'Brno', 116),
(228, 'Budapest', 117),
(229, 'Debrecen', 117),
(230, 'Bucharest', 118),
(231, 'Cluj-Napoca', 118),
(232, 'Sofia', 119),
(233, 'Plovdiv', 119),
(234, 'Minsk', 120),
(235, 'Gomel', 120),
(236, 'Chișinău', 121),
(237, 'Tiraspol', 121),
(238, 'Nicosia', 122),
(239, 'Limassol', 122),
(240, 'Valletta', 123),
(241, 'Birkirkara', 123),
(242, 'Luxembourg City', 124),
(243, 'Esch-sur-Alzette', 124),
(244, 'Monaco', 125),
(245, 'San Marino', 126),
(246, 'Vaduz', 127),
(247, 'Vatican City', 128),
(248, 'Andorra la Vella', 129),
(249, 'Thimphu', 130),
(250, 'Phuntsholing', 130),
(251, 'Kathmandu', 131),
(252, 'Pokhara', 131),
(253, 'Colombo', 132),
(254, 'Kandy', 132),
(255, 'Yangon', 133),
(256, 'Mandalay', 133),
(257, 'Phnom Penh', 134),
(258, 'Siem Reap', 134),
(259, 'Vientiane', 135),
(260, 'Luang Prabang', 135),
(261, 'Ulaanbaatar', 136),
(262, 'Erdenet', 136),
(263, 'Nouméa', 137),
(264, 'Suva', 138),
(265, 'Nadi', 138),
(266, 'Port Moresby', 139),
(267, 'Lae', 139),
(268, 'Port Vila', 140),
(269, 'Honiara', 141),
(270, 'Nukuʻalofa', 142),
(271, 'Apia', 143),
(272, 'Funafuti', 144),
(273, 'Tarawa', 145),
(274, 'Palikir', 146),
(275, 'Majuro', 147),
(276, 'Yaren', 148),
(277, 'Ngerulmud', 149),
(278, 'Yaren', 151),
(279, 'Sao Tome', 152),
(280, 'Victoria', 153),
(281, 'Praia', 154),
(282, 'Moroni', 155),
(283, 'Malé', 156),
(284, 'Singapore', 157),
(285, 'Bandar Seri Begawan', 158),
(286, 'Dili', 159),
(287, 'Macau', 160),
(288, 'Hong Kong', 161),
(289, 'Doha', 162),
(290, 'Abu Dhabi', 163),
(291, 'Ramallah', 164),
(292, 'Amman', 165),
(293, 'Beirut', 166),
(294, 'Damascus', 167),
(295, 'Baghdad', 168),
(296, 'Tehran', 169),
(297, 'Karachi', 170),
(298, 'Lahore', 170),
(299, 'Dhaka', 171),
(300, 'Chittagong', 171),
(301, 'Jerusalem', 172),
(302, 'Tel Aviv', 172),
(303, 'Manila', 173),
(304, 'Cebu City', 173),
(305, 'Bangkok', 174),
(306, 'Chiang Mai', 174),
(307, 'Hanoi', 175),
(308, 'Ho Chi Minh City', 175),
(309, 'Kuala Lumpur', 176),
(310, 'George Town', 176),
(311, 'Jakarta', 177),
(312, 'Surabaya', 177);

-- Insert data into flight_company
INSERT INTO flight_company (flight_company_id, flight_company_name)
VALUES
(1, 'Air France'),
(2, 'Lufthansa'),
(3, 'Delta Airlines'),
(4, 'Japan Airlines'),
(5, 'Qantas'),
(6, 'Air India'),
(7, 'Emirates'),
(8, 'British Airways'),
(9, 'American Airlines'),
(10, 'China Southern Airlines');

-- Insert data into flight
INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, city_depart_id, city_arrive_id, flight_company_id, flight_availability, flight_capacity)
VALUES
(1, '2025-05-12 08:00:00', '2025-05-12 10:30:00', 1, 2, 1, 120, 150), -- Paris -> Londres
(2, '2025-05-12 14:00:00', '2025-05-12 16:30:00', 1, 3, 2, 100, 150), -- Paris -> Amsterdam
(3, '2025-05-13 07:00:00', '2025-05-13 09:30:00', 2, 4, 3, 80, 130), -- Londres -> Berlin
(4, '2025-05-13 11:00:00', '2025-05-13 13:00:00', 3, 5, 4, 90, 140), -- Amsterdam -> Rome
(5, '2025-05-14 09:00:00', '2025-05-14 11:30:00', 4, 6, 5, 110, 160), -- Berlin -> Madrid
(6, '2025-05-14 15:00:00', '2025-05-14 17:30:00', 5, 7, 6, 75, 130), -- Rome -> Dubai
(7, '2025-05-15 08:30:00', '2025-05-15 11:00:00', 6, 8, 7, 95, 150), -- Madrid -> Doha
(8, '2025-05-15 14:30:00', '2025-05-15 17:00:00', 7, 9, 8, 105, 160), -- Dubai -> Istanbul
(9, '2025-05-16 07:30:00', '2025-05-16 10:00:00', 8, 10, 9, 110, 140), -- Doha -> Singapore
(10, '2025-05-16 12:00:00', '2025-05-16 14:30:00', 9, 1, 10, 100, 150), -- Istanbul -> Paris
(11, '2025-06-01 09:00:00', '2025-06-01 11:30:00', 2, 3, 1, 120, 150), -- Londres -> Amsterdam
(12, '2025-06-01 16:00:00', '2025-06-01 18:30:00', 4, 6, 2, 90, 130), -- Berlin -> Madrid
(13, '2025-06-02 07:30:00', '2025-06-02 10:00:00', 6, 5, 3, 100, 150), -- Madrid -> Rome
(14, '2025-06-02 14:00:00', '2025-06-02 16:30:00', 3, 7, 4, 110, 160), -- Amsterdam -> Dubai
(15, '2025-06-03 08:30:00', '2025-06-03 11:00:00', 1, 4, 5, 85, 130), -- Paris -> Berlin
(16, '2025-06-03 13:30:00', '2025-06-03 16:00:00', 7, 8, 6, 120, 150), -- Dubai -> Doha
(17, '2025-06-04 09:30:00', '2025-06-04 12:00:00', 5, 10, 7, 95, 140), -- Rome -> Singapore
(18, '2025-06-04 15:00:00', '2025-06-04 17:30:00', 8, 9, 8, 105, 150), -- Doha -> Istanbul
(19, '2025-06-05 07:00:00', '2025-06-05 09:30:00', 9, 6, 9, 110, 140), -- Istanbul -> Madrid
(20, '2025-06-05 11:00:00', '2025-06-05 13:30:00', 10, 7, 10, 100, 150), -- Singapore -> Dubai
(21, '2025-07-01 08:00:00', '2025-07-01 10:30:00', 3, 2, 1, 120, 150), -- Amsterdam -> Londres
(22, '2025-07-01 14:30:00', '2025-07-01 17:00:00', 4, 5, 2, 100, 150), -- Berlin -> Rome
(23, '2025-07-02 07:00:00', '2025-07-02 09:30:00', 5, 3, 3, 90, 130), -- Rome -> Amsterdam
(24, '2025-07-02 10:00:00', '2025-07-02 12:30:00', 2, 6, 4, 110, 150), -- Londres -> Madrid
(25, '2025-07-03 09:30:00', '2025-07-03 12:00:00', 6, 4, 5, 95, 140), -- Madrid -> Berlin
(26, '2025-07-03 14:30:00', '2025-07-03 17:00:00', 7, 8, 6, 105, 160), -- Dubai -> Doha
(27, '2025-07-04 08:00:00', '2025-07-04 10:30:00', 1, 9, 7, 110, 150), -- Paris -> Istanbul
(28, '2025-07-04 11:30:00', '2025-07-04 14:00:00', 8, 10, 8, 120, 160), -- Doha -> Singapore
(29, '2025-07-05 15:00:00', '2025-07-05 17:30:00', 9, 6, 9, 100, 130), -- Istanbul -> Madrid
(30, '2025-07-05 17:30:00', '2025-07-05 20:00:00', 10, 7, 10, 90, 140), -- Singapore -> Dubai
(31, '2025-05-17 07:00:00', '2025-05-17 09:30:00', 3, 4, 1, 120, 160), -- Amsterdam -> Berlin
(32, '2025-05-17 13:00:00', '2025-05-17 15:30:00', 2, 5, 2, 100, 150), -- Londres -> Rome
(33, '2025-05-18 08:30:00', '2025-05-18 11:00:00', 4, 7, 3, 110, 140), -- Berlin -> Dubai
(34, '2025-05-18 14:00:00', '2025-05-18 16:30:00', 1, 8, 4, 95, 130), -- Paris -> Doha
(35, '2025-05-19 09:30:00', '2025-05-19 12:00:00', 5, 9, 5, 120, 150), -- Rome -> Istanbul
(36, '2025-05-19 16:30:00', '2025-05-19 19:00:00', 6, 2, 6, 100, 140), -- Madrid -> Londres
(37, '2025-05-20 07:00:00', '2025-05-20 09:30:00', 7, 3, 7, 110, 160), -- Dubai -> Amsterdam
(38, '2025-05-20 14:00:00', '2025-05-20 16:30:00', 8, 10, 8, 100, 150), -- Doha -> Singapore
(39, '2025-05-21 10:00:00', '2025-05-21 12:30:00', 9, 6, 9, 120, 150), -- Istanbul -> Madrid
(40, '2025-05-21 13:00:00', '2025-05-21 15:30:00', 1, 4, 10, 95, 140), -- Paris -> Berlin
(41, '2025-06-06 07:30:00', '2025-06-06 10:00:00', 2, 3, 1, 115, 155), -- Londres -> Amsterdam
(42, '2025-06-06 12:00:00', '2025-06-06 14:30:00', 4, 5, 2, 100, 140), -- Berlin -> Rome
(43, '2025-06-07 08:00:00', '2025-06-07 10:30:00', 6, 1, 3, 120, 150), -- Madrid -> Paris
(44, '2025-06-07 14:30:00', '2025-06-07 17:00:00', 5, 7, 4, 105, 150), -- Rome -> Dubai
(45, '2025-06-08 06:30:00', '2025-06-08 09:00:00', 1, 9, 5, 120, 160), -- Paris -> Istanbul
(46, '2025-06-08 13:00:00', '2025-06-08 15:30:00', 3, 6, 6, 95, 140), -- Amsterdam -> Madrid
(47, '2025-06-09 07:00:00', '2025-06-09 09:30:00', 7, 10, 7, 110, 150), -- Dubai -> Singapore
(48, '2025-06-09 12:00:00', '2025-06-09 14:30:00', 8, 2, 8, 105, 140), -- Doha -> Londres
(49, '2025-06-10 08:30:00', '2025-06-10 11:00:00', 9, 4, 9, 100, 150), -- Istanbul -> Berlin
(50, '2025-06-10 15:00:00', '2025-06-10 17:30:00', 10, 5, 10, 120, 160), -- Singapore -> Rome
(51, '2025-07-06 08:00:00', '2025-07-06 10:30:00', 3, 7, 1, 110, 150), -- Amsterdam -> Dubai
(52, '2025-07-06 13:00:00', '2025-07-06 15:30:00', 2, 4, 2, 120, 160), -- Londres -> Berlin
(53, '2025-07-07 09:00:00', '2025-07-07 11:30:00', 5, 1, 3, 95, 140), -- Rome -> Paris
(54, '2025-07-07 16:30:00', '2025-07-07 19:00:00', 7, 9, 4, 110, 150), -- Dubai -> Istanbul
(55, '2025-07-08 07:30:00', '2025-07-08 10:00:00', 6, 8, 5, 100, 130), -- Madrid -> Doha
(56, '2025-07-08 13:00:00', '2025-07-08 15:30:00', 4, 10, 6, 120, 160), -- Berlin -> Singapore
(57, '2025-07-09 09:30:00', '2025-07-09 12:00:00', 8, 5, 7, 95, 140), -- Doha -> Rome
(58, '2025-07-09 15:00:00', '2025-07-09 17:30:00', 3, 2, 8, 110, 150), -- Amsterdam -> Londres
(59, '2025-07-10 08:30:00', '2025-07-10 11:00:00', 1, 4, 9, 120, 150), -- Paris -> Berlin
(60, '2025-07-10 14:00:00', '2025-07-10 16:30:00', 10, 6, 10, 105, 140), -- Singapore -> Madrid
(61, '2025-08-01 07:30:00', '2025-08-01 10:00:00', 4, 5, 1, 100, 140), -- Berlin -> Rome
(62, '2025-08-01 13:00:00', '2025-08-01 15:30:00', 3, 7, 2, 110, 150), -- Amsterdam -> Dubai
(63, '2025-08-02 08:00:00', '2025-08-02 10:30:00', 2, 9, 3, 120, 160), -- Londres -> Istanbul
(64, '2025-08-02 14:30:00', '2025-08-02 17:00:00', 5, 1, 4, 100, 130), -- Rome -> Paris
(65, '2025-08-03 07:00:00', '2025-08-03 09:30:00', 6, 8, 5, 110, 150), -- Madrid -> Doha
(66, '2025-08-03 15:00:00', '2025-08-03 17:30:00', 7, 10, 6, 95, 140), -- Dubai -> Singapore
(67, '2025-08-04 08:30:00', '2025-08-04 11:00:00', 1, 2, 7, 120, 150), -- Paris -> Londres
(68, '2025-08-04 14:00:00', '2025-08-04 16:30:00', 3, 4, 8, 105, 130), -- Amsterdam -> Berlin
(69, '2025-08-05 09:30:00', '2025-08-05 12:00:00', 10, 6, 9, 100, 140), -- Singapore -> Madrid
(70, '2025-08-05 16:30:00', '2025-08-05 19:00:00', 8, 7, 10, 110, 150), -- Doha -> Dubai

-- Insert data into hotel
INSERT INTO hotel (hotel_id, hotel_name, hotel_availability, hotel_type, hotel_capacity, hotel_category, hotel_description, city_id)
VALUES
(1, 'Hotel Paris', TRUE, 'Auberge', 100, '1 étoile', 'A luxury hotel in Paris', 2),
(2, 'Hotel Berlin', TRUE, 'Hotel', 50, '3 étoiles', 'A budget hotel in Berlin', 3),
(3, 'Hotel Tokyo', TRUE, 'Auberge de jeunesse', 80, '4 étoiles', 'A business hotel in Tokyo', 4),
(4, 'Hotel Sydney', TRUE, 'Appartement', 120, '5 étoiles', 'A resort hotel in Sydney', 9),
(5, 'Hotel New York', TRUE, 'Maison', 60, '4 étoiles', 'A boutique hotel in New York', 1);

-- Insert data into activities
INSERT INTO activities (activity_id, activity_name, city_id, activity_availability, activity_description, activity_capacity, activity_start_time, activity_end_time)
VALUES
(1, 'Eiffel Tower Tour', 2, TRUE, 'A guided tour of the Eiffel Tower', 30, '2025-05-10 10:00:00', '2025-05-10 12:00:00'),
(2, 'Berlin Wall Visit', 3, TRUE, 'A visit to the Berlin Wall', 25, '2025-05-11 14:00:00', '2025-05-11 16:00:00'),
(3, 'Tokyo Skytree Tour', 4, TRUE, 'A tour of the Tokyo Skytree', 40, '2025-05-12 09:00:00', '2025-05-12 11:00:00'),
(4, 'Sydney Opera House Tour', 9, TRUE, 'A tour of the Sydney Opera House', 35, '2025-05-13 13:00:00', '2025-05-13 15:00:00'),
(5, 'Statue of Liberty Visit', 1, TRUE, 'A visit to the Statue of Liberty', 50, '2025-05-14 10:00:00', '2025-05-14 12:00:00');

-- Insert data into theme
INSERT INTO theme (theme_id, theme_name)
VALUES
(1, 'Culture'),
(2, 'Aventure'),
(3, 'Gastronomie'),
(4, 'Nature'),
(5, 'Détente'),
(6, 'Sport');

INSERT INTO theme_culture (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_aventure (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_gastronomie (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_nature (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_detente (theme_id, activity_name) 
VALUES
()

INSERT INTO theme_sport (theme_id, activity_name) 
VALUES
()

-- Insert data into activities_theme
INSERT INTO activities_theme (activity_id, theme_id)
VALUES
(1, 3),
(2, 4),
(3, 3),
(4, 3),
(5, 4);