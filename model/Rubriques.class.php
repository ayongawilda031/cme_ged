<?php 
/**
 * classe des rubriques
 */
class Rubriques
{	private $_id_rubrique;
	private $_nom_rubrique;
	private $_id_admin;
	private $_id_etab;
	private $_visible_rubrique;
	private $_partage_rubrique;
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
	public function id_rubrique(){
		return $this->_id_rubrique;
	}
	public function nom_rubrique()
	{
		return $this->_nom_rubrique;
	}
	public function id_admin(){
		return $this->_id_admin;
	}
	public function id_etab(){
		return $this->_id_etab;
	}
	public function visible_rubrique()
	{
		return $this->_visible_rubrique;
	}
	public function partage_rubrique()
	{
		return $this->_partage_rubrique;
	}
	//definition des setters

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

	public function setNom_rubrique($nom_rubrique)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_rubrique))
		{
			$this->_nom_rubrique = $nom_rubrique;
		}
	}
	public function setId_admin($id_admin)
	{
		$id_admin = (int) $id_admin;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($id_admin > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_admin = $id_admin;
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
	public function setVisible_rubrique($visible_rubrique)
	{
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($visible_rubrique >= 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_visible_rubrique = $visible_rubrique;
		}
	}
	public function setPartage_rubrique($partage_rubrique)
	{
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($partage_rubrique >= 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_partage_rubrique = $partage_rubrique;
		}
	}
}
?>