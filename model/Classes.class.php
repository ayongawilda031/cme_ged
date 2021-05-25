<?php 
/**
 * classe des Classes
 */
class Classes
{	
	private $_id_classe;
	private $_nom_classe;
	private $_id_dep;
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
	public function id_classe(){
		return $this->_id_classe;
	}
	public function nom_classe()
	{
		return $this->_nom_classe;
	}
	public function id_dep(){
		return $this->_id_dep;
	}
	
	//definition des setters

	public function setId_classe($id_classe)
	{
		$id_classe = (int) $id_classe;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_classe > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_classe = $id_classe;
		}
	}

	public function setnom_classe($nom_classe)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_classe))
		{
			$this->_nom_classe = $nom_classe;
		}
	}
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
}
?>