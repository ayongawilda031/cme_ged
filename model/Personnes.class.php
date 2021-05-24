<?php 
/**
 * classe des Personnes
 */
class Personnes
{	private $_id_personne;
	private $_nom_personne;
	private $_prenom_personne;
	private $_fonction_personne;
	private $_pseudo_personne;
	private $_tel_personne;
	private $_password_personne;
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
	public function nom_personne()
	{
		return $this->_nom_personne;
	}
	public function prenom_personne()
	{
		return $this->_prenom_personne;
	}
	public function fonction_personne(){
		return $this->_fonction_personne;
	}
	public function tel_personne(){
		return $this->_tel_personne;
	}
	public function pseudo_personne(){
		return $this->_pseudo_personne;
	}
	public function password_personne(){
		return $this->_password_personne;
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

	public function setNom_personne($nom_personne)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($nom_personne))
		{
			$this->_nom_personne = $nom_personne;
		}
	}
	public function setPrenom_personne($prenom_personne)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($prenom_personne))
		{
			$this->_prenom_personne = $prenom_personne;
		}
	}
	public function setFonction_personne($fonction_personne)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($fonction_personne))
		{
			$this->_fonction_personne = $fonction_personne;
		}
	}
	public function setTel_personne($tel_personne)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($tel_personne))
		{
			$this->_tel_personne = $tel_personne;
		}
	}
	public function setPseudo_personne($pseudo_personne)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($pseudo_personne))
		{
			$this->_pseudo_personne = $pseudo_personne;
		}
	}
	public function setPassword_personne($password_personne)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($password_personne))
		{
			$this->_password_personne = $password_personne;
		}
	}
}
?>