<?php 
/**
 * classe des statuts
 */
class Statuts
{	private $_id_statut;
	private $_nom_statut;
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
	public function id_statut(){
		return $this->_id_statut;
	}
	public function nom_statut()
	{
		return $this->_nom_statut;
	}
	//definition des setters

	public function setId_statut($id_statut)
	{
		$id_statut = (int) $id_statut;
		// On vérifie ensuite si ce nombre est bien strictement positif.
		if ($id_statut > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur à l'attribut correspondant.
			$this->_id_statut = $id_statut;
		}
	}

	public function setNom_statut($nom_statut)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_statut))
		{
			$this->_nom_statut = $nom_statut;
		}
	}
}
?>