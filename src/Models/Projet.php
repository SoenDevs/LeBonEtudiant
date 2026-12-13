<?php

namespace Models;

use Exception;
use PDO;

class Projet extends Database
{
	private $id;
	private $titre;
	private $groupe;
	private $date_projet;
	private $accroche;
	private $image;
	private $lien_portfolio;

	// Pour la table etudiant_projet (membres du projet)
	private $etudiant_id;
	private $role_projet;

	public function getAll()
	{
		$sql = $this->db->prepare('SELECT * FROM projet ORDER BY date_projet DESC');
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}
	
	public function getRandomProjects()
	{
        $sql = $this->db->prepare('SELECT p.*, (SELECT GROUP_CONCAT(e.photo) FROM etudiant_projet ep JOIN etudiant e ON e.id = ep.etudiant_id WHERE ep.projet_id = p.id) AS photos FROM projet p ORDER BY RAND() LIMIT :limit');
        $sql->bindValue(':limit', 3, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant du projet est obligatoire.");
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id = (int) $value;
	}

	public function getById()
	{
		$sql = $this->db->prepare('SELECT * FROM projet WHERE id = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function setTitre($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le titre est obligatoire.');
		if (mb_strlen($value) > 150) throw new Exception('Le titre doit contenir au maximum 150 caractères.');

		$this->titre = $value;
	}

	public function setGroupe($value)
	{
		// Vide = projet solo
		$value = trim($value);
		if (mb_strlen($value) > 100) throw new Exception('Le nom du groupe doit contenir au maximum 100 caractères.');

		$this->groupe = $value === '' ? null : $value;
	}

	public function setDateProjet($value)
	{
		if ($value === '') {
			$this->date_projet = null;
			return;
		}
		$date = \DateTime::createFromFormat('Y-m-d', $value);
		if (!$date || $date->format('Y-m-d') !== $value) throw new Exception("La date du projet n'est pas valide.");

		$this->date_projet = $value;
	}

	public function setAccroche($value)
	{
		$value = trim($value);
		if (mb_strlen($value) > 255) throw new Exception("La phrase d'accroche doit contenir au maximum 255 caractères.");

		$this->accroche = $value === '' ? null : $value;
	}

	public function setImage($value)
	{
		$value = trim($value);
		if (mb_strlen($value) > 255) throw new Exception("Le chemin de l'image doit contenir au maximum 255 caractères.");

		$this->image = $value === '' ? null : $value;
	}

	public function setLienPortfolio($value)
	{
		$value = trim($value);
		if ($value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) throw new Exception("Le lien du projet n'est pas valide.");
		if (mb_strlen($value) > 255) throw new Exception('Le lien du projet doit contenir au maximum 255 caractères.');

		$this->lien_portfolio = $value === '' ? null : $value;
	}

	public function add()
	{
		$sql = $this->db->prepare('INSERT INTO `projet`(`titre`, `groupe`, `date_projet`, `accroche`, `image`, `lien_portfolio`) VALUES (:titre,:groupe,:date_projet,:accroche,:image,:lien_portfolio)');
		$this->bindAll($sql);
		$result = $sql->execute();

		// On garde l'id pour pouvoir ajouter les membres juste après
		if ($result) $this->id = (int) $this->db->lastInsertId();
		return $result;
	}

	public function update()
	{
		$sql = $this->db->prepare('UPDATE `projet` SET `titre` = :titre, `groupe` = :groupe, `date_projet` = :date_projet, `accroche` = :accroche, `image` = :image, `lien_portfolio` = :lien_portfolio WHERE `id` = :id');
		$this->bindAll($sql);
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function delete()
	{
		$sql = $this->db->prepare('DELETE FROM `projet` WHERE `id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	private function bindAll($sql)
	{
		$sql->bindValue(':titre', $this->titre, PDO::PARAM_STR);
		$sql->bindValue(':groupe', $this->groupe, PDO::PARAM_STR);
		$sql->bindValue(':date_projet', $this->date_projet, PDO::PARAM_STR);
		$sql->bindValue(':accroche', $this->accroche, PDO::PARAM_STR);
		$sql->bindValue(':image', $this->image, PDO::PARAM_STR);
		$sql->bindValue(':lien_portfolio', $this->lien_portfolio, PDO::PARAM_STR);
	}

	// ---------- Membres du projet (table etudiant_projet) ----------

	public function setEtudiantId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'étudiant est obligatoire.");
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant de l'étudiant ne doit contenir que des chiffres.");

		$this->etudiant_id = (int) $value;
	}

	public function setRoleProjet($value)
	{
		$value = trim($value);
		if (mb_strlen($value) > 100) throw new Exception('Le rôle doit contenir au maximum 100 caractères.');

		$this->role_projet = $value === '' ? null : $value;
	}

	public function getMembres()
	{
		// Tous les étudiants du projet, avec leur rôle (pour les liens vers leur profil)
		$sql = $this->db->prepare('SELECT e.id, e.prenom, e.nom, e.photo, ep.role_projet FROM etudiant_projet ep JOIN etudiant e ON e.id = ep.etudiant_id WHERE ep.projet_id = :id ORDER BY e.prenom');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getCoequipiers()
	{
		// Les membres du projet sauf l'étudiant défini avec setEtudiantId()
		$sql = $this->db->prepare('SELECT e.id, e.prenom, e.nom, e.photo, ep.role_projet FROM etudiant_projet ep JOIN etudiant e ON e.id = ep.etudiant_id WHERE ep.projet_id = :id AND ep.etudiant_id != :etudiant_id ORDER BY e.prenom');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->bindValue(':etudiant_id', $this->etudiant_id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function isMembre()
	{
		// Un étudiant ne peut modifier que ses propres projets
		$sql = $this->db->prepare('SELECT COUNT(*) FROM etudiant_projet WHERE projet_id = :id AND etudiant_id = :etudiant_id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->bindValue(':etudiant_id', $this->etudiant_id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetchColumn() > 0;
	}

	public function addMembre()
	{
		// Ajoute l'étudiant au projet, ou met à jour son rôle s'il y est déjà
		$sql = $this->db->prepare('INSERT INTO `etudiant_projet`(`etudiant_id`, `projet_id`, `role_projet`) VALUES (:etudiant_id,:projet_id,:role_projet) ON DUPLICATE KEY UPDATE `role_projet` = VALUES(`role_projet`)');
		$sql->bindValue(':etudiant_id', $this->etudiant_id, PDO::PARAM_INT);
		$sql->bindValue(':projet_id', $this->id, PDO::PARAM_INT);
		$sql->bindValue(':role_projet', $this->role_projet, PDO::PARAM_STR);
		return $sql->execute();
	}

	public function deleteMembre()
	{
		$sql = $this->db->prepare('DELETE FROM `etudiant_projet` WHERE `projet_id` = :projet_id AND `etudiant_id` = :etudiant_id');
		$sql->bindValue(':projet_id', $this->id, PDO::PARAM_INT);
		$sql->bindValue(':etudiant_id', $this->etudiant_id, PDO::PARAM_INT);
		return $sql->execute();
	}
}
