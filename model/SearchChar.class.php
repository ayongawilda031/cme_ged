<?php 
/**
 * classe permettant de verifier si des caracteres non appropries existe dans une chaine
 */
class SearchChar
{
	private $_ma_chaine;
	private $_position;
		
	public function __construct($ma_chaine)
	{
		$this->_ma_chaine=$ma_chaine;
		$this->_position;
		
	}
	public function search($caractere=[])
	{

		foreach ($caractere as $key => $value) 
		{
			$this->_position=strpos($this->_ma_chaine, $value);

			if ($this->_position===false) {
				$resultat ='caractere non existant';
			}
			else{
				$resultat = 'caractere existant';
				break;
			}
		}
		return $resultat;
	}
}
?>