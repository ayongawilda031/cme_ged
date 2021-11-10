<?php

class RubriquesManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Rubriques $rubrique)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO rubriques SET id_rubrique = :id_rubrique, nom_rubrique =:nom_rubrique, id_admin=:id_admin, id_etab=:id_etab, visible_rubrique =:visible_rubrique, partage_rubrique =:partage_rubrique');
		// Assignation des valeurs pour id_rubrique, nom_rubrique, prenom_rubrique
		$q->bindValue(':id_rubrique', $rubrique->id_rubrique(), PDO::PARAM_INT);
		$q->bindValue(':nom_rubrique', $rubrique->nom_rubrique());
		$q->bindValue(':id_admin', $rubrique->id_admin());
		$q->bindValue(':id_etab', $rubrique->id_etab());
		$q->bindValue(':visible_rubrique', $rubrique->visible_rubrique());
		$q->bindValue(':partage_rubrique', $rubrique->partage_rubrique());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Rubriques $rubrique)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM rubriques WHERE id_rubrique = '.$rubrique->id_rubrique());
	}
	public function get($id_rubrique)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_rubrique, et retourne un objet rubrique.
		$id_rubrique = (int) $id_rubrique;
		$q = $this->_db->query('SELECT * FROM rubriques WHERE id_rubrique = '.$id_rubrique);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Rubriques($donnees);
	}
	public function get_rubrique()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_rubrique, et retourne un objet rubrique.
		$q = $this->_db->query('SELECT * FROM rubriques ORDER BY id_rubrique DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Rubriques($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les rubrique.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM rubriques ORDER BY id_rubrique');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Rubriques($donnees);
		} 
		return $infos;
	}
	public function getListById($id_admin=null, $id_etab=null)
	{
		// Retourne la liste de toutes les rubrique.
		if ($id_admin!=null) {
			$id_admin = (int)$id_admin;
			$q = $this->_db->query('SELECT * FROM rubriques WHERE id_admin = '.$id_admin.' OR partage_rubrique=1 ORDER BY id_rubrique');
		}
		elseif ($id_etab!=null) {
			$id_etab = (int)$id_etab;
			$q = $this->_db->query('SELECT * FROM rubriques WHERE id_etab = '.$id_etab.' OR partage_rubrique=1 ORDER BY id_rubrique');
		}
		else {
			$q = $this->_db->query('SELECT * FROM rubriques ORDER BY id_rubrique');
		}
		$infos = array();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Rubriques($donnees);
		} 
		return $infos;
	}
	public function update(Rubriques $rubrique)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE rubriques SET nom_rubrique =:nom_rubrique, id_admin=:id_admin, id_etab=:id_etab, visible_rubrique =:visible_rubrique, partage_rubrique =:partage_rubrique WHERE id_rubrique = :id_rubrique');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_rubrique', $rubrique->id_rubrique(), PDO::PARAM_INT);
		$q->bindValue(':nom_rubrique', $rubrique->nom_rubrique());
		$q->bindValue(':id_admin', $rubrique->id_admin(), PDO::PARAM_INT);
		$q->bindValue(':id_etab', $rubrique->id_etab(), PDO::PARAM_INT);
		$q->bindValue(':visible_rubrique', $rubrique->visible_rubrique(), PDO::PARAM_INT);
		$q->bindValue(':partage_rubrique', $rubrique->partage_rubrique(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function updateVisible($id_rubrique, $visible_rubrique)
	{
		$id_rubrique = (int)$id_rubrique;
		$visible_rubrique = (int)$visible_rubrique;
		// Prépare une requête de rubriques UPDATE.
		if ($visible_rubrique==0) {
			$q = $this->_db->prepare('UPDATE rubriques SET visible_rubrique =1 WHERE id_rubrique = :id_rubrique');
		} else {
			$q = $this->_db->prepare('UPDATE rubriques SET visible_rubrique =0 WHERE id_rubrique = :id_rubrique');
		}
		
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_rubrique', $id_rubrique, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}

?>