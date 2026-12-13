CREATE TABLE IF NOT EXISTS `specialite` (
	`id` int AUTO_INCREMENT NOT NULL,
	`nom` varchar(50) NOT NULL,
	`couleur` varchar(7) NOT NULL,
	PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS `etudiant` (
	`id` int AUTO_INCREMENT NOT NULL,
	`prenom` varchar(50) NOT NULL,
	`nom` varchar(50) NOT NULL,
	`photo` varchar(255),
	`niveau` enum('B1','B2') NOT NULL,
	`contrat` enum('stage','alternance') NOT NULL,
	`accroche` varchar(255),
	`portfolio_url` varchar(255),
	`email` varchar(150),
	`email_public` tinyint(1) NOT NULL DEFAULT 0,
	`telephone` varchar(20),
	`statut` enum('disponible','en_discussion','occupe') NOT NULL DEFAULT 'disponible',
	`specialite_id` int NOT NULL,
	PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS `competence` (
	`id` int AUTO_INCREMENT NOT NULL,
	`nom` varchar(100) NOT NULL,
	PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS `logiciel` (
	`id` int AUTO_INCREMENT NOT NULL,
	`nom` varchar(100) NOT NULL,
	`icone` varchar(255),
	PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS `etudiant_competence` (
	`etudiant_id` int NOT NULL,
	`competence_id` int NOT NULL,
	PRIMARY KEY (`etudiant_id`, `competence_id`)
);
CREATE TABLE IF NOT EXISTS `etudiant_logiciel` (
	`etudiant_id` int NOT NULL,
	`logiciel_id` int NOT NULL,
	PRIMARY KEY (`etudiant_id`, `logiciel_id`)
);
CREATE TABLE IF NOT EXISTS `projet` (
	`id` int AUTO_INCREMENT NOT NULL,
	`titre` varchar(150) NOT NULL,
	`groupe` varchar(100),
	`date_projet` date,
	`accroche` varchar(255),
	`image` varchar(255),
	`lien_portfolio` varchar(255),
	PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS `etudiant_projet` (
	`etudiant_id` int NOT NULL,
	`projet_id` int NOT NULL,
	`role_projet` varchar(100),
	PRIMARY KEY (`etudiant_id`, `projet_id`)
);
CREATE TABLE IF NOT EXISTS `demande_contact` (
	`id` int AUTO_INCREMENT NOT NULL,
	`nom` varchar(100) NOT NULL,
	`entreprise` varchar(100),
	`email` varchar(150) NOT NULL,
	`telephone` varchar(20),
	`message` text,
	`date_demande` datetime DEFAULT CURRENT_TIMESTAMP,
	`etudiant_id` int,
	PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS `utilisateur` (
	`id` int AUTO_INCREMENT NOT NULL,
	`email` varchar(150) NOT NULL UNIQUE,
	`mot_de_passe` varchar(255) NOT NULL,
	`role` enum('admin','etudiant') NOT NULL,
	`etudiant_id` int UNIQUE,
	PRIMARY KEY (`id`)
);
ALTER TABLE `etudiant` ADD CONSTRAINT `fk_etudiant_specialite_id` FOREIGN KEY (`specialite_id`) REFERENCES `specialite` (`id`);
ALTER TABLE `etudiant_competence` ADD CONSTRAINT `fk_etudiant_competence_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE;
ALTER TABLE `etudiant_competence` ADD CONSTRAINT `fk_etudiant_competence_competence_id` FOREIGN KEY (`competence_id`) REFERENCES `competence` (`id`) ON DELETE CASCADE;
ALTER TABLE `etudiant_logiciel` ADD CONSTRAINT `fk_etudiant_logiciel_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE;
ALTER TABLE `etudiant_logiciel` ADD CONSTRAINT `fk_etudiant_logiciel_logiciel_id` FOREIGN KEY (`logiciel_id`) REFERENCES `logiciel` (`id`) ON DELETE CASCADE;
ALTER TABLE `etudiant_projet` ADD CONSTRAINT `fk_etudiant_projet_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE;
ALTER TABLE `etudiant_projet` ADD CONSTRAINT `fk_etudiant_projet_projet_id` FOREIGN KEY (`projet_id`) REFERENCES `projet` (`id`) ON DELETE CASCADE;
ALTER TABLE `demande_contact` ADD CONSTRAINT `fk_demande_contact_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE SET NULL;
ALTER TABLE `utilisateur` ADD CONSTRAINT `fk_utilisateur_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE;

SET NAMES utf8mb4;

INSERT INTO `specialite` (`id`, `nom`, `couleur`) VALUES
	(1, 'Création / Design', '#E91E8C'),
	(2, 'Développement Web', '#1E6FE9'),
	(3, 'Marketing Digital', '#1EC8C8');

INSERT INTO `competence` (`id`, `nom`) VALUES
	(1, 'Maquettage UI'),
	(2, 'Identité visuelle'),
	(3, 'Illustration'),
	(4, 'Motion design'),
	(5, 'Intégration HTML/CSS'),
	(6, 'JavaScript'),
	(7, 'PHP / MySQL'),
	(8, 'React'),
	(9, 'Responsive design'),
	(10, 'Accessibilité web'),
	(11, 'SEO'),
	(12, 'Community management'),
	(13, 'Rédaction web'),
	(14, 'Publicité en ligne'),
	(15, 'Analyse de données'),
	(16, 'Photographie');

INSERT INTO `logiciel` (`id`, `nom`, `icone`) VALUES
	(1, 'Figma', 'img/logiciels/figma.svg'),
	(2, 'Photoshop', 'img/logiciels/photoshop.svg'),
	(3, 'Illustrator', 'img/logiciels/illustrator.svg'),
	(4, 'InDesign', 'img/logiciels/indesign.svg'),
	(5, 'After Effects', 'img/logiciels/after-effects.svg'),
	(6, 'Premiere Pro', 'img/logiciels/premiere-pro.svg'),
	(7, 'VS Code', 'img/logiciels/vs-code.svg'),
	(8, 'GitHub', 'img/logiciels/github.svg'),
	(9, 'WordPress', 'img/logiciels/wordpress.svg'),
	(10, 'Canva', 'img/logiciels/canva.svg'),
	(11, 'Google Analytics', 'img/logiciels/google-analytics.svg'),
	(12, 'Meta Business Suite', 'img/logiciels/meta-business-suite.svg'),
	(13, 'Notion', 'img/logiciels/notion.svg'),
	(14, 'Trello', 'img/logiciels/trello.svg'),
	(15, 'Blender', 'img/logiciels/blender.svg');

INSERT INTO `etudiant` (`id`, `prenom`, `nom`, `photo`, `niveau`, `contrat`, `accroche`, `portfolio_url`, `email`, `telephone`, `statut`, `specialite_id`) VALUES
	(1, 'Léa', 'Bernard', 'img/etudiants/lea-bernard.jpg', 'B1', 'stage', 'Je transforme vos maquettes en sites rapides et accessibles.', 'https://portfolio.example.com/lea-bernard', 'lea.bernard@etudiant.example.com', '06 91 24 13 45', 'disponible', 2),
	(2, 'Hugo', 'Martin', 'img/etudiants/hugo-martin.jpg', 'B2', 'alternance', 'Développeur full-stack junior, à l''aise du front à la base de données.', 'https://portfolio.example.com/hugo-martin', 'hugo.martin@etudiant.example.com', '06 41 38 27 23', 'en_discussion', 2),
	(3, 'Inès', 'Petit', 'img/etudiants/ines-petit.jpg', 'B1', 'stage', 'Des visuels qui donnent envie : logos, affiches et réseaux sociaux.', 'https://portfolio.example.com/ines-petit', 'ines.petit@etudiant.example.com', NULL, 'disponible', 1),
	(4, 'Yanis', 'Robert', 'img/etudiants/yanis-robert.jpg', 'B2', 'alternance', 'UI designer passionné par les interfaces simples et efficaces.', 'https://portfolio.example.com/yanis-robert', 'yanis.robert@etudiant.example.com', '06 96 79 21 85', 'occupe', 1),
	(5, 'Chloé', 'Richard', 'img/etudiants/chloe-richard.jpg', 'B2', 'stage', 'Je fais grandir votre communauté et votre visibilité en ligne.', 'https://portfolio.example.com/chloe-richard', 'chloe.richard@etudiant.example.com', '06 64 14 13 21', 'disponible', 3),
	(6, 'Nathan', 'Durand', 'img/etudiants/nathan-durand.jpg', 'B1', 'alternance', 'Curieux et organisé, je booste votre présence sur les réseaux.', 'https://portfolio.example.com/nathan-durand', 'nathan.durand@etudiant.example.com', NULL, 'disponible', 3),
	(7, 'Sarah', 'Dubois', 'img/etudiants/sarah-dubois.jpg', 'B1', 'stage', 'Motion design et vidéos courtes pour vos campagnes.', 'https://portfolio.example.com/sarah-dubois', 'sarah.dubois@etudiant.example.com', '06 37 39 74 87', 'en_discussion', 1),
	(8, 'Lucas', 'Moreau', 'img/etudiants/lucas-moreau.jpg', 'B2', 'stage', 'Intégrateur rigoureux, je livre du code propre et documenté.', 'https://portfolio.example.com/lucas-moreau', 'lucas.moreau@etudiant.example.com', '06 13 81 35 93', 'disponible', 2),
	(9, 'Emma', 'Laurent', 'img/etudiants/emma-laurent.jpg', 'B2', 'alternance', 'Stratégie digitale, SEO et campagnes payantes : je pilote vos résultats.', 'https://portfolio.example.com/emma-laurent', 'emma.laurent@etudiant.example.com', NULL, 'occupe', 3),
	(10, 'Rayan', 'Simon', 'img/etudiants/rayan-simon.jpg', 'B1', 'stage', 'Je découvre React et j''adore résoudre des problèmes concrets.', 'https://portfolio.example.com/rayan-simon', 'rayan.simon@etudiant.example.com', '06 99 79 63 38', 'disponible', 2),
	(11, 'Manon', 'Michel', 'img/etudiants/manon-michel.jpg', 'B1', 'alternance', 'Photographie et retouche pour sublimer vos produits.', 'https://portfolio.example.com/manon-michel', 'manon.michel@etudiant.example.com', '06 67 85 45 10', 'disponible', 1),
	(12, 'Adam', 'Lefebvre', 'img/etudiants/adam-lefebvre.jpg', 'B2', 'alternance', 'Spécialisé WordPress et PHP, je débloque vos projets web.', 'https://portfolio.example.com/adam-lefebvre', 'adam.lefebvre@etudiant.example.com', NULL, 'en_discussion', 2),
	(13, 'Jade', 'Leroy', 'img/etudiants/jade-leroy.jpg', 'B1', 'stage', 'Rédaction web et contenus qui convertissent.', 'https://portfolio.example.com/jade-leroy', 'jade.leroy@etudiant.example.com', '06 30 99 64 53', 'disponible', 3),
	(14, 'Tom', 'Roux', 'img/etudiants/tom-roux.jpg', 'B2', 'stage', 'Du croquis à la 3D, je donne vie à vos idées.', 'https://portfolio.example.com/tom-roux', 'tom.roux@etudiant.example.com', '06 45 29 37 53', 'disponible', 1),
	(15, 'Camille', 'David', 'img/etudiants/camille-david.jpg', 'B1', 'alternance', 'Accessibilité et responsive : un site pour tous les écrans.', 'https://portfolio.example.com/camille-david', 'camille.david@etudiant.example.com', NULL, 'occupe', 2);

INSERT INTO `etudiant_competence` (`etudiant_id`, `competence_id`) VALUES
	(1, 5),
	(1, 6),
	(1, 9),
	(1, 10),
	(2, 5),
	(2, 6),
	(2, 7),
	(2, 8),
	(3, 2),
	(3, 3),
	(3, 1),
	(4, 1),
	(4, 9),
	(4, 10),
	(4, 2),
	(5, 12),
	(5, 13),
	(5, 11),
	(6, 12),
	(6, 13),
	(6, 14),
	(7, 4),
	(7, 3),
	(7, 16),
	(8, 5),
	(8, 9),
	(8, 10),
	(8, 11),
	(9, 11),
	(9, 14),
	(9, 15),
	(10, 6),
	(10, 8),
	(10, 5),
	(11, 16),
	(11, 2),
	(11, 3),
	(12, 7),
	(12, 5),
	(12, 11),
	(13, 13),
	(13, 11),
	(13, 12),
	(14, 3),
	(14, 4),
	(14, 1),
	(15, 9),
	(15, 10),
	(15, 5);

INSERT INTO `etudiant_logiciel` (`etudiant_id`, `logiciel_id`) VALUES
	(1, 7),
	(1, 8),
	(1, 1),
	(2, 7),
	(2, 8),
	(2, 9),
	(3, 2),
	(3, 3),
	(3, 1),
	(4, 1),
	(4, 2),
	(4, 3),
	(5, 12),
	(5, 10),
	(5, 11),
	(6, 12),
	(6, 10),
	(6, 13),
	(7, 5),
	(7, 6),
	(7, 2),
	(8, 7),
	(8, 8),
	(8, 1),
	(9, 11),
	(9, 12),
	(9, 13),
	(10, 7),
	(10, 8),
	(10, 14),
	(11, 2),
	(11, 4),
	(11, 10),
	(12, 9),
	(12, 7),
	(12, 8),
	(13, 13),
	(13, 10),
	(13, 9),
	(14, 15),
	(14, 3),
	(14, 1),
	(15, 7),
	(15, 1),
	(15, 8);

INSERT INTO `projet` (`id`, `titre`, `groupe`, `date_projet`, `accroche`, `image`, `lien_portfolio`) VALUES
	(1, 'Refonte du site de la boulangerie Pain Doré', NULL, '2026-03-14', 'Site vitrine responsive réalisé en HTML/CSS/JS.', 'img/projets/refonte-du-site-de-la-boulangerie-pain-dore.jpg', 'https://portfolio.example.com/projets/refonte-du-site-de-la-boulangerie-pain-dore'),
	(2, 'Application de gestion de stock', 'Groupe Alpha', '2026-06-20', 'Application PHP/MySQL avec tableau de bord.', 'img/projets/application-de-gestion-de-stock.jpg', 'https://portfolio.example.com/projets/application-de-gestion-de-stock'),
	(3, 'Identité visuelle du festival Sons d''Hiver', NULL, '2026-01-30', 'Logo, affiches et déclinaisons réseaux sociaux.', 'img/projets/identite-visuelle-du-festival-sons-d-hiver.jpg', 'https://portfolio.example.com/projets/identite-visuelle-du-festival-sons-d-hiver'),
	(4, 'Maquette de l''appli mobile FitMove', 'Groupe Bêta', '2026-05-10', 'Parcours utilisateur et UI complète sur Figma.', 'img/projets/maquette-de-l-appli-mobile-fitmove.jpg', 'https://portfolio.example.com/projets/maquette-de-l-appli-mobile-fitmove'),
	(5, 'Campagne Instagram pour un café local', NULL, '2026-04-02', 'Calendrier éditorial et +40 % d''abonnés en un mois.', 'img/projets/campagne-instagram-pour-un-cafe-local.jpg', 'https://portfolio.example.com/projets/campagne-instagram-pour-un-cafe-local'),
	(6, 'Stratégie SEO d''un e-commerce de thé', 'Groupe Gamma', '2026-06-05', 'Audit, mots-clés et plan d''action.', 'img/projets/strategie-seo-d-un-e-commerce-de-the.jpg', 'https://portfolio.example.com/projets/strategie-seo-d-un-e-commerce-de-the'),
	(7, 'Vidéo motion de présentation de La Manu', NULL, '2026-02-18', 'Animation de 45 secondes pour les réseaux.', 'img/projets/video-motion-de-presentation-de-la-manu.jpg', 'https://portfolio.example.com/projets/video-motion-de-presentation-de-la-manu'),
	(8, 'Portfolio interactif en React', NULL, '2026-05-28', 'Site personnel avec filtres de projets.', 'img/projets/portfolio-interactif-en-react.jpg', 'https://portfolio.example.com/projets/portfolio-interactif-en-react'),
	(9, 'Shooting produit pour une marque de bougies', NULL, '2026-03-22', 'Photos retouchées pour boutique en ligne.', 'img/projets/shooting-produit-pour-une-marque-de-bougies.jpg', 'https://portfolio.example.com/projets/shooting-produit-pour-une-marque-de-bougies'),
	(10, 'Site WordPress d''une association sportive', 'Groupe Delta', '2026-04-15', 'Thème personnalisé et agenda des matchs.', 'img/projets/site-wordpress-d-une-association-sportive.jpg', 'https://portfolio.example.com/projets/site-wordpress-d-une-association-sportive');

INSERT INTO `etudiant_projet` (`etudiant_id`, `projet_id`, `role_projet`) VALUES
	(1, 1, 'Développeuse front'),
	(2, 2, 'Développeur back-end'),
	(8, 2, 'Intégrateur'),
	(12, 2, 'Développeur WordPress'),
	(3, 3, 'Directrice artistique'),
	(4, 4, 'UI designer'),
	(14, 4, 'Designer 3D'),
	(5, 5, 'Community manager'),
	(9, 6, 'Chef de projet SEO'),
	(13, 6, 'Rédactrice SEO'),
	(7, 7, 'Motion designer'),
	(10, 8, 'Développeur React'),
	(11, 9, 'Photographe'),
	(12, 10, 'Développeur WordPress'),
	(15, 10, 'Intégratrice'),
	(6, 10, 'Chargé de communication');

INSERT INTO `demande_contact` (`nom`, `entreprise`, `email`, `telephone`, `message`, `date_demande`, `etudiant_id`) VALUES
	('Thomas Moreau', 'Moreau Menuiserie', 't.moreau@entreprise.example.com', '06 12 34 56 78', 'Bonjour, je cherche un alternant pour refaire notre site web.', '2026-12-08 09:15:00', 2),
	('Claire Fontaine', 'Agence Horizon', 'c.fontaine@horizon.example.com', '07 98 76 54 32', 'Nous aurions besoin d''un stagiaire en design pour 2 mois.', '2026-12-09 14:02:00', 4),
	('Marc Girard', 'Boulangerie Girard', 'contact@boulangerie.example.com', NULL, 'Pouvez-vous m''aider à animer mes réseaux sociaux ?', '2026-12-09 17:45:00', NULL),
	('Sophie Lambert', 'TechNova', 's.lambert@technova.example.com', '01 23 45 67 89', 'Profil de Léa très intéressant, pouvons-nous convenir d''un RDV ?', '2026-12-10 10:30:00', 1),
	('Karim Benali', 'Benali Immobilier', 'k.benali@immo.example.com', '06 55 44 33 22', 'Je cherche quelqu''un pour la publicité en ligne.', '2026-12-10 16:20:00', 9),
	('Julie Mercier', 'Studio Mercier', 'julie@studio.example.com', NULL, 'Bonjour, quelles sont les dates de stage possibles ?', '2026-12-11 08:50:00', NULL);

INSERT INTO `utilisateur` (`email`, `mot_de_passe`, `role`, `etudiant_id`) VALUES
	('admin@lamanu.example.com', '$2y$10$nnHYhQoRwRWRrlPFqHTHteTJVAGl4DNdWeCg89jun3GLJk6VKnIAm', 'admin', NULL),
	('lea.bernard@etudiant.example.com', '$2y$10$luLkg8kAf8jf0Th4R0fB/.kHH2hXPLzK127bWdXmFLwZyPeis.N3m', 'etudiant', 1),
	('hugo.martin@etudiant.example.com', '$2y$10$JMjYrnrPEWxkhmPDzsStSujFzturcuUWP6RvE772D9Vjb8T0eHRLi', 'etudiant', 2),
	('ines.petit@etudiant.example.com', '$2y$10$EWkaSbse.pFR.RiDUrwes.1UTx7L07Iy.sumWyh9SOmwBj2aDKcyq', 'etudiant', 3),
	('yanis.robert@etudiant.example.com', '$2y$10$GmR762xzjCgHXbi/cx7T5eghbiDAxBZYO75yoVemXEFeq0WWZcQni', 'etudiant', 4),
	('chloe.richard@etudiant.example.com', '$2y$10$Mhiwm5vcnvYcr7CpeyJks.g.pge1dxGZwFjOd8bReLWBGJBa6x/be', 'etudiant', 5);