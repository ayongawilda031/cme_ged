<?php 
/**
 * classe permettant de formater une input
 */
class FormatInput
{
	private $_result=[];
		
	public function __construct()
	{
		$this->_result;
		
	}
	Protected function format(array $donnees)
	{
		foreach ($donnees as $key => $value) 
		{
			if ($value!='' AND $value!='Selectionner votre grade :' AND $value!='Selectionner une rubrique'  AND $value!='Selectionner un dossier') {
				if (is_string($value)) {
					$this->_result[$key]  = htmlspecialchars(trim($value));
				}
				elseif (is_int($value)) {
					$this->_result[$key]  = $value;
				}
				//echo $key.'  '.htmlspecialchars(trim($value)).'<br>';
			}
			else{
				unset($this->_result[$key]);
			}
		}
		return $this->_result;
	}
}
?>