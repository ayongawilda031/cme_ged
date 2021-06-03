<?php 
/**
 * classe des dossiers
 */
class Dossiers
{	
	private $_id_dossier;
	private $_nom_dossier;
	private $_description_dossier;
	private $_date_dossier;
	private $_date_statut;
	private $_id_rubrique;
	private $_id_statut;
	private $_visible_dossier;
	private $_partage_dossier;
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
	public function id_dossier(){
		return $this->_id_dossier;
	}
	public function nom_dossier()
	{
		return $this->_nom_dossier;
	}
	public function description_dossier()
	{
		return $this->_description_dossier;
	}
	public function date_dossier(){
		return $this->_date_dossier;
	}
	public function date_statut(){
		return $this->_date_statut;
	}
	public function id_rubrique(){
		return $this->_id_rubrique;
	}
	public function id_statut(){
		return $this->_id_statut;
	}
	public function visible_dossier()
	{
		return $this->_visible_dossier;
	}
	public function partage_dossier()
	{
		return $this->_partage_dossier;
	}
	
	//definition des setters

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

	public function setNom_dossier($nom_dossier)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_dossier))
		{
			$this->_nom_dossier = $nom_dossier;
		}
	}
	public function setDescription_dossier($description_dossier)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($description_dossier))
		{
			$this->_description_dossier = $description_dossier;
		}
	}
	public function setDate_dossier($date_dossier)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($date_dossier))
		{
			$this->_date_dossier = $date_dossier;
		}
	}
	public function setDate_statut($date_statut)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($date_statut))
		{
			$this->_date_statut = $date_statut;
		}
	}

	public function setId_rubrique($id_rubrique)
	{
		$id_rubrique = (int) $id_rubrique;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_rubrique > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_rubrique = $id_rubrique;
		}
	}

	public function setId_statut($id_statut)
	{
		$id_statut = (int) $id_statut;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_statut > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_statut = $id_statut;
		}
	}
	public function setVisible_dossier($visible_dossier)
	{
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($visible_dossier > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_visible_dossier = $visible_dossier;
		}
	}
	public function setPartage_dossier($partage_dossier)
	{
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($partage_dossier > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_partage_dossier = $partage_dossier;
		}
	}
}
?>