USE imdb_co;
 
INSERT IGNORE INTO categories (nom) VALUES
('Action'),
('Drama');
 
INSERT IGNORE INTO realisateurs (prenom, nom) VALUES
('Christopher', 'Nolan'),
('George',      'Miller'),
('Chad',        'Stahelski'),
('John',        'McTiernan'),
('Lana',        'Wachowski'),
('Ridley',      'Scott'),
('Christopher', 'McQuarrie'),
('Joseph',      'Kosinski'),
('Joss',        'Whedon'),
('Frank',       'Darabont'),
('Francis Ford','Coppola'),
('Steven',      'Spielberg'),
('Robert',      'Zemeckis'),
('Martin',      'Scorsese'),
('Ron',         'Howard'),
('Steve',       'McQueen'),
('Gus',         'Van Sant');
 
INSERT IGNORE INTO acteurs (prenom, nom) VALUES
('Leonardo',     'DiCaprio'),
('Joseph',       'Gordon-Levitt'),
('Elliot',       'Page'),
('Christian',    'Bale'),
('Heath',        'Ledger'),
('Aaron',        'Eckhart'),
('Tom',          'Hardy'),
('Charlize',     'Theron'),
('Keanu',        'Reeves'),
('Michael',      'Nyqvist'),
('Bruce',        'Willis'),
('Alan',         'Rickman'),
('Laurence',     'Fishburne'),
('Carrie-Anne',  'Moss'),
('Russell',      'Crowe'),
('Joaquin',      'Phoenix'),
('Tom',          'Cruise'),
('Henry',        'Cavill'),
('Miles',        'Teller'),
('Robert Downey','Jr.'),
('Chris',        'Evans'),
('Scarlett',     'Johansson'),
('Tim',          'Robbins'),
('Morgan',       'Freeman'),
('Marlon',       'Brando'),
('Al',           'Pacino'),
('James',        'Caan'),
('Liam',         'Neeson'),
('Ben',          'Kingsley'),
('Ralph',        'Fiennes'),
('Tom',          'Hanks'),
('Robin',        'Wright'),
('Matt',         'Damon'),
('Jack',         'Nicholson'),
('Ed',           'Harris'),
('Jennifer',     'Connelly'),
('Chiwetel',     'Ejiofor'),
('Michael',      'Fassbender'),
('Michael Clarke','Duncan'),
('Robin',        'Williams'),
('Ben',          'Affleck'),
('Matthew',      'McConaughey'),
('Anne',         'Hathaway'),
('Jessica',      'Chastain');
 
INSERT IGNORE INTO films (titre, description, prix, image, annee, duree, categorie_id, realisateur_id) VALUES
('Inception',
 'Un voleur expert pénètre les rêves de ses cibles pour leur dérober des secrets. Il reçoit une mission impossible : implanter une idée dans un esprit.',
 9.99, 'inception.jpg', 2010, 148, 1, 1),
 
('The Dark Knight',
 'Batman fait face à son ennemi le plus redoutable : le Joker, un criminel anarchiste déterminé à semer le chaos dans Gotham City.',
 8.99, 'dark_knight.jpg', 2008, 152, 1, 1),
 
('Mad Max: Fury Road',
 'Dans un monde post-apocalyptique, Max s\'allie à Furiosa pour fuir un seigneur de guerre tyrannique à travers le désert.',
 7.99, 'mad_max.jpg', 2015, 120, 1, 2),
 
('John Wick',
 'Un ancien tueur à gages sort de sa retraite pour venger la mort de son chien, dernier souvenir de sa femme disparue.',
 8.49, 'john_wick.jpg', 2014, 101, 1, 3),
 
('Die Hard',
 'Un policier new-yorkais se retrouve seul contre un groupe de terroristes qui ont pris en otage un gratte-ciel de Los Angeles.',
 6.99, 'die_hard.jpg', 1988, 131, 1, 4),
 
('The Matrix',
 'Un programmeur informatique découvre que la réalité dans laquelle il vit n\'est qu\'une simulation créée par des machines.',
 7.99, 'matrix.jpg', 1999, 136, 1, 5),
 
('Gladiator',
 'Un général romain trahi et réduit en esclavage devient gladiateur et cherche à se venger de l\'empereur qui a massacré sa famille.',
 7.49, 'gladiator.jpg', 2000, 155, 1, 6),
 
