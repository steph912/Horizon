USE horizon;

CREATE TABLE IF NOT EXISTS activities (
    activity_id INT PRIMARY KEY,
    activity_name VARCHAR(255) NOT NULL,
    city_id INT NOT NULL,
    theme_id INT NOT NULL,
    activity_description VARCHAR(500),
    activity_capacity INT,
    start_time DATETIME,
    end_time DATETIME, 
    open_days SET('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'),
    is_reservable BOOLEAN DEFAULT FALSE,
    activity_price INT,
);

CREATE TABLE theme (
    theme_id INT PRIMARY KEY,
    theme_name VARCHAR(255) NOT NULL
);

INSERT INTO theme (theme_id, theme_name) VALUES
(1, 'Promenade'), -- Balade au bord de Seine, promenade en centre-ville
(2, 'Découverte'), -- Tour de ville en bus
(3, 'Art et culture'), -- Visite d’un musée ou galerie
(4, 'Aventure'), -- Tyrolienne, canyoning, quad
(5, 'Gastronomie'), -- Restaurants, Cours de cuisine, dégustation de vins
(6, 'Nature'), -- Parcs, Montagnes, balade en forêt
(7, 'Sport'), -- vélo, surf
(8, 'Détente'), -- Spa, hammam, croisière 
(9, 'Visites guidées'), -- Guide local pour découvrir un quartier
(10, 'Vie nocturne'), -- Bars, clubs, tournée des pubs
(11, 'Shopping'), -- Marché artisanal, quartier commerçant
(12, 'Photographie'), -- Visite de spots panoramiques, Sections de photograph
(13, 'Croisières'), -- Croisière fluviale, en catamaran  
(14, 'Plage et mer'), -- Farniente, baignade, plongée
(15, 'Montagne'), -- Randonnée, refuge, vues panoramiques
(16, 'Histoire'), -- Château, ruines, temples, musées historiques
(17, 'Traditions locales'), -- Artisanat, fêtes locales
(18, 'Musique et spectacles'), -- Concert, théâtre, opéra
(19, 'Famille'), -- Zoo, parc à thème, activités pour enfants
(20, 'Romantique'), -- Dîner croisière, coucher de soleil
(21, 'Architecture'), -- Cathédrale, bâtiments emblématiques
(22, 'Transports touristiques'), -- Balade en tuk-tuk, en train touristique
(23, 'Excursions'), -- Sorties à la journée vers un autre lieu?
(24, 'Activités insolites'); -- Escape game, atelier de poterie, vol en montgolfière


INSERT INTO activity (activity_id, activity_name, city_id, theme_id, activity_description, capacity, start_time, end_time, 
    open_days, is_reservable, price, availability)  
    VALUES 
-- Melbourne
(1, "Balade en tramway historique City Circle", 12, "Découvrez gratuitement les principaux sites de Melbourne à bord du tramway City Circle.", NULL, '09:00', '17:00', 'Lundi-Vendredi', FALSE, NULL, TRUE ),
(2, "Visite du Royal Botanic Gardens", 12, "Explorez ces magnifiques jardins botaniques, parfaits pour une promenade relaxante.", NULL,'08:00', '18:00', 'Lundi-Dimanche', FALSE, NULL, TRUE),
(3, "Excursion au parc national du promontoire de Wilson", 12, "Partez à l'aventure dans ce parc national offrant des paysages côtiers spectaculaires.", 92, '08:00', '16:00', 'Lundi,Mercredi,Vendredi', TRUE, 50, TRUE),
(4, "Découverte du musée de Melbourne", 12, "Plongez dans l'histoire naturelle et culturelle de la région au musée de Melbourne.", 100, '10:00:00', '17:00:00', 'Mardi-Dimanche', TRUE, 15, TRUE),
(5, "Visite du marché Queen Victoria", 12, 'Flânez dans ce marché emblématique pour découvrir des produits locaux et artisanaux.', NULL, '07:00:00', '15:00:00', 'Mardi,Jeudi,Samedi', FALSE, NULL, TRUE),
(6, "Expérience au Melbourne Skydeck", 12, 'Admirez une vue panoramique à 360 degrés de la ville depuis le Melbourne Skydeck.', 40, '10:00:00', '21:00:00', 'Lundi-Dimanche', TRUE, NULL, TRUE),

