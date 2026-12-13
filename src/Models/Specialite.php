<?php

namespace Models;

use PDO;

class Specialite extends Database
{
	public function getAll()
	{
		$sql = $this->db->prepare('SELECT * FROM specialite ORDER BY nom');
		$sql->execute();
		return $sql->fetchAll(PDO::FETCH_ASSOC);
	}
}
