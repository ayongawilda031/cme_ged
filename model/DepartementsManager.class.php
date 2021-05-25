<?php
class DepartementsManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Departements $departement)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO departements SET id_dep = :id_dep, nom_dep =:nom_dep, id_etab = :id_etab');
		// Assignation des valeurs pour id_dep, nom_dep, description_dep
		$q->bindValue(':id_dep', $departement->id_dep(), PDO::PARAM_INT);
		$q->bindValue(':nom_dep', $departement->nom_dep());
		$q->bindValue(':id_etab', $departement->id_etab(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Departements $departement)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM departements WHERE id_dep = '.$departement->id_dep());
	}
	public function get($id_dep)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_dep, et retourne un objet message.
		$id_dep = (int) $id_dep;
		$q = $this->_db->query('SELECT * FROM departements WHERE id_dep = '.$id_dep);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Departements($donnees);
	}
	public function get_nom($nom_dep)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_dep, et retourne un objet message.
		//$id_dep = (int) $id_dep;
		$q = $this->_db->query("SELECT * FROM departements WHERE nom_dep = ".$nom_dep);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (empty($donnees)) {
			return 'vide';
		}
		else return new Departements($donnees);
	}
	public function get_dep_by_etab($id_etab)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_etab, et retourne un objet etab.
		$id_etab = (int)$id_etab;
		$q = $this->_db->query('SELECT * FROM departements WHERE id_etab = '.$id_etab);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Departements($donnees);
	}
	public function get_dep()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_dep, et retourne un objet message.
		$q = $this->_db->query('SELECT * FROM departements ORDER BY id_dep DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Departements($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les message.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM departements ORDER BY id_dep DESC');
		//var_dump($q);
		if($q==true){
			while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
			{
				$infos[] = new Departements($donnees);
			} 
		}
		else $infos[]=null;
		return $infos;
	}
	public function getList_exist($id_etab, $id_dep)
	{
		// Retourne la liste de toutes les message.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM departements WHERE id_etab=:id_etab AND id_dep=:id_dep ORDER BY id_dep');
		$q->bindValue(':id_dep', $id_dep, PDO::PARAM_INT);
		$q->bindValue(':id_etab', $id_etab, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Departements($donnees);
		} 
		return $infos;
	}
	public function get_exist($id_etab, $id_dep)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_etab, et retourne un objet message.
		$id_etab = (int)$id_etab;
		$id_dep = (int)$id_dep;
		$q = $this->_db->prepare('SELECT * FROM departements WHERE id_etab=:id_etab AND id_dep=:id_dep ORDER BY id_dep');
		$q->bindValue(':id_dep', $id_dep, PDO::PARAM_INT);
		$q->bindValue(':id_etab', $id_etab, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Departements($donnees);
		}
		else return 'vide';
	}
	public function getList_not($id_etab)
	{
		// Retourne la liste de toutes les etab.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM departements WHERE id_etab!=:id_etab');
		$q->bindValue(':id_etab', $id_etab, PDO::PARAM_INT);
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Departements($donnees);
		} 
		return $infos;
	}
	public function update(Departements $departement)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE departements SET id_dep = :id_dep, nom_dep =:nom_dep, id_etab = :id_etab');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_dep', $departement->id_dep(), PDO::PARAM_INT);
		$q->bindValue(':nom_dep', $departement->nom_dep());
		$q->bindValue(':id_etab', $departement->id_etab(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function update_id_etab($id_etab, $id_dep)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE departements SET id_etab = :id_etab WHERE id_dep = :id_dep');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_dep', $id_dep, PDO::PARAM_INT);
		$q->bindValue(':id_etab', $id_etab);
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}


}

?>