(7, 'Balade en bateau-mouche sur la Seine', 147, 'Croisière panoramique sur la Seine pour découvrir les monuments de Paris', 50, '10:00', '22:00', 'Lundi-Dimanche', TRUE, 15, TRUE),
(8, 'Visite guidée du Louvre', 147, 'Découverte des collections du musée du Louvre avec un guide professionnel', 30, '09:00', '18:00', 'Mardi-Dimanche', TRUE, 20, TRUE),
(9, 'Cours de cuisine française', 147, 'Atelier pratique pour apprendre à préparer des plats français traditionnels', 12, '14:00', '17:00', 'Mercredi-Samedi', TRUE, 60, TRUE),
(10, 'Visite du quartier Montmartre', 147, 'Balade culturelle pour découvrir l’histoire et les artistes de Montmartre', 25, '11:00', '13:00', 'Jeudi-Dimanche', TRUE, 12, TRUE),
(11, 'Tour en vélo le long de la Seine', 147, 'Circuit guidé à vélo pour explorer les bords de Seine et ses parcs', 15, '09:00', '12:00', 'Samedi-Dimanche', TRUE, 18, TRUE),
(12, 'Dégustation de vins français', 147, 'Séance de dégustation animée par un sommelier professionnel', 20, '19:00', '21:00', 'Vendredi-Samedi', TRUE, 35, TRUE),
(13, 'Spectacle au Moulin Rouge', 147, 'Soirée spectacle avec dîner dans le célèbre cabaret parisien', 150, '20:00', '23:00', 'Lundi-Dimanche', TRUE, 120, TRUE),
(14, 'Escape game dans le Marais', 147, 'Jeu d’évasion grandeur nature dans un quartier historique de Paris', 8, '10:00', '22:00', 'Mercredi-Dimanche', TRUE, 25, TRUE),
(15, 'Visite nocturne de la Tour Eiffel', 147, 'Accès privilégié et visite guidée de la Tour Eiffel en soirée', 40, '18:00', '22:00', 'Jeudi-Dimanche', TRUE, 40, TRUE),
(16, 'Atelier de photographie urbaine', 147, 'Initiation à la photographie dans les rues emblématiques de Paris', 10, '15:00', '18:00', 'Samedi', TRUE, 30, TRUE),

(22, "Promenade sur les Ramblas", 134, "Balade piétonne au cœur de la ville, gratuite.", NULL, "09:00", "22:00", "Lundi - Dimanche", FALSE, NULL, TRUE),
(23, "Visite guidée de la Sagrada Família", 134, "Visite avec guide de la célèbre basilique inachevée.", 40, "10:00", "17:00", "Lundi - Samedi", TRUE, 35, TRUE),
(24, "Dégustation de tapas dans le quartier gothique", 134, "Découvrez les saveurs locales avec une dégustation guidée.", 30, "19:00", "22:00", "Mercredi,Vendredi,Samedi", TRUE, 45, TRUE),
(25, "Balade à vélo au parc de la Ciutadella", 134, "Parcours sportif et nature à vélo dans un grand parc.", NULL, "08:00", "18:00", "Lundi - Dimanche", FALSE, NULL, TRUE),
(26, "Croisière au coucher du soleil sur la Méditerranée", 134, "Tour romantique en bateau pour admirer le coucher de soleil.", 50, "18:00", "20:00", "Lundi,Mercredi,Vendredi,Samedi,Dimanche", TRUE, 55, TRUE),
(27, "Atelier d’artisanat local", 134, "Participez à un atelier de poterie et artisanat catalan.", 20, "14:00", "16:00", "Mardi,Jeudi,Samedi", TRUE, 30, TRUE),
(28, "Soirée flamenco et musique live", 134, "Profitez d'un spectacle vivant et dansant en soirée.", NULL, "20:00", "23:00", "Vendredi,Samedi", FALSE, NULL, TRUE),

(29, "Promenade en gondole sur les canaux", 212, "Balade romantique dans une gondole traditionnelle.", 40, "09:00", "18:00", "Lundi - Dimanche", TRUE, 70, TRUE),
(30, "Visite du palais des Doges", 212, "Explorez le palais historique avec guide.", 60, "10:00", "16:00", "Lundi - Samedi", TRUE, 50, TRUE),
(31, "Découverte des îles de Murano et Burano", 212, "Excursion d’une journée aux îles colorées.", 40, "08:00", "18:00", "Mercredi,Vendredi,Dimanche", TRUE, 60, TRUE),
(32, "Balade dans le quartier de Cannaregio", 212, "Promenade dans un quartier authentique et animé.", NULL, "09:00", "20:00", "Lundi - Dimanche", FALSE, NULL, TRUE),
(33, "Cours de cuisine vénitienne", 212, "Apprenez à cuisiner des spécialités locales.", 20, "14:00", "17:00", "Mardi,Jeudi,Samedi", TRUE, 35, TRUE),
(34, "Visite du musée Peggy Guggenheim", 212, "Découvrez des œuvres d’art moderne et contemporain.", 50, "10:00", "18:00", "Lundi - Samedi", TRUE, 40, TRUE),
(35, "Concert de musique classique au Teatro La Fenice", 212, "Assistez à un concert dans un théâtre historique.", 60, "20:00", "22:30", "Vendredi,Samedi", TRUE, 60, TRUE),

