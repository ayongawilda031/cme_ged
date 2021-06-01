<?php
/**
 * classe des roles
 */
class Role
{	
	private $_id_dirig;
	private $_id_personne;
	private $_date_role;
	private $_censure;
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
	public function id_dirig(){
		return $this->_id_dirig;
	}
	public function id_personne(){
		return $this->_id_personne;
	}
	public function date_role(){
		return $this->_date_role;
	}
	public function censure(){
		return $this->_censure;
	}


	//definition des setters

	public function setId_dirig($id_dirig)
	{
		$id_dirig = (int) $id_dirig;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_dirig > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_dirig = $id_dirig;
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
	public function setDate_role($date_role)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($date_role))
		{
			$this->_date_role = $date_role;
		}
	}
	public function setCensure($censure)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if ($censure >= 0)
		{
			$this->_censure = $censure;
		}
	}

}

?>