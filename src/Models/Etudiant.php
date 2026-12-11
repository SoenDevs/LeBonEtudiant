<?php

namespace Models;

use Exception;
use PDO;

class Etudiant extends Database
{
	private $id;
	private $prenom;
	private $nom;
	private $photo;
	private $niveau;
	private $contrat;
	private $accroche;
	private $portfolio_url;
	private $email;
	private $telephone;
	private $statut = 'disponible';
	private $specialite_id;

	private $competences = [];
	private $logiciels = [];

	private $filtre_contrat = '';
	private $filtre_niveau = '';
	private $filtre_statut = '';
	private $filtre_specialite = '';

	public function setFiltreContrat($value)
	{
		if (!\in_array($value, ['', 'stage', 'alternance'])) throw new Exception("Ce type de contrat n'existe pas.");

		$this->filtre_contrat = $value;
	}

	public function setFiltreNiveau($value)
	{
		if (!\in_array($value, ['', 'B1', 'B2'])) throw new Exception("Ce niveau n'existe pas.");

		$this->filtre_niveau = $value;
	}

	public function setFiltreStatut($value)
	{
		if (!\in_array($value, ['', 'disponible', 'en_discussion', 'occupe'])) throw new Exception("Ce statut n'existe pas.");

		$this->filtre_statut = $value;
	}

	public function setFiltreSpecialite($value)
	{
		if ($value !== '' && !ctype_digit((string) $value)) throw new Exception('La spécialité ne doit contenir que des chiffres.');

		$this->filtre_specialite = $value;
	}

