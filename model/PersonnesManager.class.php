<?php

class PersonnesManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Personnes $personne)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO personnes SET id_personne = :id_personne, nom_personne =:nom_personne, prenom_personne = :prenom_personne, fonction_personne = :fonction_personne, tel_personne = :tel_personne, pseudo_personne = :pseudo_personne, password_personne = :password_personne');
		// Assignation des valeurs pour id_personne, nom_personne, prenom_personne
		$q->bindValue(':id_personne', $personne->id_personne(), PDO::PARAM_INT);
		$q->bindValue(':nom_personne', $personne->nom_personne());
		$q->bindValue(':prenom_personne', $personne->prenom_personne());
		$q->bindValue(':fonction_personne', $personne->fonction_personne());
		$q->bindValue(':tel_personne', $personne->tel_personne());
		$q->bindValue(':pseudo_personne', $personne->pseudo_personne());
		$q->bindValue(':password_personne', $personne->password_personne());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Personnes $personne)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM personnes WHERE id_personne = '.$personne->id_personne());
	}
	public function get($id_personne)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_personne, et retourne un objet personne.
		$id_personne = (int) $id_personne;
		$q = $this->_db->query('SELECT * FROM personnes WHERE id_personne = '.$id_personne);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Personnes($donnees);
	}
	public function get_personne()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_personne, et retourne un objet personne.
		$q = $this->_db->query('SELECT * FROM personnes ORDER BY id_personne DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Personnes($donnees);
	}
	public function get_Testpseudo($pseudo)
	{
		// Exécute une requête de type SELECT avec une clause WHERE, et retourne un objet sessions.
		$req = $this->_db->prepare("SELECT * FROM personnes WHERE pseudo_personne=?");
		$req->execute([$pseudo]);
		$donnees1 = $req->fetch(PDO::FETCH_ASSOC);
		if (empty($donnees1)) {
			return 'Error data';
		}
		else{
			return new Personnes($donnees1);
		}
	}
	public function get_pseudo($pseudo, $password)
	{
		// Exécute une requête de type SELECT avec une clause WHERE, et retourne un objet sessions.
		$req = $this->_db->prepare("SELECT * FROM personnes WHERE pseudo_personne=? AND password_personne=?");
		$req->execute([$pseudo, $password]);
		$donnees1 = $req->fetch(PDO::FETCH_ASSOC);
		if (empty($donnees1)) {
			return 'Error data';
		}
		else{
			return new Personnes($donnees1);
		}
	}
	public function getList()
	{
		// Retourne la liste de toutes les personne.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM personnes ORDER BY id_personne');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Personnes($donnees);
		} 
		return $infos;
	}
	public function update(Personnes $personne)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE personnes SET id_personne = :id_personne, nom_personne =:nom_personne, prenom_personne = :prenom_personne, fonction_personne = :fonction_personne, tel_personne = :tel_personne, pseudo_personne = :pseudo_personne, password_personne = :password_personne WHERE id_personne = :id_personne');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_personne', $personne->id_personne(), PDO::PARAM_INT);
		$q->bindValue(':nom_personne', $personne->nom_personne());
		$q->bindValue(':prenom_personne', $personne->prenom_personne());
		$q->bindValue(':fonction_personne', $personne->fonction_personne());
		$q->bindValue(':tel_personne', $personne->tel_personne());
		$q->bindValue(':pseudo_personne', $personne->pseudo_personne());
		$q->bindValue(':password_personne', $personne->password_personne());
		// Exécution de la requête.
		$q->execute();
	}
	public function update_tel_personne($tel_personne, $id_personne)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE personnes SET tel_personne = :tel_personne WHERE id_personne = :id_personne');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		$q->bindValue(':tel_personne', $tel_personne);
		// Exécution de la requête.
		$q->execute();
	}
	public function update_pseudo_personne($pseudo_personne, $id_personne)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE personnes SET pseudo_personne = :pseudo_personne WHERE id_personne = :id_personne');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		$q->bindValue(':pseudo_personne', $pseudo_personne);
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}


}

?>