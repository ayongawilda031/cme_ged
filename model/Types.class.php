<?php 
/**
 * classe des types
 */
class Types
{	private $_id_type;
	private $_nom_type;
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
	public function id_type(){
		return $this->_id_type;
	}
	public function nom_type()
	{
		return $this->_nom_type;
	}
	//definition des setters

	public function setId_type($id_type)
	{
		$id_type = (int) $id_type;
		// On vérifie ensuite si ce nombre est bien strictement positif.
		if ($id_type > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur à l'attribut correspondant.
			$this->_id_type = $id_type;
		}
	}

	public function setNom_type($nom_type)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_type))
		{
			$this->_nom_type = $nom_type;
		}
	}
}
?>