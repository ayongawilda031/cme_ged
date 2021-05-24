<?php 
/**
 * classe permettant d'ajouter un document dans un dossier du server
 */
class Doc
{
	private $_name;
	private $_type;
	private $_tmp_name;
	private $_error;
	private $_size;
	private $_chemin_definitif;
	private $char_init;
	private $char_final;
	private $_chemin;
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
	public function name()
	{
		return $this->_name;
	}
	public function type()
	{
		return $this->_type;
	}
	public function tmp_name()
	{
		return $this->_tmp_name;
	}
	public function error()
	{
		return $this->_error;
	}
	public function size()
	{
		return $this->_size;
	}
	public function chemin() 
	{
		return $this->_chemin;
	}
	public function chemin_definitif()
	{
		$this->_chemin_definitif = $this->chemin().$this->name();
		return $this->_chemin_definitif;
	}
	//definition des setters
	public function setChemin($chemin) 
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($chemin))
		{
			$this->_chemin = $chemin;
		}
	}

	public function setName($name)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($name))
		{
		$this->_name = $name;
		}
	}
	public function setType($type)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($type))
		{
		$this->_type = $type;
		}
	}
	public function setTmp_name($tmp_name)
	{
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($tmp_name))
		{
		$this->_tmp_name = $tmp_name;
		}
	}
	public function setError($error)
	{
		// On convertit l'argument en nombre entier.
		// Si c'en était déjà un, rien ne changera.
		// Sinon, la conversion donnera le nombre 0 (à quelques exceptions près, mais rien d'important ici).
		$error = (int) $error;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($error >= 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_error = $error;
		}
	}
	public function setSize($size)
	{
		$size = (int) $size;
		// On vérifie ensuite si ce nombre est bien strictementpositif.
		if ($size > 0)
		{
			// Si c'est le cas, c'est tout bon, on assigne la valeur àl'attribut correspondant.
			$this->_size = $size;
		}
	}
	//On definit les methodes
	//-1- methode de suppression d'espace et des caractère accentués
	// private  function delete_char($search)
	// {
	//   	$char_init = array(' ','é','à','è','\'');
	//   	$char_final = array('-','e','a','e','--');
	//   	return str_replace($espace, $tiret, $search);
	// }
	// //-2-methode de transformation de double tiret en apostrophe dans une chaîne et de tiret en espace
	// private function add_char($chaine){
	// 	$char_init = array('--','-');
	// 	$char_final = array('\'',' ');
	// 	return str_replace($espace, $tiret, $chaine);
	// }
}

?>