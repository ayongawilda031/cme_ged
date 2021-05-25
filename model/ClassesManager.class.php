<?php
class ClassesManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Classes $classe)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO classes SET id_classe = :id_classe, nom_classe =:nom_classe, id_dep = :id_dep');
		// Assignation des valeurs pour id_classe, nom_classe, description_classe
		$q->bindValue(':id_classe', $classe->id_classe(), PDO::PARAM_INT);
		$q->bindValue(':nom_classe', $classe->nom_classe());
		$q->bindValue(':id_dep', $classe->id_dep(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Classes $classe)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM classes WHERE id_classe = '.$classe->id_classe());
	}
	public function get($id_classe)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_classe, et retourne un objet message.
		$id_classe = (int) $id_classe;
		$q = $this->_db->query('SELECT * FROM classes WHERE id_classe = '.$id_classe);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Classes($donnees);
	}
	public function get_nom($nom_classe)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_classe, et retourne un objet message.
		//$id_classe = (int) $id_classe;
		$q = $this->_db->query("SELECT * FROM classes WHERE nom_classe = ".$nom_classe);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (empty($donnees)) {
			return 'vide';
		}
		else return new Classes($donnees);
	}
	public function get_classe_by_dep($id_dep)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_dep, et retourne un objet dep.
		$id_dep = (int)$id_dep;
		$q = $this->_db->query('SELECT * FROM classes WHERE id_dep = '.$id_dep);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Classes($donnees);
	}
	public function get_classe()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_classe, et retourne un objet message.
		$q = $this->_db->query('SELECT * FROM classes ORDER BY id_classe DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Classes($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les message.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM classes ORDER BY id_classe DESC');
		//var_dump($q);
		if($q==true){
			while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
			{
				$infos[] = new Classes($donnees);
			} 
		}
		else $infos[]=null;
		return $infos;
	}
	public function getList_exist($id_dep, $id_classe)
	{
		// Retourne la liste de toutes les message.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM classes WHERE id_dep=:id_dep AND id_classe=:id_classe ORDER BY id_classe');
		$q->bindValue(':id_classe', $id_classe, PDO::PARAM_INT);
		$q->bindValue(':id_dep', $id_dep, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Classes($donnees);
		} 
		return $infos;
	}
	public function get_exist($id_dep, $id_classe)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_dep, et retourne un objet message.
		$id_dep = (int)$id_dep;
		$id_classe = (int)$id_classe;
		$q = $this->_db->prepare('SELECT * FROM classes WHERE id_dep=:id_dep AND id_classe=:id_classe ORDER BY id_classe');
		$q->bindValue(':id_classe', $id_classe, PDO::PARAM_INT);
		$q->bindValue(':id_dep', $id_dep, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Classes($donnees);
		}
		else return 'vide';
	}
	public function getList_not($id_dep)
	{
		// Retourne la liste de toutes les dep.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM classes WHERE id_dep!=:id_dep');
		$q->bindValue(':id_dep', $id_dep, PDO::PARAM_INT);
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Classes($donnees);
		} 
		return $infos;
	}
	public function update(Classes $classe)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE classes SET id_classe = :id_classe, nom_classe =:nom_classe, id_dep = :id_dep');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_classe', $classe->id_classe(), PDO::PARAM_INT);
		$q->bindValue(':nom_classe', $classe->nom_classe());
		$q->bindValue(':id_dep', $classe->id_dep(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function update_id_dep($id_dep, $id_classe)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE classes SET id_dep = :id_dep WHERE id_classe = :id_classe');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_classe', $id_classe, PDO::PARAM_INT);
		$q->bindValue(':id_dep', $id_dep);
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}


}

?>