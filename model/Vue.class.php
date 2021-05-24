<?php
/**
 * classe des vues
 */
class Vue
{	
	private $_id_personne;
	private $_id_message;
	private $_date_vue;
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
	public function id_message(){
		return $this->_id_message;
	}
	public function date_vue(){
		return $this->_date_vue;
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

	public function setId_message($id_message)
	{
		$id_message = (int) $id_message;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_message > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_message = $id_message;
		}
	}
	public function setDate_vue($date_vue)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($date_vue))
		{
			$this->_date_vue = $date_vue;
		}
	}

}

?>