	public function getAll()
	{
		$query = "SELECT e.*, s.nom AS specialite_nom, s.couleur AS specialite_couleur FROM etudiant e JOIN specialite s ON e.specialite_id = s.id WHERE 1 ";
		$params = [];

		if ($this->filtre_contrat !== '') {
			$query .= " AND e.contrat = :contrat";
			$params['contrat'] = $this->filtre_contrat;
		}
		if ($this->filtre_niveau !== '') {
			$query .= " AND e.niveau = :niveau";
			$params['niveau'] = $this->filtre_niveau;
		}
		if ($this->filtre_statut !== '') {
			$query .= " AND e.statut = :statut";
			$params['statut'] = $this->filtre_statut;
		}
		if ($this->filtre_specialite !== '') {
			$query .= " AND e.specialite_id = :specialite_id";
			$params['specialite_id'] = $this->filtre_specialite;
		}

		$sql = $this->db->prepare($query . " ORDER BY e.nom, e.prenom");
		$sql->execute($params);
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getRandom()
	{
		// Parcours « Je découvre » : si un id est défini, on ne retombe pas sur ce profil
		$query = "SELECT e.*, s.nom AS specialite_nom, s.couleur AS specialite_couleur FROM etudiant e JOIN specialite s ON e.specialite_id = s.id WHERE 1 ";
		$params = [];

		if ($this->id !== null) {
			$query .= " AND e.id != :id";
			$params['id'] = $this->id;
		}

		$sql = $this->db->prepare($query . " ORDER BY RAND() LIMIT 1");
		$sql->execute($params);
		return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant de l'étudiant est obligatoire.");
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id = (int) $value;
	}

	public function getId()
	{
		return $this->id;
	}

	public function getById()
	{
		$sql = $this->db->prepare("SELECT e.*, s.nom AS specialite_nom, s.couleur AS specialite_couleur FROM etudiant e JOIN specialite s ON e.specialite_id = s.id WHERE e.id = :id");
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function setPrenom($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le prénom est obligatoire.');
		if (mb_strlen($value) > 50) throw new Exception('Le prénom doit contenir au maximum 50 caractères.');
		if (!preg_match("/^[\\p{L} '-]+$/u", $value)) throw new Exception('Le prénom ne doit contenir que des lettres.');

		$this->prenom = $value;
	}

	public function setNom($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le nom est obligatoire.');
		if (mb_strlen($value) > 50) throw new Exception('Le nom doit contenir au maximum 50 caractères.');
		if (!preg_match("/^[\\p{L} '-]+$/u", $value)) throw new Exception('Le nom ne doit contenir que des lettres.');

		$this->nom = $value;
	}

	public function setPhoto($value)
	{
		$value = trim($value);
		if (mb_strlen($value) > 255) throw new Exception('Le chemin de la photo doit contenir au maximum 255 caractères.');

		$this->photo = $value === '' ? null : $value;
	}

	public function setNiveau($value)
	{
		if ($value === '') throw new Exception('Le niveau est obligatoire.');
		if (!\in_array($value, ['B1', 'B2'])) throw new Exception("Ce niveau n'existe pas.");

		$this->niveau = $value;
	}

	public function setContrat($value)
	{
		if ($value === '') throw new Exception('Le type de contrat est obligatoire.');
		if (!\in_array($value, ['stage', 'alternance'])) throw new Exception("Ce type de contrat n'existe pas.");

		$this->contrat = $value;
	}

	public function setAccroche($value)
	{
		$value = trim($value);
		if (mb_strlen($value) > 255) throw new Exception("La phrase d'accroche doit contenir au maximum 255 caractères.");

		$this->accroche = $value === '' ? null : $value;
	}

	public function setPortfolioUrl($value)
	{
		$value = trim($value);
		if ($value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) throw new Exception("Le lien du portfolio n'est pas valide.");
		if (mb_strlen($value) > 255) throw new Exception('Le lien du portfolio doit contenir au maximum 255 caractères.');

		$this->portfolio_url = $value === '' ? null : $value;
	}

	public function setEmail($value)
	{
		$value = trim($value);
		if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) throw new Exception("L'adresse email n'est pas valide.");
		if (mb_strlen($value) > 150) throw new Exception("L'email doit contenir au maximum 150 caractères.");

		$this->email = $value === '' ? null : $value;
	}

	public function setTelephone($value)
	{
		$value = trim($value);
		if ($value !== '' && !preg_match('/^\+?[0-9 .\-]{10,20}$/', $value)) throw new Exception("Le numéro de téléphone n'est pas valide.");

		$this->telephone = $value === '' ? null : $value;
	}

	public function setStatut($value)
	{
		if ($value === '') throw new Exception('Le statut est obligatoire.');
		if (!\in_array($value, ['disponible', 'en_discussion', 'occupe'])) throw new Exception("Ce statut n'existe pas.");

		$this->statut = $value;
	}

	public function setSpecialiteId($value)
	{
		if ($value === '') throw new Exception('Choisissez une spécialité.');
		if (!ctype_digit((string) $value)) throw new Exception('La spécialité ne doit contenir que des chiffres.');

		$this->specialite_id = (int) $value;
	}

	public function add()
	{
		$sql = $this->db->prepare('INSERT INTO `etudiant`(`prenom`, `nom`, `photo`, `niveau`, `contrat`, `accroche`, `portfolio_url`, `email`, `telephone`, `statut`, `specialite_id`) VALUES (:prenom,:nom,:photo,:niveau,:contrat,:accroche,:portfolio_url,:email,:telephone,:statut,:specialite_id)');
		$this->bindAll($sql);
		$result = $sql->execute();

		// On garde l'id pour pouvoir ajouter ses compétences / logiciels juste après
		if ($result) $this->id = (int) $this->db->lastInsertId();
		return $result;
	}

	public function update()
	{
		$sql = $this->db->prepare('UPDATE `etudiant` SET `prenom` = :prenom, `nom` = :nom, `photo` = :photo, `niveau` = :niveau, `contrat` = :contrat, `accroche` = :accroche, `portfolio_url` = :portfolio_url, `email` = :email, `telephone` = :telephone, `statut` = :statut, `specialite_id` = :specialite_id WHERE `id` = :id');
		$this->bindAll($sql);
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function updateStatut()
	{
		$sql = $this->db->prepare('UPDATE `etudiant` SET `statut` = :statut WHERE `id` = :id');
		$sql->bindValue(':statut', $this->statut, PDO::PARAM_STR);
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function delete()
	{
		$sql = $this->db->prepare('DELETE FROM `etudiant` WHERE `id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	private function bindAll($sql)
	{
		$sql->bindValue(':prenom', $this->prenom, PDO::PARAM_STR);
		$sql->bindValue(':nom', $this->nom, PDO::PARAM_STR);
		$sql->bindValue(':photo', $this->photo, PDO::PARAM_STR);
		$sql->bindValue(':niveau', $this->niveau, PDO::PARAM_STR);
		$sql->bindValue(':contrat', $this->contrat, PDO::PARAM_STR);
		$sql->bindValue(':accroche', $this->accroche, PDO::PARAM_STR);
		$sql->bindValue(':portfolio_url', $this->portfolio_url, PDO::PARAM_STR);
		$sql->bindValue(':email', $this->email, PDO::PARAM_STR);
		$sql->bindValue(':telephone', $this->telephone, PDO::PARAM_STR);
		$sql->bindValue(':statut', $this->statut, PDO::PARAM_STR);
		$sql->bindValue(':specialite_id', $this->specialite_id, PDO::PARAM_INT);
	}

	// ---------- Compétences (table etudiant_competence) ----------

	public function setCompetences($value)
	{
		if (!\is_array($value)) throw new Exception('La liste des compétences est invalide.');
		foreach ($value as $id) {
			if (!ctype_digit((string) $id)) throw new Exception('Une compétence sélectionnée est invalide.');
		}

		$this->competences = array_unique(array_map('intval', $value));
	}

	public function getCompetences()
	{
		$sql = $this->db->prepare('SELECT c.* FROM competence c JOIN etudiant_competence ec ON ec.competence_id = c.id WHERE ec.etudiant_id = :id ORDER BY c.nom');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function updateCompetences()
	{
		// Remplace toutes les compétences de l'étudiant par celles de setCompetences()
		$sql = $this->db->prepare('DELETE FROM `etudiant_competence` WHERE `etudiant_id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();

		$sql = $this->db->prepare('INSERT INTO `etudiant_competence`(`etudiant_id`, `competence_id`) VALUES (:etudiant_id,:competence_id)');
		foreach ($this->competences as $competence_id) {
			$sql->bindValue(':etudiant_id', $this->id, PDO::PARAM_INT);
			$sql->bindValue(':competence_id', $competence_id, PDO::PARAM_INT);
			$sql->execute();
		}
		return true;
	}

	// ---------- Logiciels (table etudiant_logiciel) ----------

	public function setLogiciels($value)
	{
		if (!\is_array($value)) throw new Exception('La liste des logiciels est invalide.');
		foreach ($value as $id) {
			if (!ctype_digit((string) $id)) throw new Exception('Un logiciel sélectionné est invalide.');
		}

		$this->logiciels = array_unique(array_map('intval', $value));
	}

	public function getLogiciels()
	{
		$sql = $this->db->prepare('SELECT l.* FROM logiciel l JOIN etudiant_logiciel el ON el.logiciel_id = l.id WHERE el.etudiant_id = :id ORDER BY l.nom');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function updateLogiciels()
	{
		$sql = $this->db->prepare('DELETE FROM `etudiant_logiciel` WHERE `etudiant_id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();

		$sql = $this->db->prepare('INSERT INTO `etudiant_logiciel`(`etudiant_id`, `logiciel_id`) VALUES (:etudiant_id,:logiciel_id)');
		foreach ($this->logiciels as $logiciel_id) {
			$sql->bindValue(':etudiant_id', $this->id, PDO::PARAM_INT);
			$sql->bindValue(':logiciel_id', $logiciel_id, PDO::PARAM_INT);
			$sql->execute();
		}
		return true;
	}

	// ---------- Projets (table etudiant_projet) ----------

	public function getProjets()
	{
		$sql = $this->db->prepare('SELECT p.*, ep.role_projet FROM projet p JOIN etudiant_projet ep ON ep.projet_id = p.id WHERE ep.etudiant_id = :id ORDER BY p.date_projet DESC');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}
}
