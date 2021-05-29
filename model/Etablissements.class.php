<?php 
/**
 * classe des etablissements
 */
class Etablissements
{	private $_id_etab;
	private $_nom_etab;
	private $_sub_etab;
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
	public function id_etab(){
		return $this->_id_etab;
	}
	public function nom_etab()
	{
		return $this->_nom_etab;
	}
	public function sub_etab()
	{
		return $this->_sub_etab;
	}
	//definition des setters

	public function setId_etab($id_etab)
	{
		$id_etab = (int) $id_etab;
		// On vérifie ensuite si ce nombre est bien strictement positif.
		if ($id_etab > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur à l'attribut correspondant.
			$this->_id_etab = $id_etab;
		}
	}

	public function setNom_etab($nom_etab)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_etab))
		{
			$this->_nom_etab = $nom_etab;
		}
	}

	public function setSub_etab($sub_etab)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($sub_etab))
		{
			$this->_sub_etab = $sub_etab;
		}
	}
}
?>