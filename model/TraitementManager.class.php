<?php
class TraitementManager
{
	private $_db;
	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Traitement $traitement)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO traitement SET id_personne = :id_personne, id_rubrique = :id_rubrique, date_traitement = :date_traitement, description_traitement = :description_traitement');
		// Assignation des valeurs pour id_personne, nom_personne, prenom_personne
		$q->bindValue(':id_personne', $traitement->id_personne(), PDO::PARAM_INT);
		$q->bindValue(':id_rubrique', $traitement->id_rubrique(), PDO::PARAM_INT);
		$q->bindValue(':date_traitement', $traitement->date_traitement());
		$q->bindValue(':description_traitement', $traitement->description_traitement());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Traitement $traitement)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM traitement WHERE id_personne = '.$traitement->id_personne().' AND id_rubrique ='.$traitement->id_rubrique());
	}
	public function get($id_personne)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_personne, et retourne un objet personne.
		$id_personne = (int) $id_personne;
		$q = $this->_db->query('SELECT * FROM traitement WHERE id_personne = '.$id_personne);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Traitement($donnees);
	}
	public function getRub($id_rubrique)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_rubrique, et retourne un objet rubrique.
		$id_rubrique = (int) $id_rubrique;
		$q = $this->_db->query('SELECT * FROM traitement WHERE id_rubrique = '.$id_rubrique);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Traitement($donnees);
	}
	public function get_traitement()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_personne, et retourne un objet personne.
		$q = $this->_db->query('SELECT * FROM traitement ORDER BY id_personne DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Traitement($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les personne.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM traitement ORDER BY id_personne');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Traitement($donnees);
		} 
		return $infos;
	}
	public function getList_id_personne($id_personne)
	{
		// Retourne la liste de toutes les traitements correspondant à id_personne.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM traitement WHERE id_personne = '.$id_personne);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Traitement($donnees);
		} 
		return $infos;
	}
	public function getList_id_rubrique($id_rubrique)
	{
		// Retourne la liste de toutes les traitements correspondant à id_rubrique.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM traitement WHERE id_rubrique = '.$id_rubrique);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Traitement($donnees);
		} 
		return $infos;
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>