<?php 
/**
 * classe des dirigs
 */
class Dirigeants
{	
	private $_id_dirig;
	private $_fonction_dirig;
	private $_droit_dirig;
	private $_grade_dirig;	
	private $_id_admin;	
	private $_id_etab;	
	private $_id_dep;	
	private $_id_classe;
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
	public function fonction_dirig()
	{
		return $this->_fonction_dirig;
	}
	public function droit_dirig()
	{
		return $this->_droit_dirig;
	}
	public function grade_dirig(){
		return $this->_grade_dirig;
	}
	public function id_admin(){
		return $this->_id_admin;
	}
	public function id_etab(){
		return $this->_id_etab;
	}
	public function id_dep(){
		return $this->_id_dep;
	}
	public function id_classe(){
		return $this->_id_classe;
	}
	
	//definition des setters

	public function setId_dirig($id_dirig)
	{
		$id_dirig = (int) $id_dirig;
		// On vérifie ensuite si ce fonctionbre est bien strictementpositif.
		if ($id_dirig > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_dirig = $id_dirig;
		}
	}

	public function setFonction_dirig($fonction_dirig)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($fonction_dirig))
		{
			$this->_fonction_dirig = $fonction_dirig;
		}
	}
	public function setDroit_dirig($droit_dirig)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($droit_dirig))
		{
			$this->_droit_dirig = $droit_dirig;
		}
	}
	public function setGrade_dirig($grade_dirig)
	{
		$grade_dirig = (int) $grade_dirig;
		// On vérifie ensuite si ce fonctionbre est bien strictement positif.
		if ($grade_dirig > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_grade_dirig = $grade_dirig;
		}
	}

	public function setId_admin($id_admin)
	{
		$id_admin = (int) $id_admin;
		// On vérifie ensuite si ce fonctionbre est bien strictementpositif.
		if ($id_admin > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_admin = $id_admin;
		}
	}

	public function setId_etab($id_etab)
	{
		$id_etab = (int) $id_etab;
		// On vérifie ensuite si ce fonctionbre est bien strictementpositif.
		if ($id_etab > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_etab = $id_etab;
		}
	}

	public function setId_dep($id_dep)
	{
		$id_dep = (int) $id_dep;
		// On vérifie ensuite si ce fonctionbre est bien strictementpositif.
		if ($id_dep > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_dep = $id_dep;
		}
	}
	public function setId_classe($id_classe)
	{
		$id_classe = (int) $id_classe;
		// On vérifie ensuite si ce fonctionbre est bien strictementpositif.
		if ($id_classe > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_id_classe = $id_classe;
		}
	}
}
?>