('Mission: Impossible — Fallout',
 'Ethan Hunt et son équipe doivent récupérer des matières nucléaires volées avant qu\'elles ne soient utilisées pour déclencher une catastrophe mondiale.',
 9.49, 'mi_fallout.jpg', 2018, 147, 1, 7),
 
('Top Gun: Maverick',
 'Le légendaire Pete Mitchell est de retour pour entraîner une nouvelle génération de pilotes pour une mission suicidaire.',
 10.99, 'top_gun.jpg', 2022, 130, 1, 8),
 
('The Avengers',
 'Les plus grands super-héros Marvel s\'unissent pour empêcher Loki et une armée extraterrestre de conquérir la Terre.',
 8.99, 'avengers.jpg', 2012, 143, 1, 9),
 
('The Shawshank Redemption',
 'Condamné à tort pour meurtre, un banquier noue une amitié profonde avec un détenu chevronné dans la dure prison de Shawshank.',
 8.99, 'shawshank.jpg', 1994, 142, 2, 10),
 
('The Godfather',
 'Le patriarche d\'une puissante famille mafieuse new-yorkaise transfère le contrôle de son empire à son fils réticent.',
 9.99, 'godfather.jpg', 1972, 175, 2, 11),
 
('Schindler\'s List',
 'Pendant la Seconde Guerre mondiale, un industriel allemand sauve plus de mille Juifs polonais de l\'Holocauste en les employant dans ses usines.',
 9.49, 'schindler.jpg', 1993, 195, 2, 12),
 
('Forrest Gump',
 'Retracez la vie extraordinaire de Forrest Gump, un homme simple d\'Alabama qui se retrouve mêlé aux grands événements du XXe siècle.',
 7.99, 'forrest_gump.jpg', 1994, 142, 2, 13),
 
('The Departed',
 'Deux taupes — l\'une dans la police, l\'autre dans la mafia — tentent de se démasquer mutuellement dans les rues de Boston.',
 8.49, 'departed.jpg', 2006, 151, 2, 14),
 
('A Beautiful Mind',
 'L\'histoire vraie du mathématicien John Nash, génie tourmenté par la schizophrénie, qui finit par recevoir le Prix Nobel d\'économie.',
 7.49, 'beautiful_mind.jpg', 2001, 135, 2, 15),
 
('12 Years a Slave',
 'Basé sur des faits réels : un homme libre du Nord est kidnappé et vendu comme esclave dans les plantations du Sud.',
 8.99, '12_years.jpg', 2013, 134, 2, 16),
 
('The Green Mile',
 'Dans le couloir de la mort des années 30, un gardien de prison fait la rencontre de John Coffey, un géant doux doté de pouvoirs surnaturels.',
 7.99, 'green_mile.jpg', 1999, 188, 2, 10),
 
('Good Will Hunting',
 'Will Hunting, un jeune prodige des maths qui travaille comme agent d\'entretien à Harvard, est suivi par un psychologue qui va changer sa vie.',
 7.49, 'good_will.jpg', 1997, 126, 2, 17),
 
('Interstellar',
 'Un groupe d\'astronautes voyage à travers un trou de ver à la recherche d\'une nouvelle planète habitable pour sauver l\'humanité.',
 10.99, 'interstellar.jpg', 2014, 169, 2, 1);
 
INSERT IGNORE INTO film_acteur (film_id, acteur_id) VALUES
(1, 1), (1, 2), (1, 3),
(2, 4), (2, 5), (2, 6),
(3, 7), (3, 8),
(4, 9), (4, 10),
(5, 11), (5, 12),
(6, 9), (6, 13), (6, 14),
(7, 15), (7, 16),
(8, 17), (8, 18),
(9, 17), (9, 19),
(10, 20), (10, 21), (10, 22),
(11, 23), (11, 24),
(12, 25), (12, 26), (12, 27),
(13, 28), (13, 29), (13, 30),
(14, 31), (14, 32),
(15, 1), (15, 33), (15, 34),
(16, 15), (16, 35), (16, 36),
(17, 37), (17, 38),
(18, 31), (18, 39),
(19, 33), (19, 40), (19, 41),
(20, 42), (20, 43), (20, 44);
