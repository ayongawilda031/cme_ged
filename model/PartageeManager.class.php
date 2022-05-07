<?php
class PartageeManager
{
	private $_db;
	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Partagee $partagee)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO partagee SET id_etab = :id_etab, id_admin = :id_admin, id_rubrique = :id_rubrique, created_at = :created_at, deleted_at = :deleted_at');
		// Assignation des valeurs pour id_etab, nom_dirig, prenom_dirig
		$q->bindValue(':id_etab', $partagee->id_etab(), PDO::PARAM_INT);
		$q->bindValue(':id_admin', $partagee->id_admin(), PDO::PARAM_INT);
		$q->bindValue(':id_rubrique', $partagee->id_rubrique(), PDO::PARAM_INT);
		$q->bindValue(':created_at', $partagee->created_at());
		$q->bindValue(':deleted_at', $partagee->deleted_at());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Partagee $partagee)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM partagee WHERE id_etab = '.$partagee->id_etab().' AND id_admin ='.$partagee->id_admin());
	}
	public function get($id_rubrique)
	{
		// Retourne la liste de toutes les partages sur l'id_rubrique
		$infos = array();
		// Exécute une requête de type SELECT avec une clause WHERE sur id_rubrique, et retourne un objet dirig.
		$id_rubrique = (int) $id_rubrique;
		$q = $this->_db->query('SELECT * FROM partagee WHERE id_rubrique = '.$id_rubrique);
		//$donnees = $q->fetch(PDO::FETCH_ASSOC);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partagee($donnees);
		} 
		return $infos;
		
	}
	public function getPers($id_admin)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_admin, et retourne un objet personne.
		$id_admin = (int) $id_admin;
		$q = $this->_db->query('SELECT * FROM partagee WHERE id_admin = '.$id_admin);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Partagee($donnees);
		}
		else{
			return 'vide';
		}
	}
	public function get_partagee()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_etab, et retourne un objet dirig.
		$q = $this->_db->query('SELECT * FROM partagee ORDER BY id_etab DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Partagee($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les partages
		$infos = array();
		$q = $this->_db->query('SELECT * FROM partagee ORDER BY id_etab');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partagee($donnees);
		} 
		return $infos;
	}
	public function getList_not($id_etab)
	{
		// Retourne la liste de toutes les dirig.
		$infos = array();
		$id_etab = (int)$id_etab;
		$q = $this->_db->prepare('SELECT * FROM partagee WHERE id_etab=:id_etab');
		$q->bindValue(':id_etab', $id_etab, PDO::PARAM_INT);
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partagee($donnees);
		} 
		return $infos;
	}
	public function get_exist($id_etab, $id_admin)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_etab, et retourne un objet personne.
		$id_etab = (int)$id_etab;
		$id_admin = (int)$id_admin;
		$q = $this->_db->prepare('SELECT * FROM partagee WHERE id_etab=:id_etab AND id_admin=:id_admin ORDER BY id_admin');
		$q->bindValue(':id_admin', $id_admin, PDO::PARAM_INT);
		$q->bindValue(':id_etab', $id_etab, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Partagee($donnees);
		}
		else return 'vide';
	}
	public function getList_id_etab($id_etab)
	{
		// Retourne la liste de toutes les partagees correspondant à id_etab.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM partagee WHERE id_etab = '.$id_etab);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partagee($donnees);
		} 
		return $infos;
	}
	public function getList_id_admin($id_admin)
	{
		// Retourne la liste de toutes les partagees correspondant à id_admin.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM partagee WHERE id_admin = '.$id_admin);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Partagee($donnees);
		} 
		return $infos;
	}
	public function update($id_admin, $censure)
	{
		$id_admin = (int)$id_admin;
		$censure = (int)$censure;
		// Prépare une requête de partagee UPDATE.
		if ($censure==0) {
			$q = $this->_db->prepare('UPDATE partagee SET censure =1 WHERE id_admin = :id_admin');
		} else {
			$q = $this->_db->prepare('UPDATE partagee SET censure =0 WHERE id_admin = :id_admin');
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