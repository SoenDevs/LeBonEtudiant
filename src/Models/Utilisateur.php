<?php

namespace Models;

use Exception;
use PDO;

class Utilisateur extends Database
{
	private $id;
	private $email;
	private $mot_de_passe;
	private $role = 'etudiant';
	private $etudiant_id;

	public function getAll()
	{
		$sql = $this->db->prepare('SELECT u.id, u.email, u.role, u.etudiant_id, e.prenom, e.nom FROM utilisateur u LEFT JOIN etudiant e ON e.id = u.etudiant_id ORDER BY u.role, u.email');
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant de l'utilisateur est obligatoire.");
		if (!is_numeric($value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id = $value;
	}

	public function getByEtudiantId()
	{
		$sql = $this->db->prepare('SELECT id, email, role, etudiant_id FROM utilisateur WHERE etudiant_id = :etudiant_id');
		$sql->bindValue(':etudiant_id', $this->etudiant_id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function setEmail($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception("L'email est obligatoire.");
		if (!filter_var($value, FILTER_VALIDATE_EMAIL)) throw new Exception("L'adresse email n'est pas valide.");
		if (mb_strlen($value) > 150) throw new Exception("L'email doit contenir au maximum 150 caractères.");

		$this->email = $value;
	}

	public function setMotDePasse($value)
	{
		if ($value === '') throw new Exception('Le mot de passe est obligatoire.');
		if (mb_strlen($value) < 8) throw new Exception('Le mot de passe doit contenir au moins 8 caractères.');

		$this->mot_de_passe = password_hash($value, PASSWORD_DEFAULT);
	}

	public function setEtudiantId($value)
	{
		if ($value === '' || $value === null) {
			$this->etudiant_id = null;
			return;
		}
		if (!is_numeric($value)) throw new Exception("L'identifiant de l'étudiant ne doit contenir que des chiffres.");

		$this->etudiant_id = $value;
	}

	public function emailExists()
	{
		$sql = $this->db->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = :email');
		$sql->bindValue(':email', $this->email, PDO::PARAM_STR);
		$sql->execute();
		return $sql->fetchColumn() > 0;
	}

	public function login($mot_de_passe)
	{
		$sql = $this->db->prepare('SELECT * FROM utilisateur WHERE email = :email');
		$sql->bindValue(':email', $this->email, PDO::PARAM_STR);
		$sql->execute();
		$user = $sql->fetch(PDO::FETCH_ASSOC);

		if (!$user || !password_verify($mot_de_passe, $user['mot_de_passe'])) return false;

		unset($user['mot_de_passe']);
		return $user;
	}

	public function add()
	{
		if ($this->role === 'etudiant' && $this->etudiant_id === null) throw new Exception('Un compte étudiant doit être relié à une fiche.');

		$sql = $this->db->prepare('INSERT INTO `utilisateur`(`email`, `mot_de_passe`, `role`, `etudiant_id`) VALUES (:email,:mot_de_passe,:role,:etudiant_id)');
		$sql->bindValue(':email', $this->email, PDO::PARAM_STR);
		$sql->bindValue(':mot_de_passe', $this->mot_de_passe, PDO::PARAM_STR);
		$sql->bindValue(':role', $this->role, PDO::PARAM_STR);
		$sql->bindValue(':etudiant_id', $this->etudiant_id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function update()
	{
		$sql = $this->db->prepare('UPDATE `utilisateur` SET `email` = :email, `role` = :role, `etudiant_id` = :etudiant_id WHERE `id` = :id');
		$sql->bindValue(':email', $this->email, PDO::PARAM_STR);
		$sql->bindValue(':role', $this->role, PDO::PARAM_STR);
		$sql->bindValue(':etudiant_id', $this->etudiant_id, PDO::PARAM_INT);
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function updateMotDePasse()
	{
		$sql = $this->db->prepare('UPDATE `utilisateur` SET `mot_de_passe` = :mot_de_passe WHERE `id` = :id');
		$sql->bindValue(':mot_de_passe', $this->mot_de_passe, PDO::PARAM_STR);
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

}
