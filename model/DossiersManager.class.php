<?php

class DossiersManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Dossiers $dossier)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO dossiers SET id_dossier = :id_dossier, nom_dossier =:nom_dossier, description_dossier = :description_dossier, date_dossier = :date_dossier, date_statut = :date_statut, id_rubrique = :id_rubrique,  id_statut = :id_statut');
		// Assignation des valeurs pour id_dossier, nom_dossier, description_dossier
		$q->bindValue(':id_dossier', $dossier->id_dossier(), PDO::PARAM_INT);
		$q->bindValue(':nom_dossier', $dossier->nom_dossier());
		$q->bindValue(':description_dossier', $dossier->description_dossier());
		$q->bindValue(':date_dossier', $dossier->date_dossier());
		$q->bindValue(':date_statut', $dossier->date_statut());
		$q->bindValue(':id_rubrique', $dossier->id_rubrique(), PDO::PARAM_INT);
		$q->bindValue(':id_statut', $dossier->id_statut(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Dossiers $dossier)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM dossiers WHERE id_dossier = '.$dossier->id_dossier());
	}
	public function get($id_dossier)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_dossier, et retourne un objet dossier.
		$id_dossier = (int) $id_dossier;
		$q = $this->_db->query('SELECT * FROM dossiers WHERE id_dossier = '.$id_dossier);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Dossiers($donnees);
	}
	public function get_nom($nom_dossier)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_dossier, et retourne un objet dossier.
		//$id_dossier = (int) $id_dossier;
		$q = $this->_db->query("SELECT * FROM dossiers WHERE nom_dossier = ".$nom_dossier);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (empty($donnees)) {
			return 'vide';
		}
		else return new Dossiers($donnees);
	}
	public function get_rub($id_rubrique)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_rubrique, et retourne un objet rubrique.
		$id_rubrique = (int)$id_rubrique;
		$q = $this->_db->query('SELECT * FROM dossiers WHERE id_rubrique = '.$id_rubrique);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Dossiers($donnees);
	}
	public function get_dossier()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_dossier, et retourne un objet dossier.
		$q = $this->_db->query('SELECT * FROM dossiers ORDER BY id_dossier DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Dossiers($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les dossier.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM dossiers ORDER BY id_dossier');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Dossiers($donnees);
		} 
		return $infos;
	}
	public function getListRub($id_rubrique)
	{
		// Retourne la liste de toutes les dossier.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM dossiers WHERE id_rubrique='.$id_rubrique.' ORDER BY id_dossier');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Dossiers($donnees);
		} 
		return $infos;
	}
	public function update(Dossiers $dossier)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE dossiers SET nom_dossier =:nom_dossier, description_dossier = :description_dossier, date_dossier = :date_dossier, date_statut = :date_statut, id_rubrique = :id_rubrique,  id_statut = :id_statut, visible_rubrique =:visible_rubrique, partage_rubrique =:partage_rubrique WHERE id_dossier = :id_dossier');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_dossier', $dossier->id_dossier(), PDO::PARAM_INT);
		$q->bindValue(':nom_dossier', $dossier->nom_dossier());
		$q->bindValue(':description_dossier', $dossier->description_dossier());
		$q->bindValue(':date_dossier', $dossier->date_dossier());
		$q->bindValue(':date_statut', $statut->date_statut());
		$q->bindValue(':id_rubrique', $dossier->id_rubrique(), PDO::PARAM_INT);
		$q->bindValue(':id_statut', $dossier->id_statut(), PDO::PARAM_INT);
		$q->bindValue(':visible_dossier', $dossier->visible_dossier(), PDO::PARAM_INT);
		$q->bindValue(':partage_dossier', $dossier->partage_dossier(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function update_id_rubrique($id_rubrique, $id_dossier)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE dossiers SET id_rubrique = :id_rubrique WHERE id_dossier = :id_dossier');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_dossier', $id_dossier, PDO::PARAM_INT);
		$q->bindValue(':id_rubrique', $id_rubrique);
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}


}

?>