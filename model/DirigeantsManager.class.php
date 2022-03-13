<?php

class DirigeantsManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Dirigeants $dirigeant)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO dirigeants SET  id_dirig = :id_dirig, fonction_dirig = :fonction_dirig, droit_dirig = :droit_dirig,  grade_dirig =:grade_dirig, id_admin = :id_admin, id_etab = :id_etab, id_dep = :id_dep, id_classe=:id_classe');
		// Assignation des valeurs pour id_dirig, fonction_dirig, grade_dirig, extension_dirig, extension_dirig, id_dep de la Dirigeants
		$q->bindValue(':id_dirig', $dirigeant->id_dirig(), PDO::PARAM_INT);
		$q->bindValue(':fonction_dirig', $dirigeant->fonction_dirig());
		$q->bindValue(':droit_dirig', $dirigeant->droit_dirig());
		$q->bindValue(':grade_dirig', $dirigeant->grade_dirig());
		$q->bindValue(':id_admin', $dirigeant->id_admin(), PDO::PARAM_INT);
		$q->bindValue(':id_etab', $dirigeant->id_etab(), PDO::PARAM_INT);
		$q->bindValue(':id_dep', $dirigeant->id_classe(), PDO::PARAM_INT);
		$q->bindValue(':id_classe', $dirigeant->id_classe(), PDO::PARAM_INT);
		
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Dirigeants $dirigeant)
	{
		// Exécute une requête de dep DELETE.
		$this->_db->exec('DELETE FROM dirigeants WHERE id_dirig = '.$dirigeant->id_dirig());
	}
	public function get($id_dirig)
	{
		// Exécute une requête de dep SELECT avec une clause WHERE, et retourne un objet Dirigeants.
		$id_dirig = (int) $id_dirig;
		$q = $this->_db->query('SELECT * FROM dirigeants WHERE id_dirig = '.$id_dirig);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Dirigeants($donnees);
	}
	public function get_last()
	{
		// Exécute une requête de dep SELECT avec une clause DESC sur id_dirig, et retourne un objet etab.
		$q = $this->_db->query('SELECT * FROM dirigeants ORDER BY id_dirig DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Dirigeants($donnees);
	}
	public function getList_idDep($id_dep)
	{
		// Retourne la liste de toutes les Dirigeants.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM dirigeants WHERE id_dep=? ORDER BY id_dep');
		$q->execute([$id_dep]);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Dirigeants($donnees);
		} 
		return $infos;
	}
	public function getList_idAdmin($id_admin)
	{
		// Retourne la liste de toutes les Dirigeants.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM dirigeants WHERE id_admin=? ORDER BY id_admin');
		$q->execute([$id_admin]);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Dirigeants($donnees);
		} 
		return $infos;
	}
	public function getList()
	{
		// Retourne la liste de toutes les dirigeants à l'exception des cv.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM dirigeants ORDER BY id_dirig');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Dirigeants($donnees);
		} 
		return $infos;
	}
	public function getListById_etab($id_etab)
	{
		// Retourne la liste de toutes les statut.
		$id_etab = (int)$id_etab;
		$infos = array();
		$q = $this->_db->query('SELECT * FROM dirigeants WHERE id_etab='.$id_etab);
		while($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Dirigeants($donnees);
		} 
		return $infos;
	}
	public function getListById_admin($id_admin)
	{
		// Retourne la liste de toutes les statut.
		$id_admin = (int)$id_admin;
		$infos = array();
		$q = $this->_db->query('SELECT * FROM dirigeants WHERE id_admin='.$id_admin);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Dirigeants($donnees);
		} 
		return $infos;
	}
	
	public function get_Testposte($poste)
	{
		// Exécute une requête de type SELECT avec une clause WHERE, et retourne un objet sessions.
		$req = $this->_db->prepare("SELECT * FROM dirigeants WHERE fonction_dirig=?");
		$req->execute([$poste]);
		$donnees1 = $req->fetch(PDO::FETCH_ASSOC);
		if (empty($donnees1)) {
			return 'Error data';
		}
		else{
			return new Personnes($donnees1);
		}
	}
	public function update(Dirigeants $dirigeant)
	{
		// Prépare une requête de dep UPDATE.
		$q = $this->_db->prepare('UPDATE dirigeants SET id_dirig = :id_dirig, fonction_dirig = :fonction_dirig, droit_dirig = :droit_dirig,  grade_dirig =:grade_dirig, id_admin = :id_admin, id_etab = :id_etab, id_dep = :id_dep, id_classe=:id_classe');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_dirig', $dirigeant->id_dirig(), PDO::PARAM_INT);
		$q->bindValue(':fonction_dirig', $dirigeant->fonction_dirig());
		$q->bindValue(':droit_dirig', $dirigeant->droit_dirig());
		$q->bindValue(':grade_dirig', $dirigeant->grade_dirig());
		$q->bindValue(':id_admin', $dirigeant->id_admin(), PDO::PARAM_INT);
		$q->bindValue(':id_etab', $dirigeant->id_etab(), PDO::PARAM_INT);
		$q->bindValue(':id_dep', $dirigeant->id_classe(), PDO::PARAM_INT);
		$q->bindValue(':id_classe', $dirigeant->id_classe(), PDO::PARAM_INT);
		
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>