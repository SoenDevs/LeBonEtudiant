

CREATE TABLE specialite (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  couleur VARCHAR(7) NOT NULL
);

CREATE TABLE etudiant (
  id INT AUTO_INCREMENT PRIMARY KEY,
  prenom VARCHAR(50) NOT NULL,
  nom VARCHAR(50) NOT NULL,
  photo VARCHAR(255),
  niveau ENUM('B1','B2') NOT NULL,
  contrat ENUM('stage','alternance') NOT NULL,
  accroche VARCHAR(255),
  portfolio_url VARCHAR(255),
  specialite_id INT NOT NULL,
  FOREIGN KEY (specialite_id) REFERENCES specialite(id)
);

CREATE TABLE competence (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL
);

CREATE TABLE logiciel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  icone VARCHAR(255)
);

CREATE TABLE etudiant_competence (
  etudiant_id INT NOT NULL,
  competence_id INT NOT NULL,
  PRIMARY KEY (etudiant_id, competence_id),
  FOREIGN KEY (etudiant_id) REFERENCES etudiant(id) ON DELETE CASCADE,
  FOREIGN KEY (competence_id) REFERENCES competence(id) ON DELETE CASCADE
);

CREATE TABLE etudiant_logiciel (
  etudiant_id INT NOT NULL,
  logiciel_id INT NOT NULL,
  PRIMARY KEY (etudiant_id, logiciel_id),
  FOREIGN KEY (etudiant_id) REFERENCES etudiant(id) ON DELETE CASCADE,
  FOREIGN KEY (logiciel_id) REFERENCES logiciel(id) ON DELETE CASCADE
);

CREATE TABLE question (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ordre INT NOT NULL,
  texte VARCHAR(255) NOT NULL
);

CREATE TABLE reponse (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question_id INT NOT NULL,
  texte VARCHAR(255) NOT NULL,
  specialite_id INT NULL,
  niveau_conseille ENUM('B1','B2') NULL,
  contrat_conseille ENUM('stage','alternance') NULL,
  FOREIGN KEY (question_id) REFERENCES question(id) ON DELETE CASCADE,
  FOREIGN KEY (specialite_id) REFERENCES specialite(id)
);

CREATE TABLE demande_contact (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  entreprise VARCHAR(100),
  email VARCHAR(150) NOT NULL,
  telephone VARCHAR(20),
  message TEXT,
  date_demande DATETIME DEFAULT CURRENT_TIMESTAMP,
  etudiant_id INT NULL,
  FOREIGN KEY (etudiant_id) REFERENCES etudiant(id) ON DELETE SET NULL
);

INSERT INTO specialite (nom, couleur) VALUES
  ('Création / Design', '#E91E8C'),
  ('Développement Web', '#1E6FE9'),
  ('Marketing Digital', '#1EC8C8');