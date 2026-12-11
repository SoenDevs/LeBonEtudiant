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
	`telephone` varchar(20),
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
	`lien_portfolio` varchar(255),
	PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS `etudiant_projet` (
	`etudiant_id` int NOT NULL,
	`projet_id` int NOT NULL,
	PRIMARY KEY (`etudiant_id`, `projet_id`)
);
CREATE TABLE IF NOT EXISTS `question` (
	`id` int AUTO_INCREMENT NOT NULL,
	`ordre` int NOT NULL,
	`texte` varchar(255) NOT NULL,
	PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS `reponse` (
	`id` int AUTO_INCREMENT NOT NULL,
	`question_id` int NOT NULL,
	`texte` varchar(255) NOT NULL,
	`specialite_id` int,
	`niveau_conseille` enum('B1','B2'),
	`contrat_conseille` enum('stage','alternance'),
	PRIMARY KEY (`id`)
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
ALTER TABLE `reponse` ADD CONSTRAINT `fk_reponse_question_id` FOREIGN KEY (`question_id`) REFERENCES `question` (`id`) ON DELETE CASCADE;
ALTER TABLE `reponse` ADD CONSTRAINT `fk_reponse_specialite_id` FOREIGN KEY (`specialite_id`) REFERENCES `specialite` (`id`);
ALTER TABLE `demande_contact` ADD CONSTRAINT `fk_demande_contact_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE SET NULL;
ALTER TABLE `utilisateur` ADD CONSTRAINT `fk_utilisateur_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE;

INSERT INTO `specialite` (`nom`, `couleur`) VALUES
	('Création / Design', '#E91E8C'),
	('Développement Web', '#1E6FE9'),
	('Marketing Digital', '#1EC8C8');