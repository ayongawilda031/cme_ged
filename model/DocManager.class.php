<?php
class DocManager
{	
	private $_msg;
	public function __construct(Doc $doc)
	{
		$chemin_def = $doc->chemin_definitif();
		$tmp = $doc->tmp_name();
		$ext = $doc->type();
		$taille = $doc->size();
		//on teste la taille du fichier
		if ($taille==null) {
			$this->_msg = "Le fichier doit etre inferieur a 10Mo";
		}
		else{
			//on teste l'extension du fichier
			if($ext == 'application/vnd.ms-excel' OR $ext=='application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' OR "image/gif" OR "image/png" OR "image/bmp" OR "image/jpg" OR "image/jpeg" OR 'application/pdf') {
				//on déplace le document du chemin temporaire vers le  chemin definitif
		        move_uploaded_file($tmp, $chemin_def);
		        $this->_msg = "Le fichier a ete charge avec succes";
			}
			else{
				$this->_msg = 'Seul les fichiers excel, pdf et les images sont autorisés';
			}
		}
	}
	//definition des getter
	public function msg(){
		$msg = $this->_msg;
		if ($msg!='') {
			return $this->_msg;
		}
		else{
			return 'Aucun fichier n\'a été chargé';
		}
	}
}
?>