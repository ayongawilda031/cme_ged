<?php 
/**
 * classe des administrations
 */
class administrations
{	private $_id_admin;
	private $_nom_admin;
	private $_sub_admin;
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
	public function id_admin(){
		return $this->_id_admin;
	}
	public function nom_admin()
	{
		return $this->_nom_admin;
	}
	public function sub_admin()
	{
		return $this->_sub_admin;
	}
	//definition des setters

	public function setId_admin($id_admin)
	{
		$id_admin = (int) $id_admin;
		// On vérifie ensuite si ce nombre est bien strictement positif.
		if ($id_admin > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur à l'attribut correspondant.
			$this->_id_admin = $id_admin;
		}
	}

	public function setNom_admin($nom_admin)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_admin))
		{
			$this->_nom_admin = $nom_admin;
		}
	}

	public function setSub_admin($sub_admin)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($sub_admin))
		{
			$this->_sub_admin = $sub_admin;
		}
	}
}
?>