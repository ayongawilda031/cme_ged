<?php 
/**
 * classe permettant d'ajouter un document dans un dossier du server
 */
class Outils
{
    private $_page='service';
	private $_section='USTM';
	public function __construct(array $donnees)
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
	}
    //getters
    public function page(){
        return $this->_page;
    }
    public function section(){
        return $this->_section;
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
	//outils
	public function check_name($donnee1){
		$auth = array(
			'ED' => 'Ecole Doctorale',
			'EPM' => 'Ecole Polytechnique de Masuku',
			'INS' => 'Institut Nationale Supérieure d\'Agronomie et de Biotechnologie',
			'FS' => 'Faculté des Sciences',
			'RT' => 'Rectorat',
			'SG' => 'Sécrétarial Général',
		);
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
	public function check_img($donnee1, $genre_inst=null, $nom_inst=null, $id_inst=null){
		$auth = array(
			'ED' => 'ED.png',
			'EPM' => 'EPM.png',
			'INS' => 'insab.png',
			'FS' => 'faculte.png',
		);
		$id = array(
			'EPM' => 1,
			'ED' => 2,
			'INS' => 3,
			'FS' => 4,
		);
		$retour = 'USTM.png';
		$couleur = '';
		$text ='';
		$classe = '';
		$groupe = 'institution';
		$id_recup = '';
		$typeId = 'id_admin';
		$onglet= '';
		$idS = array(
			'RT' => 1, 
			'SG' => 2,
		);
		foreach ($donnee1 as $key => $value)
		{
            //on sécurise l'entrée
            $value = htmlspecialchars(trim($value));
            //fin
			//$method = 'set'.ucfirst($key);
			if (array_key_exists($value, $auth))
			{
				$onglet= $value;
				$retour = $auth[$value];
				$couleur = 'background-color :#fff !important;';
				$text ='color :#485664 !important;';
				$classe = $value.'1';
				$groupe = 'etablissement';
				$id_recup = $id[$value];
				$typeId = 'id_etab';
				break;
			}
		}
		//on test si le groupe nous retourne une institution
		if ($groupe == 'institution') {
			foreach ($donnee1 as $key => $value)
			{
				//on sécurise l'entrée
				$value = htmlspecialchars(trim($value));
				//fin
				//$method = 'set'.ucfirst($key);
				if (array_key_exists($value, $idS))
				{
					$id_recup = $idS[$value];
					$onglet= $value;
					break;
				}
			}
		} 
		$r = array(
			'retour' => $retour,
			'couleur' => $couleur,
			'text' => $text,
			'classe' => $classe,
			'groupe' =>$groupe,
			'id_recup' =>$id_recup,
			'typeId' => $typeId,
			'onglet' => $onglet,
		);
		return $r;
	}

}

?>