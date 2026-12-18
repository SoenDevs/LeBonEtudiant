-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : mysql
-- Généré le : ven. 18 déc. 2026 à 08:14
-- Version du serveur : 26.10.0
-- Version de PHP : 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `database`
--

-- --------------------------------------------------------

--
-- Structure de la table `competence`
--

CREATE TABLE `competence` (
  `id` int NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `competence`
--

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
(16, 'Photographie'),
(17, 'HTML'),
(18, 'CSS'),
(19, 'MYSQL'),
(20, 'PHP'),
(21, 'SCSS'),
(22, 'WordPress'),
(23, 'git / Github');

-- --------------------------------------------------------

--
-- Structure de la table `etudiant`
--

CREATE TABLE `etudiant` (
  `id` int NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `niveau` enum('B1','B2') NOT NULL,
  `contrat` enum('stage','alternance') NOT NULL,
  `accroche` varchar(255) DEFAULT NULL,
  `portfolio_url` varchar(255) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `email_public` tinyint(1) NOT NULL DEFAULT '0',
  `telephone` varchar(20) DEFAULT NULL,
  `statut` enum('disponible','en_discussion','occupe') NOT NULL DEFAULT 'disponible',
  `specialite_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `etudiant`
--

INSERT INTO `etudiant` (`id`, `prenom`, `nom`, `photo`, `niveau`, `contrat`, `accroche`, `portfolio_url`, `email`, `email_public`, `telephone`, `statut`, `specialite_id`) VALUES
(16, 'Soen', 'Audran', 'img/etudiants/6b214da0c9d4f.png', 'B2', 'alternance', 'Coder l\'avenir un pixel a la fois...', 'https://portfolio.soendev.fr/', 'soena.dev@gmail.com', 0, NULL, 'disponible', 2),
(17, 'Nila', 'Ozanne', 'img/etudiants/6b20fe713ff82.jpeg', 'B2', 'alternance', 'Hey ! Moi c\'est Nilâ, étudiante à La Manu en création numérique & Web design. Créative en UX/UI, je me spécialise dans la création d\'univers visuels colorés et intuitifs.', 'https://nilao.students-talents.fr/', 'nila.ozanne@gmail.com', 0, NULL, 'disponible', 1),
(18, 'Hugo', 'Degrotte', 'img/etudiants/6b20fa7be3b15.jpeg', 'B2', 'alternance', 'Tout grand projet commence par un premier trait.', 'https://hugo.students-talents.fr/', 'hugo.dgte@gmail.com', 0, NULL, 'disponible', 2),
(19, 'Rapahel', 'Turchi', 'img/etudiants/6b20fee69e042.png', 'B2', 'alternance', 'Passionné par le développement front-end et back-end, je conçois des applications web modernes, ergonomiques et performantes.', 'https://portfolio.raphael-turchi.fr/index.html', 'taphael.turchi12@gmail.com', 0, NULL, 'disponible', 2),
(20, 'Bertrand', 'Vigogne', 'img/etudiants/IMG_6568.jpg', 'B2', 'alternance', 'Curieux et rigoureux, je m\'investis pleinement dans tout ce que j\'entreprends.', 'https://astrw.me/', 'beber@gmail.com', 0, NULL, 'disponible', 1),
(21, 'Lucas', 'Druart', NULL, 'B1', 'stage', NULL, NULL, 'lucasdruart.pro@gmail.com', 0, NULL, 'disponible', 1);

-- --------------------------------------------------------

--
-- Structure de la table `etudiant_competence`
--

CREATE TABLE `etudiant_competence` (
  `etudiant_id` int NOT NULL,
  `competence_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `etudiant_competence`
--

INSERT INTO `etudiant_competence` (`etudiant_id`, `competence_id`) VALUES
(16, 5),
(18, 5),
(16, 6),
(18, 6),
(16, 7),
(18, 7),
(16, 9),
(16, 10),
(16, 21),
(18, 21),
(16, 22),
(18, 22),
(16, 23),
(18, 23);

-- --------------------------------------------------------

--
-- Structure de la table `etudiant_logiciel`
--

CREATE TABLE `etudiant_logiciel` (
  `etudiant_id` int NOT NULL,
  `logiciel_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `etudiant_logiciel`
--

INSERT INTO `etudiant_logiciel` (`etudiant_id`, `logiciel_id`) VALUES
(16, 1),
(18, 1),
(16, 2),
(18, 2),
(18, 3),
(16, 7),
(16, 8),
(18, 8),
(16, 9),
(16, 14),
(16, 15),
(18, 15);

-- --------------------------------------------------------

--
-- Structure de la table `etudiant_projet`
--

CREATE TABLE `etudiant_projet` (
  `etudiant_id` int NOT NULL,
  `projet_id` int NOT NULL,
  `role_projet` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `etudiant_projet`
--

INSERT INTO `etudiant_projet` (`etudiant_id`, `projet_id`, `role_projet`) VALUES
(16, 12, NULL),
(16, 18, NULL),
(16, 19, NULL),
(16, 20, NULL),
(17, 12, NULL),
(17, 14, NULL),
(17, 15, NULL),
(17, 16, NULL),
(18, 11, NULL),
(18, 12, NULL),
(18, 13, NULL),
(19, 12, NULL),
(19, 17, NULL),
(20, 21, NULL),
(20, 22, NULL),
(20, 23, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `logiciel`
--

CREATE TABLE `logiciel` (
  `id` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `icone` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `logiciel`
--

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

-- --------------------------------------------------------

--
-- Structure de la table `projet`
--

CREATE TABLE `projet` (
  `id` int NOT NULL,
  `titre` varchar(150) NOT NULL,
  `groupe` varchar(100) DEFAULT NULL,
  `date_projet` date DEFAULT NULL,
  `accroche` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `lien_portfolio` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `projet`
--

INSERT INTO `projet` (`id`, `titre`, `groupe`, `date_projet`, `accroche`, `image`, `lien_portfolio`) VALUES
(11, 'Ride\'n\'Vibe', NULL, '2025-11-01', 'Ce projet explore la synergie entre la logistique de transport et l\'expérience festive, avec un focus sur le design, la gestion des profils et le prototypage de flux utilisateurs complexes sur Figma.', 'img/projets/6b20fb1fed4db.webp', 'https://hugo.students-talents.fr/projets/ride-n-vibe'),
(12, 'Dressly', NULL, '2026-01-01', 'Le site interroge une API météo pour obtenir les prévisions locales et les compare à votre garde-robe enregistrée.', 'img/projets/6b20fb5b0cb6d.webp', 'https://hugo.students-talents.fr/projets/dressly'),
(13, 'Portfolio V1', NULL, '2026-02-01', 'Pour la création de mon premier portfolio, j’ai débuté par la conception d’une maquette complète sur Figma, en travaillant sur l’identité visuelle, l’ergonomie et l’expérience utilisateur (UX/UI).', 'img/projets/6b20fc52387a1.webp', 'https://hugo.students-talents.fr/projets/portfolio-v1'),
(14, 'Mockup tasse', NULL, '2025-12-01', 'Création d\'un mockup complet alliant dessin vectoriel sur Illustrator et mise en situation sur Photoshop. Projet axé sur la maîtrise avancée de la suite Adobe pour produire des visuels haute fidélité destinés à des présentations pro.', 'img/projets/6b20fda49928f.png', NULL),
(15, 'Farm to table', NULL, '2025-12-05', 'Création d\'un packaging pour de nouveaux parfums de cookies, en cohérence avec la gamme existante. Travail axé sur les coloris et l\'impact visuel en rayon pour capter l\'attention des consommateurs.', 'img/projets/6b20fdd3eac15.png', NULL),
(16, 'IKEA', NULL, '2026-11-01', NULL, 'img/projets/RenderImg.png', NULL),
(17, 'Le Monde', NULL, '2026-02-15', 'Le Monde est un projet fictif réalisé en binôme durant ma première année de Bachelor, où l\'on devait créer un site utilisant les flux RSS du journal Le Monde.', 'img/projets/6b20ff94bc33d.png', 'https://portfolio.raphael-turchi.fr/assets/page/projets.html?id=3'),
(18, 'Aikographic PortFolio', NULL, '2026-05-01', 'Développement du portfolio d’Aikographic à partir d’une maquette Figma fournie, avec une intégration fidèle du design, une optimisation responsive et une attention particulière portée à l’expérience utilisateur.', 'img/projets/6b210038b4a28.webp', 'https://portfolio.soendev.fr/project-info/13'),
(19, 'Astrw PortFolio', NULL, '2026-03-01', 'Création d’un portfolio web en intégrant fidèlement une maquette Figma fournie, avec une attention particulière portée au design, à l’ergonomie et à l’expérience utilisateur.', 'img/projets/6b2100703130e.webp', 'https://portfolio.soendev.fr/project-info/11'),
(20, 'TravelCorp', NULL, '2025-11-01', 'Maquette d\'agence de voyage fictive.', 'img/projets/6b2100c334b29.jpeg', 'https://portfolio.soendev.fr/project-info/2'),
(21, 'Prototype de porte-clé en 3D', NULL, '2026-12-01', 'J\'ai créé un personnage en 3D que j\'ai ensuite décliné en porte clé et en illustration 2D', 'img/projets/6b21025fd829b.png', 'https://www.behance.net/gallery/259575451/PLUSH-KEYCHAIN'),
(22, 'CD CUSTOM PARAPPA THE RAPPER', NULL, '2026-11-01', 'Deuxième custom sur CD et visuel en 3D du personnage PaRappa The Rapper', 'img/projets/6b21029bd03c7.png', 'https://www.behance.net/gallery/259260793/CD-CUSTOM-PARAPPA-THE-RAPPER'),
(23, 'CD CUSTOM PTITE SOEUR', NULL, '2026-11-01', 'Premier custom sur CD et visuel en 3D de l\'album CUT4ZALGO de Ptite soeur', 'img/projets/6b2102d69882e.png', 'https://www.behance.net/gallery/259008137/CD-CUSTOM-PTITE-SOEUR');

-- --------------------------------------------------------

--
-- Structure de la table `specialite`
--

CREATE TABLE `specialite` (
  `id` int NOT NULL,
  `nom` varchar(50) NOT NULL,
  `couleur` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `specialite`
--

INSERT INTO `specialite` (`id`, `nom`, `couleur`) VALUES
(1, 'Création / Design', '#E91E8C'),
(2, 'Développement Web', '#1C4E6D'),
(3, 'Marketing Digital', '#50B9A8');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('admin','etudiant') NOT NULL,
  `etudiant_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `email`, `mot_de_passe`, `role`, `etudiant_id`) VALUES
(1, 'admin@lamanu.example.com', '$2y$12$hzIs9DhSRgDUXfAVw5gy1e8VjOIdSV5az8u4V1E5ddgXEcYhMZHSe', 'admin', NULL),
(7, 'soena.dev@gmail.com', '$2y$12$gQVEChJZJdWo/ZN25BhUd.M4SnhNdb1Onp/z6PJop.9TVz/elI.GK', 'etudiant', 16),
(8, 'nila.ozanne@gmail.com', '$2y$12$YKVsNn540FawrUpheRvnD.UHLSFpIJauFQ59Y4NYow/66TDG41Bwy', 'etudiant', 17),
(9, 'hugo.dgte@gmail.com', '$2y$12$umYXNggT4ZopuOAQbjKvd.DWuM/UPuSkZt0hSiZNvcHP9EuEe3Tya', 'etudiant', 18),
(10, 'taphael.turchi12@gmail.com', '$2y$12$AXuaG2HXZIA4GqoB8Er58eovVN/cr8fOAVhgtwfStiSVCA/pvmAxy', 'etudiant', 19),
(11, 'beber@gmail.com', '$2y$12$BPPvQiiMFwpFpD2tvjeah.0wAYX2//Z73rTMj1NIfmGkjEOdiJV8W', 'etudiant', 20),
(12, 'lucasdruart.pro@gmail.com', '$2y$12$CrNBho.SRgSoMYlIGtpEMec9NMU491/bynsrnv7iNke49vNbU2/V2', 'etudiant', 21);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `competence`
--
ALTER TABLE `competence`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_etudiant_specialite_id` (`specialite_id`);

--
-- Index pour la table `etudiant_competence`
--
ALTER TABLE `etudiant_competence`
  ADD PRIMARY KEY (`etudiant_id`,`competence_id`),
  ADD KEY `fk_etudiant_competence_competence_id` (`competence_id`);

--
-- Index pour la table `etudiant_logiciel`
--
ALTER TABLE `etudiant_logiciel`
  ADD PRIMARY KEY (`etudiant_id`,`logiciel_id`),
  ADD KEY `fk_etudiant_logiciel_logiciel_id` (`logiciel_id`);

--
-- Index pour la table `etudiant_projet`
--
ALTER TABLE `etudiant_projet`
  ADD PRIMARY KEY (`etudiant_id`,`projet_id`),
  ADD KEY `fk_etudiant_projet_projet_id` (`projet_id`);

--
-- Index pour la table `logiciel`
--
ALTER TABLE `logiciel`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `projet`
--
ALTER TABLE `projet`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `specialite`
--
ALTER TABLE `specialite`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `etudiant_id` (`etudiant_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `competence`
--
ALTER TABLE `competence`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `etudiant`
--
ALTER TABLE `etudiant`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `logiciel`
--
ALTER TABLE `logiciel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `projet`
--
ALTER TABLE `projet`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `specialite`
--
ALTER TABLE `specialite`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD CONSTRAINT `fk_etudiant_specialite_id` FOREIGN KEY (`specialite_id`) REFERENCES `specialite` (`id`);

--
-- Contraintes pour la table `etudiant_competence`
--
ALTER TABLE `etudiant_competence`
  ADD CONSTRAINT `fk_etudiant_competence_competence_id` FOREIGN KEY (`competence_id`) REFERENCES `competence` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_etudiant_competence_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `etudiant_logiciel`
--
ALTER TABLE `etudiant_logiciel`
  ADD CONSTRAINT `fk_etudiant_logiciel_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_etudiant_logiciel_logiciel_id` FOREIGN KEY (`logiciel_id`) REFERENCES `logiciel` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `etudiant_projet`
--
ALTER TABLE `etudiant_projet`
  ADD CONSTRAINT `fk_etudiant_projet_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_etudiant_projet_projet_id` FOREIGN KEY (`projet_id`) REFERENCES `projet` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `fk_utilisateur_etudiant_id` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
