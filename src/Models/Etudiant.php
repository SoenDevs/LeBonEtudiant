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
	private $email_public = 0;
	private $telephone;
	private $statut = 'disponible';
	private $specialite_id;

	private $competences = [];
	private $logiciels = [];

	public function getAll()
	{
		$sql = $this->db->prepare('SELECT e.*, s.nom AS specialite_nom, s.couleur AS specialite_couleur FROM etudiant e JOIN specialite s ON e.specialite_id = s.id ORDER BY e.nom, e.prenom');
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	private function filtres($niveau, $specialite, $contrat) {
		$where = " WHERE 1 = 1";
		if ($niveau != '') $where .= " AND e.niveau = :niveau";
		if ($specialite != '') $where .= " AND e.specialite_id = :specialite";
		if ($contrat != '') $where .= " AND e.contrat = :contrat";
		return $where;
	}

	public function getBypage($elementsParPage, $offset, $niveau, $specialite, $contrat) {
        $sql = $this->db->prepare("SELECT e.*, s.nom AS specialite_nom, s.couleur AS specialite_couleur FROM etudiant e JOIN specialite s ON e.specialite_id = s.id" . $this->filtres($niveau, $specialite, $contrat) . " ORDER BY e.nom, e.prenom LIMIT :limit OFFSET :offset");
        if ($niveau != '') $sql->bindValue(':niveau', $niveau);
        if ($specialite != '') $sql->bindValue(':specialite', $specialite);
        if ($contrat != '') $sql->bindValue(':contrat', $contrat);
        $sql->bindValue(':limit', $elementsParPage, PDO::PARAM_INT);
        $sql->bindValue(':offset', $offset, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getTotalPage($niveau, $specialite, $contrat) {
        $sql = $this->db->prepare("SELECT COUNT(*) FROM etudiant e" . $this->filtres($niveau, $specialite, $contrat));
        if ($niveau != '') $sql->bindValue(':niveau', $niveau);
        if ($specialite != '') $sql->bindValue(':specialite', $specialite);
        if ($contrat != '') $sql->bindValue(':contrat', $contrat);
        $sql->execute();
        $total = $sql->fetch(PDO::FETCH_COLUMN);

        return $total / 8;
	}

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant de l'étudiant est obligatoire.");
		if (!is_numeric($value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id = $value;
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
		if ($value !== 'B1' && $value !== 'B2') throw new Exception("Ce niveau n'existe pas.");

		$this->niveau = $value;
	}

	public function setContrat($value)
	{
		if ($value === '') throw new Exception('Le type de contrat est obligatoire.');
		if ($value !== 'stage' && $value !== 'alternance') throw new Exception("Ce type de contrat n'existe pas.");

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

	public function setEmailPublic($value)
	{
		$this->email_public = $value ? 1 : 0;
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
		if ($value !== 'disponible' && $value !== 'en_discussion' && $value !== 'occupe') throw new Exception("Ce statut n'existe pas.");

		$this->statut = $value;
	}

	public function setSpecialiteId($value)
	{
		if ($value === '') throw new Exception('Choisissez une spécialité.');
		if (!is_numeric($value)) throw new Exception('La spécialité ne doit contenir que des chiffres.');

		$this->specialite_id = $value;
	}

	public function add()
	{
		$sql = $this->db->prepare('INSERT INTO `etudiant`(`prenom`, `nom`, `photo`, `niveau`, `contrat`, `accroche`, `portfolio_url`, `email`, `email_public`, `telephone`, `statut`, `specialite_id`) VALUES (:prenom,:nom,:photo,:niveau,:contrat,:accroche,:portfolio_url,:email,:email_public,:telephone,:statut,:specialite_id)');
		$this->bindAll($sql);
		$result = $sql->execute();

		if ($result) $this->id = $this->db->lastInsertId();
		return $result;
	}

	public function update()
	{
		$sql = $this->db->prepare('UPDATE `etudiant` SET `prenom` = :prenom, `nom` = :nom, `photo` = :photo, `niveau` = :niveau, `contrat` = :contrat, `accroche` = :accroche, `portfolio_url` = :portfolio_url, `email` = :email, `email_public` = :email_public, `telephone` = :telephone, `statut` = :statut, `specialite_id` = :specialite_id WHERE `id` = :id');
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
		$sql->bindValue(':email_public', $this->email_public, PDO::PARAM_INT);
		$sql->bindValue(':telephone', $this->telephone, PDO::PARAM_STR);
		$sql->bindValue(':statut', $this->statut, PDO::PARAM_STR);
		$sql->bindValue(':specialite_id', $this->specialite_id, PDO::PARAM_INT);
	}

	public function setCompetences($value)
	{
		if (!\is_array($value)) throw new Exception('La liste des compétences est invalide.');
		foreach ($value as $id) {
			if (!is_numeric($id)) throw new Exception('Une compétence sélectionnée est invalide.');
		}

		$this->competences = $value;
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
		$sql = $this->db->prepare('DELETE FROM `etudiant_competence` WHERE `etudiant_id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();

		$sql = $this->db->prepare('INSERT IGNORE INTO `etudiant_competence`(`etudiant_id`, `competence_id`) VALUES (:etudiant_id,:competence_id)');
		foreach ($this->competences as $competence_id) {
			$sql->bindValue(':etudiant_id', $this->id, PDO::PARAM_INT);
			$sql->bindValue(':competence_id', $competence_id, PDO::PARAM_INT);
			$sql->execute();
		}
		return true;
	}

	public function setLogiciels($value)
	{
		if (!\is_array($value)) throw new Exception('La liste des logiciels est invalide.');
		foreach ($value as $id) {
			if (!is_numeric($id)) throw new Exception('Un logiciel sélectionné est invalide.');
		}

		$this->logiciels = $value;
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

		$sql = $this->db->prepare('INSERT IGNORE INTO `etudiant_logiciel`(`etudiant_id`, `logiciel_id`) VALUES (:etudiant_id,:logiciel_id)');
		foreach ($this->logiciels as $logiciel_id) {
			$sql->bindValue(':etudiant_id', $this->id, PDO::PARAM_INT);
			$sql->bindValue(':logiciel_id', $logiciel_id, PDO::PARAM_INT);
			$sql->execute();
		}
		return true;
	}

	public function getProjets()
	{
		$sql = $this->db->prepare('SELECT p.* FROM projet p JOIN etudiant_projet ep ON ep.projet_id = p.id WHERE ep.etudiant_id = :id ORDER BY p.date_projet DESC');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}
}
