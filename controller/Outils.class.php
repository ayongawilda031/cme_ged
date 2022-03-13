<?php 
/**
 * classe permettant d'ajouter un document dans un dossier du server
 */
class Outils
{
    private $_page='service';
	private $_section='USTM';
	private $_db;
	private $_admin;
	private $_etab;
	public function __construct(array $donnees, $db=null)
	{
		foreach ($donnees as $key => $value)
		{
            //on sécurise l'entrée
            $value = htmlspecialchars(trim($value));
            //fin
			$method = 'set'.ucfirst($key);
			if (method_exists($this, $method))
			{
				// On appelle le setter.
				$this->$method($value);
			}
		}
		if (!is_null($db)) {
			$this->setDb($db);
			$this->_admin = new AdministrationsManager($this->_db);
			$this->_etab = new EtablissementsManager($this->_db);
		}
	}
    //getters
    public function page(){
        return $this->_page;
    }
    public function section(){
        return $this->_section;
    }
	//definition des methodes permettant de recupérer le nom et le sigle des administrations et des établissements
	public function etab_admin():array
	{
		$etab = $this->_etab->getList();
		$admin = $this->_admin->getList();
		$etab_auth = array();
		$admin_auth = array();
		$etab_admin = array();
		for ($i=0; $i < count($etab); $i++) { 
			$etab_auth[$etab[$i]->sub_etab()] = $etab[$i]->nom_etab();
		}
		for ($j=0; $j < count($admin); $j++) { 
			$admin_auth[$admin[$j]->sub_admin()] = $admin[$j]->nom_admin();
		}
		$etab_admin = array_merge($etab_auth, $admin_auth);
		return $etab_admin;
	}
	//definition des methodes permettant de recupérer les nom, le sigle et identifiants des administrations et des établissements
	public function etab_admin_all():array
	{
		$etab = $this->_etab->getList();
		$admin = $this->_admin->getList();
		$etab_auth = array();
		$admin_auth = array();
		$etab_admin = array();
		for ($i=0; $i < count($etab); $i++) { 
			$etab_auth[$etab[$i]->sub_etab()] = $etab[$i]->nom_etab();
		}
		for ($j=0; $j < count($admin); $j++) { 
			$admin_auth[$admin[$j]->sub_admin()] = $admin[$j]->nom_admin();
		}
		$etab_admin = array_merge($etab_auth, $admin_auth);
		return $etab_admin;
	}
	public function etab_img():array
	{
		$etab = $this->_etab->getList();
		$etab_auth = array();
		for ($i=0; $i < count($etab); $i++) { 
			$etab_auth[$etab[$i]->sub_etab()] = $etab[$i]->sub_etab().'.PNG';
		}
		return $etab_auth;
	}
	public function id_etab():array
	{
		$etab = $this->_etab->getList();
		$etab_auth = array();
		for ($i=0; $i < count($etab); $i++) { 
			$etab_auth[$etab[$i]->sub_etab()] = $etab[$i]->id_etab();
		}
		return $etab_auth;
	}
	/* public function admin():array
	{
		$admin = $this->_admin->getList();
		$admin_auth = array();
		for ($i=0; $i < count($admin); $i++) { 
			$admin_auth[$admin[$i]->sub_admin()] = $admin[$i]->nom_admin();
		}
		return $admin_auth;
	} */
	public function id_admin():array
	{
		$admin = $this->_admin->getList();
		$admin_auth = array();
		for ($i=0; $i < count($admin); $i++) { 
			$admin_auth[$admin[$i]->sub_admin()] = $admin[$i]->id_admin();
		}
		return $admin_auth;
	}
    //setters
    public function setPage($page){
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($page))
		{
			$this->_page = $page;
		}
    }
    public function setSection($section){
		// On vérifie qu'il s'agit bien d'une chaîne de caractères.
		if (is_string($section))
		{
			$this->_section = $section;
		}
    }
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
	//outils
	public function check_name($donnee1){
		$auth = $this->etab_admin();
		$r='Université des Sciences et Techniques de Masuku';
		foreach ($donnee1 as $key => $value)
		{
            //on sécurise l'entrée
            $value = htmlspecialchars(trim($value));
            //fin
			//$method = 'set'.ucfirst($key);
			if (array_key_exists($value, $auth))
			{
				$r = $auth[$value];
				break;
			}
			else {
				$r='error404';
			}
		}
		return $r;
	}
	public function check_img($donnee1, $genre_inst=null, $nom_inst=null, $id_inst=null):array
	{
		//on definit le table des icones des établissements
		$auth = $this->etab_img();
		//tableau des id des établissements
		$id = $this->id_etab();
		//tableau des id des administrations
		$idS = $this->id_admin();
		//table retourné par la methode
		$r = array(
			'retour' => 'USTM.png',
			'couleur' => '',
			'text' => '',
			'classe' => '',
			'groupe' =>'institution',
			'id_recup' =>'',
			'typeId' => 'id_admin',
			'onglet' => '',
		);
		foreach ($donnee1 as $key => $value)
		{
            //on sécurise l'entrée
            $value = htmlspecialchars(trim($value));
			if (array_key_exists($value, $auth))
			{
				$r['onglet']= $value;
				$r['retour'] = $auth[$value];
				$r['couleur'] = 'background-color :#fff !important;';
				$r['text'] ='color :#485664 !important;';
				$r['classe'] = $value.'1';
				$r['groupe'] = 'etablissement';
				$r['id_recup'] = $id[$value];
				$r['typeId'] = 'id_etab';
				break;
			}
		}
		//on test si le groupe nous retourne une institution
		if ($r['groupe'] == 'institution') {
			foreach ($donnee1 as $key => $value)
			{
				//on sécurise l'entrée
				$value = htmlspecialchars(trim($value));
				//fin
				//$method = 'set'.ucfirst($key);
				if (array_key_exists($value, $idS))
				{
					$r['id_recup'] = $idS[$value];
					$r['onglet']= $value;
					break;
				}
			}
		} 
		return $r;
	}

}

?>