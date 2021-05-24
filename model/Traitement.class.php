<?php
/**
 * classe des Traitements
 */
class Traitement
{	
	private $_id_personne;
	private $_id_rubrique;
	private $_date_traitement;
	private $_description_traitement;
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
	public function id_personne(){
		return $this->_id_personne;
	}
	public function id_rubrique(){
		return $this->_id_rubrique;
	}
	public function date_traitement(){
		return $this->_date_traitement;
	}
	public function description_traitement(){
		return $this->_description_traitement;
	}

	//definition des setters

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
	public function setDate_traitement($date_traitement)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($date_traitement))
		{
			$this->_date_traitement = $date_traitement;
		}
	}

	public function setDescription_traitement($description_traitement)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($description_traitement))
		{
			$this->_description_traitement = $description_traitement;
		}
	}

}

?>