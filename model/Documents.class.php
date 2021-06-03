<?php 
/**
 * classe des documents
 */
class Documents
{	
	private $_id_document;
	private $_nom_document;
	private $_description_document;
	private $_taille_document;
	private $_extension_document;
	private $_chemin_document;
	private $_date_document;	
	private $_id_dossier;	
	private $_id_personne;	
	private $_id_type;
	private $_visible_document;
	private $_partage_document;
	public function __construct(array $donnees)
	{
		foreach ($donnees as $key => $value)
		{
			$method = 'set'.ucfirst($key);
			if (method_exists($this, $method))
			{
				// On appelle le setter.
				$this->$method($value);
			}
		}
	}
	//definition de getters
	public function id_document(){
		return $this->_id_document;
	}
	public function nom_document()
	{
		return $this->_nom_document;
	}
	public function description_document()
	{
		return $this->_description_document;
	}
	public function taille_document(){
		return $this->_taille_document;
	}
	public function extension_document(){
		return $this->_extension_document;
	}
	public function chemin_document(){
		return $this->_chemin_document;
	}
	public function pseudo_document(){
		return $this->_pseudo_document;
	}
	public function date_document(){
		return $this->_date_document;
	}
	public function id_dossier(){
		return $this->_id_dossier;
	}
	public function id_personne(){
		return $this->_id_personne;
	}
	public function id_type(){
		return $this->_id_type;
	}
	public function visible_document()
	{
		return $this->_visible_document;
	}
	public function partage_document()
	{
		return $this->_partage_document;
	}
	
	//definition des setters

	public function setId_document($id_document)
	{
		$id_document = (int) $id_document;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_document > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_document = $id_document;
		}
	}

	public function setNom_document($nom_document)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_document))
		{
			$this->_nom_document = $nom_document;
		}
	}
	public function setdescription_document($description_document)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($description_document))
		{
			$this->_description_document = $description_document;
		}
	}
	public function setTaille_document($taille_document)
	{
		$taille_document = (int) $taille_document;
		// On vérifie ensuite si ce nombre est bien strictement positif.
		if ($taille_document > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_taille_document = $taille_document;
		}
	}
	public function setExtension_document($extension_document)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($extension_document))
		{
			$this->_extension_document = $extension_document;
		}
	}
	public function setChemin_document($chemin_document)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($chemin_document))
		{
			$this->_chemin_document = $chemin_document;
		}
	}
	public function setPseudo_document($pseudo_document)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($pseudo_document))
		{
			$this->_pseudo_document = $pseudo_document;
		}
	}
	public function setDate_document($date_document)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($date_document))
		{
			$this->_date_document = $date_document;
		}
	}

	public function setId_dossier($id_dossier)
	{
		$id_dossier = (int) $id_dossier;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_dossier > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_dossier = $id_dossier;
		}
	}

	public function setId_personne($id_personne)
	{
		$id_personne = (int) $id_personne;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_personne > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_personne = $id_personne;
		}
	}

	public function setId_type($id_type)
	{
		$id_type = (int) $id_type;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_type > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_type = $id_type;
		}
	}
	public function setVisible_document($visible_document)
	{
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($visible_document > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_visible_document = $visible_document;
		}
	}
	public function setPartage_document($partage_document)
	{
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($partage_document > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_partage_document = $partage_document;
		}
	}
}
?>