(36, "Visite du Colisée et du Forum Romain", 213, "Explorez les vestiges de l’Antiquité romaine.", 60, "09:00", "15:00", "Lundi,Mercredi,Vendredi,Samedi,Dimanche", TRUE, 55, TRUE),
(37, "Balade dans le Trastevere", 213, "Découvrez ce quartier pittoresque à pied, gratuit.", NULL, "10:00", "18:00", "Lundi - Dimanche", FALSE, NULL, TRUE),
(38, "Dégustation de gelato dans la piazza Navona", 213, "Goûtez les meilleures glaces italiennes en plein centre-ville.", NULL, "11:00", "20:00", "Lundi - Dimanche", FALSE, NULL, TRUE),
(39, "Excursion au Vatican", 213, "Visitez les musées et la basilique Saint-Pierre.", 50, "09:00", "17:00", "Lundi - Samedi", TRUE, 65, TRUE),
(40, "Tour nocturne des fontaines et places", 213, "Découvrez Rome illuminée lors d'une visite guidée.", 30, "20:00", "22:00", "Vendredi,Samedi", TRUE, 30, TRUE),
(41, "Atelier de mosaïque romaine", 213, "Créez votre propre mosaïque selon la tradition antique.", 20, "14:00", "16:00", "Mardi,Jeudi,Samedi", TRUE, 40, TRUE),
(42, "Journée à la plage d'Ostia", 213, "Profitez du soleil et de la mer sur la plage proche de Rome.", NULL, "08:00", "18:00", "Samedi,Dimanche", FALSE, NULL, TRUE),

(43, "Visite du Grand Palais", 371, "Découvrez l’histoire royale et l’architecture thaïlandaise.", 60, "08:30", "16:30", "Lundi - Dimanche", TRUE, 45, TRUE),
(44, "Croisière sur le fleuve Chao Phraya", 371, "Balade fluviale pour admirer la ville depuis l’eau.", 50, "10:00", "12:00", "Lundi,Mercredi,Vendredi,Samedi,Dimanche", TRUE, 35, TRUE),
(45, "Marché flottant de Damnoen Saduak", 371, "Visitez le marché traditionnel sur l'eau.", NULL, "07:00", "13:00", "Samedi,Dimanche", FALSE, NULL, TRUE),
(46, "Cours de cuisine thaïlandaise", 371, "Apprenez les recettes locales avec un chef.", 20, "14:00", "16:00", "Mardi,Thu,Samedi", TRUE, 40, TRUE),
(47, "Visite des temples Wat Arun et Wat Pho", 371, "Explorez les plus beaux temples de Bangkok.", NULL, "08:00", "18:00", "Lundi - Dimanche", FALSE, NULL, TRUE),
(48, "Soirée dans les bars rooftop", 371, "Profitez de la vie nocturne avec une vue panoramique.", NULL, "19:00", "01:00", "Vendredi,Samedi", FALSE, NULL, TRUE),
(49, "Excursion dans le parc national d’Erawan", 371, "Randonnée et cascades dans un parc naturel.", 40, "07:00", "18:00", "Samedi,Dimanche", TRUE, 50, TRUE),

