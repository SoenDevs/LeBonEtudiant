<?php

namespace Models;

use Exception;
use PDO;

class Specialite extends Database
{
	private $id;
	private $nom;
	private $couleur;

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant de la spécialité est obligatoire.");
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id = (int) $value;
	}

	public function setNom($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le nom de la spécialité est obligatoire.');
		if (mb_strlen($value) > 50) throw new Exception('Le nom de la spécialité doit contenir au maximum 50 caractères.');

		$this->nom = $value;
	}

	public function setCouleur($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('La couleur est obligatoire.');
		if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $value)) throw new Exception('La couleur doit être au format #RRGGBB.');

		$this->couleur = strtoupper($value);
	}

	public function getAll()
	{
		$sql = $this->db->prepare('SELECT * FROM specialite ORDER BY nom');
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getById()
	{
		$sql = $this->db->prepare('SELECT * FROM specialite WHERE id = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function add()
	{
		$sql = $this->db->prepare('INSERT INTO `specialite`(`nom`, `couleur`) VALUES (:nom,:couleur)');
		$sql->bindValue(':nom', $this->nom, PDO::PARAM_STR);
		$sql->bindValue(':couleur', $this->couleur, PDO::PARAM_STR);
		return $sql->execute();
	}

	public function update()
	{
		$sql = $this->db->prepare('UPDATE `specialite` SET `nom` = :nom, `couleur` = :couleur WHERE `id` = :id');
		$sql->bindValue(':nom', $this->nom, PDO::PARAM_STR);
		$sql->bindValue(':couleur', $this->couleur, PDO::PARAM_STR);
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function delete()
	{
		$sql = $this->db->prepare('DELETE FROM `specialite` WHERE `id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}
}
