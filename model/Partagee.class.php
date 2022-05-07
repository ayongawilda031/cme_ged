<?php
/**
 * classe des partages entre institutions
 */
class Partagee
{	
	private $_id_etab;
	private $_id_admin;
	private $_id_rubrique;
	private $_created_at;	
	private $_deleted_at;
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
	public function id_admin(){
		return $this->_id_admin;
	}
	public function id_rubrique(){
		return $this->_id_rubrique;
	}
	public function created_at(){
		return $this->_created_at;
	}
	public function deleted_at(){
		return $this->_deleted_at;
	}
	//definition des setters
	public function setId_etab($id_etab)
	{
		$id_etab = (int) $id_etab;
		// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
		$this->_id_etab = $id_etab;
	}
	public function setId_admin($id_admin)
	{
		$id_admin = (int) $id_admin;
		// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
		$this->_id_admin = $id_admin;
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
	public function setCreated_at($created_at)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($created_at))
		{
			$this->_created_at = $created_at;
		}
	}
	public function setDeleted_at($deleted_at)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($deleted_at))
		{
			$this->_deleted_at = $deleted_at;
		}
	}
}

?>