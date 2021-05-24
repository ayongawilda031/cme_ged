<?php
class MessagesManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Messages $message)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO messages SET id_message = :id_message, contenu_message =:contenu_message, date_message = :date_message, id_personne = :id_personne');
		// Assignation des valeurs pour id_message, contenu_message, description_message
		$q->bindValue(':id_message', $message->id_message(), PDO::PARAM_INT);
		$q->bindValue(':contenu_message', $message->contenu_message());
		$q->bindValue(':date_message', $message->date_message());
		$q->bindValue(':id_personne', $message->id_personne(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Messages $message)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM messages WHERE id_message = '.$message->id_message());
	}
	public function get($id_message)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_message, et retourne un objet message.
		$id_message = (int) $id_message;
		$q = $this->_db->query('SELECT * FROM messages WHERE id_message = '.$id_message);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Messages($donnees);
	}
	public function get_contenu($contenu_message)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_message, et retourne un objet message.
		//$id_message = (int) $id_message;
		$q = $this->_db->query("SELECT * FROM messages WHERE contenu_message = ".$contenu_message);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (empty($donnees)) {
			return 'vide';
		}
		else return new Messages($donnees);
	}
	public function get_rub($id_personne)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_personne, et retourne un objet personne.
		$id_personne = (int)$id_personne;
		$q = $this->_db->query('SELECT * FROM messages WHERE id_personne = '.$id_personne);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Messages($donnees);
	}
	public function get_message()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_message, et retourne un objet message.
		$q = $this->_db->query('SELECT * FROM messages ORDER BY id_message DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Messages($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les message.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM messages ORDER BY id_message DESC');
		//var_dump($q);
		if($q==true){
			while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
			{
				$infos[] = new Messages($donnees);
			} 

		}
		else $infos[]=null;
		return $infos;
	}
	public function getList_exist($id_personne, $id_message)
	{
		// Retourne la liste de toutes les message.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM messages WHERE id_personne=:id_personne AND id_message=:id_message ORDER BY id_message');
		$q->bindValue(':id_message', $id_message, PDO::PARAM_INT);
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Messages($donnees);
		} 
		return $infos;
	}
	public function get_exist($id_personne, $id_message)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_personne, et retourne un objet message.
		$id_personne = (int)$id_personne;
		$id_message = (int)$id_message;
		$q = $this->_db->prepare('SELECT * FROM messages WHERE id_personne=:id_personne AND id_message=:id_message ORDER BY id_message');
		$q->bindValue(':id_message', $id_message, PDO::PARAM_INT);
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Messages($donnees);
		}
		else return 'vide';
	}
	public function getList_not($id_personne)
	{
		// Retourne la liste de toutes les personne.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM messages WHERE id_personne!=:id_personne');
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Messages($donnees);
		} 
		return $infos;
	}
	public function update(Messages $message)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE messages SET id_message = :id_message, contenu_message =:contenu_message, date_message = :date_message, id_personne = :id_personne');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_message', $message->id_message(), PDO::PARAM_INT);
		$q->bindValue(':contenu_message', $message->contenu_message());
		$q->bindValue(':date_message', $message->date_message());
		$q->bindValue(':id_personne', $message->id_personne(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function update_id_personne($id_personne, $id_message)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE messages SET id_personne = :id_personne WHERE id_message = :id_message');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_message', $id_message, PDO::PARAM_INT);
		$q->bindValue(':id_personne', $id_personne);
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}


}

?>