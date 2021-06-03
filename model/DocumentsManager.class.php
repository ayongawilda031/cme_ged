<?php

class DocumentsManager
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function add(Documents $documents)
	{
		// Préparation de la requête d'insertion.
		$q = $this->_db->prepare('INSERT INTO documents SET  id_document = :id_document, nom_document = :nom_document, description_document = :description_document,  taille_document =:taille_document, extension_document = :extension_document, chemin_document = :chemin_document, date_document = :date_document, id_dossier = :id_dossier, id_personne = :id_personne, id_type = :id_type');
		// Assignation des valeurs pour id_document, nom_document, taille_document, extension_document, extension_document, id_type de la documents
		$q->bindValue(':id_document', $documents->id_document(), PDO::PARAM_INT);
		$q->bindValue(':nom_document', $documents->nom_document());
		$q->bindValue(':description_document', $documents->description_document());
		$q->bindValue(':taille_document', $documents->taille_document());
		$q->bindValue(':extension_document', $documents->extension_document());
		$q->bindValue(':chemin_document', $documents->chemin_document());
		$q->bindValue(':date_document', $documents->date_document());
		$q->bindValue(':id_dossier', $documents->id_dossier(), PDO::PARAM_INT);
		$q->bindValue(':id_personne', $documents->id_personne(), PDO::PARAM_INT);
		$q->bindValue(':id_type', $documents->id_type(), PDO::PARAM_INT);
		
		// Exécution de la requête.
		$q->execute();
	}
	public function delete(documents $documents)
	{
		// Exécute une requête de type DELETE.
		$this->_db->exec('DELETE FROM documents WHERE id_document = '.$documents->id_document());
	}
	public function get($id_document)
	{
		// Exécute une requête de type SELECT avec une clause WHERE, et retourne un objet documents.
		$id_document = (int) $id_document;
		$q = $this->_db->query('SELECT * FROM documents WHERE id_document = '.$id_document);
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new documents($donnees);
	}
	public function get_last()
	{
		// Exécute une requête de type SELECT avec une clause DESC sur id_document, et retourne un objet personne.
		$q = $this->_db->query('SELECT * FROM documents ORDER BY id_document DESC');
		$donnees = $q->fetch(PDO::FETCH_ASSOC);
		return new documents($donnees);
	}
	public function getList_idSess($id_type)
	{
		// Retourne la liste de toutes les documents.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM documents WHERE id_type=? ORDER BY id_document');
		$q->execute([$id_type]);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new documents($donnees);
		} 
		return $infos;
	}
	public function getList_idDoss($id_dossier)
	{
		// Retourne la liste de toutes les documents.
		$infos = array();
		$q = $this->_db->prepare('SELECT * FROM documents WHERE id_dossier=? ORDER BY id_document');
		$q->execute([$id_dossier]);
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new documents($donnees);
		} 
		return $infos;
	}
	public function getList()
	{
		// Retourne la liste de toutes les documents à l'exception des cv.
		$infos = array();
		$q = $this->_db->query('SELECT * FROM documents ORDER BY id_document');
		while ($donnees = $q->fetch(PDO::FETCH_ASSOC))
		{
			$infos[] = new documents($donnees);
		} 
		return $infos;
	}
	public function update(Documents $documents)
	{
		// Prépare une requête de type UPDATE.
		$q = $this->_db->prepare('UPDATE documents SET nom_document = :nom_document, description_document = :description_document,  taille_document =:taille_document, extension_document = :extension_document, chemin_document = :chemin_document, date_document = :date_document, id_dossier = :id_dossier, id_personne = :id_personne, id_type = :id_type, visible_document =:visible_document, partage_document =:partage_document WHERE id_document = :id_document');
		// Assignation des valeurs à la requête.
		$q->bindValue(':id_document', $documents->id_document(), PDO::PARAM_INT);
		$q->bindValue(':nom_document', $documents->nom_document());
		$q->bindValue(':description_document', $documents->description_document());
		$q->bindValue(':taille_document', $documents->taille_document());
		$q->bindValue(':extension_document', $documents->extension_document());
		$q->bindValue(':chemin_document', $documents->chemin_document());
		$q->bindValue(':date_document', $documents->date_document());
		$q->bindValue(':id_dossier', $documents->id_dossier(), PDO::PARAM_INT);
		$q->bindValue(':id_personne', $documents->id_personne(), PDO::PARAM_INT);
		$q->bindValue(':id_type', $documents->id_type(), PDO::PARAM_INT);
		$q->bindValue(':visible_document', $document->visible_document(), PDO::PARAM_INT);
		$q->bindValue(':partage_document', $document->partage_document(), PDO::PARAM_INT);
		
		// Exécution de la requête.
		$q->execute();
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>