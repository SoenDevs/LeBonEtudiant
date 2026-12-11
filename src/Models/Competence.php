<?php

namespace Models;

use Exception;
use PDO;

class Competence extends Database
{
	private $id;
	private $nom;

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant de la compétence est obligatoire.");
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id = (int) $value;
	}

	public function setNom($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le nom de la compétence est obligatoire.');
		if (mb_strlen($value) > 100) throw new Exception('Le nom de la compétence doit contenir au maximum 100 caractères.');

		$this->nom = $value;
	}

	public function getAll()
	{
		$sql = $this->db->prepare('SELECT * FROM competence ORDER BY nom');
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getById()
	{
		$sql = $this->db->prepare('SELECT * FROM competence WHERE id = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function add()
	{
		$sql = $this->db->prepare('INSERT INTO `competence`(`nom`) VALUES (:nom)');
		$sql->bindValue(':nom', $this->nom, PDO::PARAM_STR);
		return $sql->execute();
	}

	public function update()
	{
		$sql = $this->db->prepare('UPDATE `competence` SET `nom` = :nom WHERE `id` = :id');
		$sql->bindValue(':nom', $this->nom, PDO::PARAM_STR);
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function delete()
	{
		$sql = $this->db->prepare('DELETE FROM `competence` WHERE `id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}
}
