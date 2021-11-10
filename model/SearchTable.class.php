<?php 
/**
 * classe permettant de chercher un élément dans une table
 */
class SearchTable
{
	private $_db;

	public function __construct($db)
	{
		$this->setDb($db);
	}
	public function search($mot_cle, $table, $champ, $cond=null, $cond_index=null)
	{	
		if ($cond!=null AND $cond_index!=null) {
			$sql = "SELECT $champ FROM $table WHERE $champ like :mot_cle AND $cond=:cond_index";
			$q = $this->_db->prepare($sql);
			$donnees=array('mot_cle'=>'%'.$mot_cle.'%', 'cond_index'=>$cond_index);
		}
		else{
			$sql = "SELECT $champ FROM $table WHERE $champ like :mot_cle";
			$q = $this->_db->prepare($sql);
			$donnees=array('mot_cle'=>'%'.$mot_cle.'%');
		}
		// Exécution de la requête.
		$q->execute($donnees);
		//Comptons le nombre de lignes retournées par la requête
		$count = $q->rowCount($sql);
		//return $count;
		if ($count>=1) {
			while ($result=$q->fetch(PDO::FETCH_OBJ)) {
				$tab[] = $result->$champ; 
			}
			return $tab;
		}
		else{
			return 'Aucun resultat';
		}
	}
	public function setDb(PDO $db)
	{
		$this->_db = $db;
	}
}

