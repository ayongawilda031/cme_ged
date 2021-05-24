<?php

class StatutsManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Statuts $statut)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO statuts SET id_statut = :id_statut, nom_statut =:nom_statut');
		// Assignation des valeurs pour id_statut, nom_statut, prenom_statut
		$q->bindValue(':id_statut', $statut->id_statut(), PDO::PARAM_INT);
		$q->bindValue(':nom_statut', $statut->nom_statut());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Statuts $statut)
	{
		// Exécute une requête de statut DELETE.
		$this->_db->exec('DELETE FROM statuts WHERE id_statut = '.$statut->id_statut());
	}
	public function get($id_statut)
	{
		// Exécute une requête de statut SELECT avec une clause WHERE sur id_statut, et retourne un objet statut.
		$id_statut = (int) $id_statut;
		$q = $this->_db->query('SELECT * FROM statuts WHERE id_statut = '.$id_statut);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Statuts($donnees);
	}
	public function get_statut()
	{
		// Exécute une requête de statut SELECT avec une clause DESC sur id_statut, et retourne un objet statut.
		$q = $this->_db->query('SELECT * FROM statuts ORDER BY id_statut DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Statuts($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les statut.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM statuts ORDER BY id_statut');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Statuts($donnees);
		} 
		return $infos;
	}
	public function update(Statuts $statut)
	{
		// Prépare une requête de statut UPDATE.
		$q = $this->_db->prepare('UPDATE statuts SET id_statut = :id_statut, nom_statut =:nom_statut WHERE id_statut = :id_statut');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_statut', $statut->id_statut(), PDO::PARAM_INT);
		$q->bindValue(':nom_statut', $statut->nom_statut());
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}


}

?>