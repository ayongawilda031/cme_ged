<?php
//classe permettant de partager des informations entre les établissements et les administrations 
class controller_share
{
    private $_id_rubrique;
    private $_db;
    public function __construct(int $id, $db){
        $this->_id_rubrique = $id;
		$this->setDb($db);
    }
    public function share_rub_all(){
        //on recupère la table correspondant à la rubrique que l'on aimerai partager        
        $rubMan = new RubriquesManager($this->_db);
        $rub = $rubMan->get($this->_id_rubrique);
        //on definit le paramètre de partage à 1
        $rub->setPartage_rubrique(1);
        //on update la base de données
        $rubMan->update($rub);
        //on recupère la rubrique modifiée pour verifier si la modification a été faite
        $rub2 = $rubMan->get($this->_id_rubrique);

        $donnee = array(
            'id_rubrique' => $rub->id_rubrique(),
            'nom_rubrique' => $rub->nom_rubrique(),
            'id_admin' => $rub->id_admin(), 
            'id_etab' => $rub->id_etab(), 
            'visible_rubrique' => (int)$rub->visible_rubrique(),
            'partage_rubrique' => (int)$rub->partage_rubrique(),
        );
        $donnee2 = array(
            'id_rubrique' => $rub2->id_rubrique(),
            'nom_rubrique' => $rub2->nom_rubrique(),
            'id_admin' => $rub2->id_admin(), 
            'id_etab' => $rub2->id_etab(), 
            'visible_rubrique' => (int)$rub2->visible_rubrique(),
            'partage_rubrique' => (int)$rub2->partage_rubrique(),
        );
        if ($donnee['partage_rubrique']===$donnee['partage_rubrique']) {
            return $donnee2;
        }
        else return 'erreur de partage';
    }
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}
?>