(50, "Randonnée dans les montagnes de Doi Suthep", 372, "Explorez la nature et les vues panoramiques.", NULL, "07:00", "16:00", "Lundi - Dimanche", FALSE, NULL, TRUE),
(51, "Visite des temples historiques", 372, "Découvrez la riche histoire religieuse et architecturale.", NULL, "08:00", "17:00", "Lundi - Samedi", FALSE, NULL, TRUE),
(52, 'Croisière au coucher du soleil à Manhattan', 413, 'Admirez la skyline de New York depuis l’Hudson River lors d’une croisière romantique au coucher du soleil.', 100, '18:30', '20:00', 'Tous les jours', TRUE, 45, TRUE),
(53, 'Visite guidée de Central Park à vélo', 413, 'Explorez les sentiers emblématiques de Central Park à vélo avec un guide local.', 20, '10:00', '12:00', 'Tous les jours', TRUE, 35, TRUE),
(54, 'Spectacle à Broadway avec accès VIP', 413, 'Assistez à une comédie musicale de renom sur Broadway avec des sièges premium et coupe-file.', 50, '19:30', '22:00', 'Lundi-Samedi', TRUE, 120, TRUE),
(55, 'Dégustation de pizzas dans Brooklyn', 413, 'Parcours culinaire à travers les meilleures pizzerias artisanales de Brooklyn.', 15, '12:00', '14:00', 'Mercredi-Dimanche', TRUE, 40, TRUE),
(56, 'Croisière Statue de la Liberté et Ellis Island', 413, 'Visitez deux symboles emblématiques de l’histoire américaine avec audioguide inclus.', 200, '09:00', '13:00', 'Tous les jours', TRUE, 30, TRUE),
(57, 'Atelier photo sur les toits de Manhattan', 413, 'Capturez la skyline depuis un rooftop avec un photographe professionnel.', 10, '17:00', '19:00', 'Vendredi-Dimanche', TRUE, 50, TRUE),
(58, 'Croisière sur la Spree au cœur de Berlin', 105, 'Découvrez les monuments emblématiques de Berlin depuis la rivière Spree lors d’une croisière commentée.', 80, '14:00', '15:30', 'Tous les jours', TRUE, 22, TRUE),
(59, 'Découverte de la street art scene à Kreuzberg', 105, 'Explorez les fresques murales et l’art urbain alternatif de Berlin avec un guide local.', 20, '11:00', '13:00', 'Mardi-Samedi', TRUE, 18, TRUE),
(60, 'Atelier de cuisine allemande et dégustation', 105, 'Préparez des plats traditionnels berlinois comme le currywurst ou les bretzels dans un atelier convivial.', 12, '16:00', '19:00', 'Mercredi-Dimanche', TRUE, 45, TRUE),
(61, 'Nuit techno dans un club emblématique de Berlin', 105, 'Vivez l’expérience de la scène électronique berlinoise dans un lieu mythique de la nuit.', 150, '23:00', '05:00', 'Vendredi-Samedi', TRUE, 25, TRUE),
(62, 'Visite guidée du Mur de Berlin et Checkpoint Charlie', 105, 'Plongez dans l’histoire de la guerre froide avec une visite à pied guidée.', 25, '10:00', '12:00', 'Lundi-Dimanche', TRUE, 20, TRUE),

(63, 'Cours de cuisine de pâtes fraîches chez un chef local', 213, 'Apprenez à faire des pâtes maison dans une cuisine romaine traditionnelle.', 10, '11:00', '14:00', 'Lundi-Samedi', TRUE, 50.00, TRUE),
(64, 'Balade en Vespa dans les rues de Rome', 213, 'Découvrez les merveilles de Rome en Vespa avec un guide passionné.', 8, '09:00', '11:00', 'Tous les jours', TRUE, 60.00, TRUE),
(65, 'Visite guidée de la chapelle Sixtine et du Vatican', 213, 'Accès coupe-file pour découvrir les trésors artistiques du Vatican avec un guide expert.', 20, '08:30', '11:30', 'Lundi-Samedi', TRUE, 35.00, TRUE),
(66, 'Soirée opéra dans un théâtre romain', 213, 'Assistez à un opéra classique dans un cadre historique et intimiste.', 50, '20:00', '22:30', 'Vendredi-Dimanche', TRUE, 70.00, TRUE),
(67, 'Promenade romantique au Trastevere au coucher du soleil', 213, 'Explorez l’un des quartiers les plus charmants de Rome lors d’une balade guidée.', 15, '18:30', '20:00', 'Tous les jours', TRUE, 20.00, TRUE),

(68, 'Cours de cuisine vietnamienne et visite du marché', 464, 'Explorez un marché local puis cuisinez des plats typiques avec un chef.', 10, '09:00', '13:00', 'Lundi-Samedi', TRUE, 25.00, TRUE),
(69, 'Balade en scooter dans la vieille ville', 464, 'Vivez l’expérience de la circulation locale à scooter avec un guide.', 8, '16:00', '18:00', 'Tous les jours', TRUE, 20.00, TRUE),
(70, 'Spectacle de marionnettes sur l’eau', 464, 'Assistez à une performance traditionnelle de marionnettes dans un théâtre historique.', 100, '18:00', '19:00', 'Tous les jours', TRUE, 12.00, TRUE),
(71, 'Randonnée au parc national de Ba Vi', 464, 'Échappez à la ville pour une journée nature au cœur de montagnes verdoyantes.', 15, '07:00', '17:00', 'Samedi-Dimanche', TRUE, 35.00, TRUE),
(72, 'Visite guidée sur les traces de l’histoire coloniale', 464, 'Plongez dans le passé colonial de Hanoï à travers ses bâtiments emblématiques.', 20, '10:00', '12:00', 'Lundi-Vendredi', TRUE, 15.00, TRUE),

