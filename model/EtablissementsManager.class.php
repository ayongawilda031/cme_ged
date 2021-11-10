<?php
class EtablissementsManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Etablissements $etablissement)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO etablissements SET id_etab = :id_etab, nom_etab =:nom_etab');
		// Assignation des valeurs pour id_etab, nom_etab, prenom_etab
		$q->bindValue(':id_etab', $etablissement->id_etab(), PDO::PARAM_INT);
		$q->bindValue(':nom_etab', $etablissement->nom_etab());
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(Etablissements $etablissement)
	{
		// Exécute une requête de statut DELETE.
		$this->_db->exec('DELETE FROM etablissements WHERE id_etab = '.$etablissement->id_etab());
	}
	public function get($id_etab)
	{
		// Exécute une requête de statut SELECT avec une clause WHERE sur id_etab, et retourne un objet statut.
		$id_etab = (int) $id_etab;
		$q = $this->_db->query('SELECT * FROM etablissements WHERE id_etab = '.$id_etab);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Etablissements($donnees);
	}
	public function get_etab()
	{
		// Exécute une requête de statut SELECT avec une clause DESC sur id_etab, et retourne un objet statut.
		$q = $this->_db->query('SELECT * FROM etablissements ORDER BY id_etab DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new Etablissements($donnees);
	}
	public function getList()
	{
		// Retourne la liste de toutes les statut.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM etablissements ORDER BY id_etab');
		if (!empty($q)) {
			while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
			{
				$infos[] = new Etablissements($donnees);
			} 
			return $infos;
		}
		else return array('reponse' => 'error get list', );
	}
	public function update(Etablissements $etablissement)
	{
		// Prépare une requête de statut UPDATE.
		$q = $this->_db->prepare('UPDATE etablissements SET id_etab = :id_etab, nom_etab =:nom_etab WHERE id_etab = :id_etab');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_etab', $etablissement->id_etab(), PDO::PARAM_INT);
		$q->bindValue(':nom_etab', $etablissement->nom_etab());
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}

?>