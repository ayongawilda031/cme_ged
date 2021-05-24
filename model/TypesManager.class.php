<?php

class TypesManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Types $type)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO types SET id_type = :id_type, nom_type =:nom_type');
		// Assignation des valeurs pour id_type, nom_type, prenom_type
		$q->bindValue(':id_type', $type->id_type(), PDO::PARAM_INT);
		$q->bindValue(':nom_type', $type->nom_type());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Types $type)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM types WHERE id_type = '.$type->id_type());
	}
	public function get($id_type)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_type, et retourne un objet type.
		$id_type = (int) $id_type;
		$q = $this->_db->query('SELECT * FROM types WHERE id_type = '.$id_type);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Types($donnees);
	}
	public function get_type()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_type, et retourne un objet type.
		$q = $this->_db->query('SELECT * FROM types ORDER BY id_type DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Types($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les type.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM types ORDER BY id_type');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Types($donnees);
		} 
		return $infos;
	}
	public function update(Types $type)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE types SET id_type = :id_type, nom_type =:nom_type WHERE id_type = :id_type');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_type', $type->id_type(), PDO::PARAM_INT);
		$q->bindValue(':nom_type', $type->nom_type());
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}


}

?>