<?php

namespace Models;

use Exception;
use PDO;

class DemandeContact extends Database
{
	private $id;
	private $nom;
	private $entreprise;
	private $email;
	private $telephone;
	private $message;
	private $etudiant_id;

	public function getAll()
	{
		$sql = $this->db->prepare('SELECT d.*, e.prenom AS etudiant_prenom, e.nom AS etudiant_nom FROM demande_contact d LEFT JOIN etudiant e ON e.id = d.etudiant_id ORDER BY d.date_demande DESC');
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant de la demande est obligatoire.");
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id = (int) $value;
	}

	public function getById()
	{
		$sql = $this->db->prepare('SELECT * FROM demande_contact WHERE id = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function setNom($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le nom est obligatoire.');
		if (mb_strlen($value) > 100) throw new Exception('Le nom doit contenir au maximum 100 caractères.');

		$this->nom = $value;
	}

	public function setEntreprise($value)
	{
		$value = trim($value);
		if (mb_strlen($value) > 100) throw new Exception("Le nom de l'entreprise doit contenir au maximum 100 caractères.");

		$this->entreprise = $value === '' ? null : $value;
	}

	public function setEmail($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception("L'email est obligatoire.");
		if (!filter_var($value, FILTER_VALIDATE_EMAIL)) throw new Exception("L'adresse email n'est pas valide.");
		if (mb_strlen($value) > 150) throw new Exception("L'email doit contenir au maximum 150 caractères.");

		$this->email = $value;
	}

	public function setTelephone($value)
	{
		$value = trim($value);
		if ($value !== '' && !preg_match('/^\+?[0-9 .\-]{10,20}$/', $value)) throw new Exception("Le numéro de téléphone n'est pas valide.");

		$this->telephone = $value === '' ? null : $value;
	}

	public function setMessage($value)
	{
		$value = trim($value);
		if (strlen($value) > 65535) throw new Exception('Le message est trop long.');

		$this->message = $value === '' ? null : $value;
	}

	public function setEtudiantId($value)
	{
		// Vide = demande générale
		if ($value === '' || $value === null) {
			$this->etudiant_id = null;
			return;
		}
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant de l'étudiant ne doit contenir que des chiffres.");

		$this->etudiant_id = (int) $value;
	}

	public function add()
	{
		$sql = $this->db->prepare('INSERT INTO `demande_contact`(`nom`, `entreprise`, `email`, `telephone`, `message`, `etudiant_id`) VALUES (:nom,:entreprise,:email,:telephone,:message,:etudiant_id)');
		$sql->bindValue(':nom', $this->nom, PDO::PARAM_STR);
		$sql->bindValue(':entreprise', $this->entreprise, PDO::PARAM_STR);
		$sql->bindValue(':email', $this->email, PDO::PARAM_STR);
		$sql->bindValue(':telephone', $this->telephone, PDO::PARAM_STR);
		$sql->bindValue(':message', $this->message, PDO::PARAM_STR);
		$sql->bindValue(':etudiant_id', $this->etudiant_id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function delete()
	{
		$sql = $this->db->prepare('DELETE FROM `demande_contact` WHERE `id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}
}
