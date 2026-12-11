<?php

namespace Models;

use Exception;
use PDO;

class Logiciel extends Database
{
	private $id;
	private $nom;
	private $icone;

	public function setId($value)
	{
		if ($value === '' || $value === null) throw new Exception("L'identifiant du logiciel est obligatoire.");
		if (!ctype_digit((string) $value)) throw new Exception("L'identifiant ne doit contenir que des chiffres.");

		$this->id = (int) $value;
	}

	public function setNom($value)
	{
		$value = trim($value);
		if ($value === '') throw new Exception('Le nom du logiciel est obligatoire.');
		if (mb_strlen($value) > 100) throw new Exception('Le nom du logiciel doit contenir au maximum 100 caractères.');

		$this->nom = $value;
	}

	public function setIcone($value)
	{
		$value = trim($value);
		if (mb_strlen($value) > 255) throw new Exception("Le chemin de l'icône doit contenir au maximum 255 caractères.");

		$this->icone = $value === '' ? null : $value;
	}

	public function getAll()
	{
		$sql = $this->db->prepare('SELECT * FROM logiciel ORDER BY nom');
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getById()
	{
		$sql = $this->db->prepare('SELECT * FROM logiciel WHERE id = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		$sql->execute();
		return $sql->fetch(PDO::FETCH_ASSOC);
	}

	public function add()
	{
		$sql = $this->db->prepare('INSERT INTO `logiciel`(`nom`, `icone`) VALUES (:nom,:icone)');
		$sql->bindValue(':nom', $this->nom, PDO::PARAM_STR);
		$sql->bindValue(':icone', $this->icone, PDO::PARAM_STR);
		return $sql->execute();
	}

	public function update()
	{
		$sql = $this->db->prepare('UPDATE `logiciel` SET `nom` = :nom, `icone` = :icone WHERE `id` = :id');
		$sql->bindValue(':nom', $this->nom, PDO::PARAM_STR);
		$sql->bindValue(':icone', $this->icone, PDO::PARAM_STR);
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}

	public function delete()
	{
		$sql = $this->db->prepare('DELETE FROM `logiciel` WHERE `id` = :id');
		$sql->bindValue(':id', $this->id, PDO::PARAM_INT);
		return $sql->execute();
	}
}
