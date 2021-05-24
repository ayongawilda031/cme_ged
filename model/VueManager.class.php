<?php
class VueManager
{
	private $_db;
	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Vue $vue)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO vue SET id_personne = :id_personne, id_message = :id_message, date_vue = :date_vue');
		// Assignation des valeurs pour id_personne, nom_personne, prenom_personne
		$q->bindValue(':id_personne', $vue->id_personne(), PDO::PARAM_INT);
		$q->bindValue(':id_message', $vue->id_message(), PDO::PARAM_INT);
		$q->bindValue(':date_vue', $vue->date_vue());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Vue $vue)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM vue WHERE id_personne = '.$vue->id_personne().' AND id_message ='.$vue->id_message());
	}
	public function get($id_personne)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_personne, et retourne un objet personne.
		$id_personne = (int) $id_personne;
		$q = $this->_db->query('SELECT * FROM vue WHERE id_personne = '.$id_personne);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Vue($donnees);
	}
	public function getRub($id_message)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_message, et retourne un objet message.
		$id_message = (int) $id_message;
		$q = $this->_db->query('SELECT * FROM vue WHERE id_message = '.$id_message);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Vue($donnees);
	}
	public function get_vue()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_personne, et retourne un objet personne.
		$q = $this->_db->query('SELECT * FROM vue ORDER BY id_personne DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Vue($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les personne.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM vue ORDER BY id_personne');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Vue($donnees);
		} 
		return $infos;
	}
	public function getList_not($id_personne)
	{
		// Retourne la liste de toutes les personne.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM vue WHERE id_personne=:id_personne');
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Vue($donnees);
		} 
		return $infos;
	}
	public function get_exist($id_personne, $id_message)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_personne, et retourne un objet message.
		$id_personne = (int)$id_personne;
		$id_message = (int)$id_message;
		$q = $this->_db->prepare('SELECT * FROM vue WHERE id_personne=:id_personne AND id_message=:id_message ORDER BY id_message');
		$q->bindValue(':id_message', $id_message, PDO::PARAM_INT);
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Vue($donnees);
		}
		else return 'vide';
	}
	public function getList_id_personne($id_personne)
	{
		// Retourne la liste de toutes les vues correspondant à id_personne.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM vue WHERE id_personne = '.$id_personne);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Vue($donnees);
		} 
		return $infos;
	}
	public function getList_id_message($id_message)
	{
		// Retourne la liste de toutes les vues correspondant à id_message.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM vue WHERE id_message = '.$id_message);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Vue($donnees);
		} 
		return $infos;
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>