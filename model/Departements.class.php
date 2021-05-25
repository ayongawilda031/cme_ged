<?php 
/**
 * classe des Departements
 */
class Departements
{	
	private $_id_dep;
	private $_nom_dep;
	private $_id_etab;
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
	public function id_dep(){
		return $this->_id_dep;
	}
	public function nom_dep()
	{
		return $this->_nom_dep;
	}
	public function id_etab(){
		return $this->_id_etab;
	}
	
	//definition des setters

	public function setId_dep($id_dep)
	{
		$id_dep = (int) $id_dep;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_dep > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_dep = $id_dep;
		}
	}

	public function setnom_dep($nom_dep)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_dep))
		{
			$this->_nom_dep = $nom_dep;
		}
	}
	public function setId_etab($id_etab)
	{
		$id_etab = (int) $id_etab;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_etab > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_etab = $id_etab;
		}
	}
}
?>