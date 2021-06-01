<?php
class RoleManager
{
	private $_db;
	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Role $role)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO role SET id_dirig = :id_dirig, id_personne = :id_personne, date_role = :date_role, censure = :censure');
		// Assignation des valeurs pour id_dirig, nom_dirig, prenom_dirig
		$q->bindValue(':id_dirig', $role->id_dirig(), PDO::PARAM_INT);
		$q->bindValue(':id_personne', $role->id_personne(), PDO::PARAM_INT);
		$q->bindValue(':date_role', $role->date_role());
		$q->bindValue(':censure', $role->censure(), PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Role $role)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM role WHERE id_dirig = '.$role->id_dirig().' AND id_personne ='.$role->id_personne());
	}
	public function get($id_dirig)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_dirig, et retourne un objet dirig.
		$id_dirig = (int) $id_dirig;
		$q = $this->_db->query('SELECT * FROM role WHERE id_dirig = '.$id_dirig);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Role($donnees);
		}
		else{
			return 'vide';
		}
		
	}
	public function getPers($id_personne)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_personne, et retourne un objet personne.
		$id_personne = (int) $id_personne;
		$q = $this->_db->query('SELECT * FROM role WHERE id_personne = '.$id_personne);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Role($donnees);
		}
		else{
			return 'vide';
		}
	}
	public function get_role()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_dirig, et retourne un objet dirig.
		$q = $this->_db->query('SELECT * FROM role ORDER BY id_dirig DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Role($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les dirig.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM role ORDER BY id_dirig');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Role($donnees);
		} 
		return $infos;
	}
	public function getList_not($id_dirig)
	{
		// Retourne la liste de toutes les dirig.
		$infos = array();
		$id_dirig = (int)$id_dirig;
		$q = $this->_db->prepare('SELECT * FROM role WHERE id_dirig=:id_dirig');
		$q->bindValue(':id_dirig', $id_dirig, PDO::PARAM_INT);
		$q->execute();
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Role($donnees);
		} 
		return $infos;
	}
	public function get_exist($id_dirig, $id_personne)
	{
		// Exécute une requête de type SELECT avec une clause WHERE sur id_dirig, et retourne un objet personne.
		$id_dirig = (int)$id_dirig;
		$id_personne = (int)$id_personne;
		$q = $this->_db->prepare('SELECT * FROM role WHERE id_dirig=:id_dirig AND id_personne=:id_personne ORDER BY id_personne');
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		$q->bindValue(':id_dirig', $id_dirig, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		if (!empty($donnees)) {
			return new Role($donnees);
		}
		else return 'vide';
	}
	public function getList_id_dirig($id_dirig)
	{
		// Retourne la liste de toutes les Roles correspondant à id_dirig.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM role WHERE id_dirig = '.$id_dirig);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Role($donnees);
		} 
		return $infos;
	}
	public function getList_id_personne($id_personne)
	{
		// Retourne la liste de toutes les Roles correspondant à id_personne.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM role WHERE id_personne = '.$id_personne);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new Role($donnees);
		} 
		return $infos;
	}
	public function update($id_personne, $censure)
	{
		$id_personne = (int)$id_personne;
		$censure = (int)$censure;
		// Prépare une requête de role UPDATE.
		if ($censure==0) {
			$q = $this->_db->prepare('UPDATE role SET censure =1 WHERE id_personne = :id_personne');
		} else {
			$q = $this->_db->prepare('UPDATE role SET censure =0 WHERE id_personne = :id_personne');
		}
		
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_personne', $id_personne, PDO::PARAM_INT);
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>