<?php
class PartageManager
{
	private $_db;
	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Partage $partage)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO partage SET id_etab = :id_etab, id_admin = :id_admin, id_rubrique = :id_rubrique, created_at = :created_at, delete_at = :delete_at');
		// Assignation des valeurs pour id_etab, nom_dirig, prenom_dirig
		$q->bindValue(':id_etab', $partage->id_etab(), PDO::PARAM_INT);
		$q->bindValue(':id_admin', $partage->id_admin(), PDO::PARAM_INT);
		$q->bindValue(':id_rubrique', $partage->id_rubrique(), PDO::PARAM_INT);
		$q->bindValue(':created_at', $partage->created_at());
		$q->bindValue(':delete_at', $partage->delete_at());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Partage $partage)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM partage WHERE id_etab = '.$partage->id_etab().' AND id_admin ='.$partage->id_admin());
	}
	public function get($id_rubrique)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_rubrique, et retourne un objet dirig.
		$id_rubrique = (int) $id_rubrique;
		$q = $this->_db->query('SELECT * FROM partage WHERE id_rubrique = '.$id_rubrique);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Partage($donnees);
		}
		else{
			return 'vide';
		}
		
	}
	public function getPers($id_admin)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_admin, et retourne un objet personne.
		$id_admin = (int) $id_admin;
		$q = $this->_db->query('SELECT * FROM partage WHERE id_admin = '.$id_admin);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Partage($donnees);
		}
		else{
			return 'vide';
		}
	}
	public function get_partage()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_etab, et retourne un objet dirig.
		$q = $this->_db->query('SELECT * FROM partage ORDER BY id_etab DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Partage($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les dirig.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM partage ORDER BY id_etab');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partage($donnees);
		} 
		return $infos;
	}
	public function getList_not($id_etab)
	{
		// Retourne la liste de toutes les dirig.
		$infos = array();
		$id_etab = (int)$id_etab;
		$q = $this->_db->prepare('SELECT * FROM partage WHERE id_etab=:id_etab');
		$q->bindValue(':id_etab', $id_etab, PDO::PARAM_INT);
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partage($donnees);
		} 
		return $infos;
	}
	public function get_exist($id_etab, $id_admin)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_etab, et retourne un objet personne.
		$id_etab = (int)$id_etab;
		$id_admin = (int)$id_admin;
		$q = $this->_db->prepare('SELECT * FROM partage WHERE id_etab=:id_etab AND id_admin=:id_admin ORDER BY id_admin');
		$q->bindValue(':id_admin', $id_admin, PDO::PARAM_INT);
		$q->bindValue(':id_etab', $id_etab, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Partage($donnees);
		}
		else return 'vide';
	}
	public function getList_id_etab($id_etab)
	{
		// Retourne la liste de toutes les partages correspondant à id_etab.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM partage WHERE id_etab = '.$id_etab);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partage($donnees);
		} 
		return $infos;
	}
	public function getList_id_admin($id_admin)
	{
		// Retourne la liste de toutes les partages correspondant à id_admin.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM partage WHERE id_admin = '.$id_admin);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partage($donnees);
		} 
		return $infos;
	}
	public function update($id_admin, $censure)
	{
		$id_admin = (int)$id_admin;
		$censure = (int)$censure;
		// Prépare une requête de partage UPDATE.
		if ($censure==0) {
			$q = $this->_db->prepare('UPDATE partage SET censure =1 WHERE id_admin = :id_admin');
		} else {
			$q = $this->_db->prepare('UPDATE partage SET censure =0 WHERE id_admin = :id_admin');
		}
		
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_admin', $id_admin, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>