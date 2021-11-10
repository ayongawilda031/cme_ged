<?php
class AdministrationsManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Administrations $administration)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO administrations SET id_admin = :id_admin, nom_admin =:nom_admin, sub_admin =:sub_admin');
		// Assignation des valeurs pour id_admin, nom_admin, prenom_admin
		$q->bindValue(':id_admin', $administration->id_admin(), PDO::PARAM_INT);
		$q->bindValue(':nom_admin', $administration->nom_admin());
		$q->bindValue(':sub_admin', $administration->sub_admin());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Administrations $administration)
	{
		// Exécute une requête de statut DELETE.
		$this->_db->exec('DELETE FROM administrations WHERE id_admin = '.$administration->id_admin());
	}
	public function get($id_admin)
	{
		// Exécute une requête de statut SELECT avec une clause WHERE sur id_admin, et retourne un objet statut.
		$id_admin = (int) $id_admin;
		$q = $this->_db->query('SELECT * FROM administrations WHERE id_admin = '.$id_admin);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Administrations($donnees);
	}
	public function get_admin()
	{
		// Exécute une requête de statut SELECT avec une clause DESC sur id_admin, et retourne un objet statut.
		$q = $this->_db->query('SELECT * FROM administrations ORDER BY id_admin DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Administrations($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les statut.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM administrations ORDER BY id_admin');
		if (!empty($q)) {
			while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
			{
				$infos[] = new Administrations($donnees);
			} 
			return $infos;
		}
		else return array('reponse' => 'error get list', );
	}
	public function update(Administrations $administration)
	{
		// Prépare une requête de statut UPDATE.
		$q = $this->_db->prepare('UPDATE administrations SET id_admin = :id_admin, nom_admin =:nom_admin, sub_admin =:sub_admin WHERE id_admin = :id_admin');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_admin', $administration->id_admin(), PDO::PARAM_INT);
		$q->bindValue(':nom_admin', $administration->nom_admin());
		$q->bindValue(':sub_admin', $administration->sub_admin());
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}

?>