(73, 'Atelier de fabrication de sushi avec un maître itamae', 226, 'Initiez-vous à l’art du sushi dans une école culinaire tokyoïte.', 12, '10:00', '13:00', 'Mardi-Samedi', TRUE, 55.00, TRUE),
(74, 'Visite guidée des temples d’Asakusa et du quartier historique', 226, 'Plongez dans la tradition japonaise en découvrant les temples et ruelles du vieux Tokyo.', 20, '09:00', '11:30', 'Tous les jours', TRUE, 18.00, TRUE),
(75, 'Soirée karaoké et bars à Shinjuku', 226, 'Découvrez la vie nocturne tokyoïte avec un local entre karaoké, izakaya et bars animés.', 15, '20:00', '00:00', 'Vendredi-Samedi', TRUE, 35.00, TRUE),
(76, 'Balade au parc Ueno et musée national de Tokyo', 226, 'Journée culturelle entre nature et art dans l’un des plus grands parcs de la ville.', 25, '10:00', '14:00', 'Lundi-Dimanche', TRUE, 20.00, TRUE),
(77, 'Excursion au Mont Fuji avec arrêt au lac Kawaguchi', 226, 'Voyage à la journée pour admirer le Mont Fuji et ses paysages depuis Tokyo.', 40, '07:00', '19:00', 'Lundi-Samedi', TRUE, 90.00, TRUE);




INSERT INTO activity_theme (activity_id, theme_id) VALUES
(1, 22), (1, 2),  
(2, 6), (2, 8), 
(3, 6),
(4, 3), (4, 15),
(5, 11), (5, 17), 
(6, 12), (6, 21),
(7, 13), (7, 20), (7, 8),
(8, 3), (8, 16), (8, 9),
(9, 5), (9, 17),
(10, 9), (10, 3), (10, 17),
(11, 7), (11, 1), (11, 6),
(12, 5), (12, 8),
(13, 18), (13, 10),
(14, 24), (14, 19),
(15, 20), (15, 21), (15, 10),
(16, 12), (16, 3),

(22, 1), (22, 10),
(23, 3), (23, 20),
(24, 5), (24, 16),
(25, 7), (25, 6),
(26, 13), (26, 19),
(27, 23), (27, 16),
(28, 17), (28, 10),
(29, 13), (29, 19),
(30, 15), (30, 20),
(31, 22), (31, 16),
(32, 1), (32, 10),
(33, 5), (33, 23),
(34, 3),
(35, 17),
(36, 15), (36, 20),
(37, 1), (37, 16),
(38, 5), (38, 18),
(39, 16), (39, 3),
(40, 10), (40, 20),
(41, 23), (41, 3),
(42, 14), (42, 8),
(43, 15), (43, 3),
(44, 13), (44, 1),
(45, 11), (45, 16),
(46, 5), (46, 23),
(47, 3), (47, 15),
(48, 10), (48, 8),
(49, 6), (49, 4),

(50, 15), (50, 6), (50, 4),
(51, 16), (51, 21), (51, 17),
(52, 13), (52, 20), (52, 8),
(53, 7), (53, 6), (53, 9),
(54, 18), (54, 10),
(55, 5), (55, 17),
(56, 13), (56, 16), (56, 21),
(57, 12), (57, 21),
(58, 13), (58, 8),
(59, 3), (59, 9),
(60, 5), (60, 17),
(61, 10), (61, 18),
(62, 16), (62, 9);
(63, 5), (63, 17), -- Gastronomie, Traditions locales
(64, 4), (64, 22), -- Aventure, Transports touristiques
(65, 3), (65, 16), (65, 21), -- Art et culture, Histoire, Architecture
(66, 18), (66, 3), -- Musique et spectacles, Art et culture
(67, 20), (67, 1), -- Romantique, Promenade

(68, 5), (68, 17), -- Gastronomie, Traditions locales
(69, 4), (69, 22), -- Aventure, Transports touristiques
(70, 18), (70, 17), -- Musique et spectacles, Traditions locales
(71, 6), (71, 23), -- Nature, Excursions
(72, 16), (72, 21), (72, 3), -- Histoire, Architecture, Art et culture

(73, 5), (73, 17), -- Gastronomie, Traditions locales
(74, 16), (74, 3), (74, 21), -- Histoire, Art et culture, Architecture
(75, 10), (75, 18), -- Vie nocturne, Musique et spectacles
(76, 3), (76, 6), -- Art et culture, Nature
(77, 6), (77, 23); -- Nature, Excursions
