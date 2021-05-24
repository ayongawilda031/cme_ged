<?php 
/**
 * classe permettant de formater une input et de selectionner des valeurs
 */
class FormatForm extends FormatInput
{
	
	function __construct()
	{
		# code...
	}
    public function getForm(array $donnees)
    {   
        $tab = $this->format($donnees);
        if (array_key_exists('sujet', $tab)) {
            if (array_key_exists('nom_codirecteur', $tab)) {
                return $tab;
            }
            else{
                unset($tab['exampleRadios']);
                return $tab;
            }
        }
        else{
            unset($tab['check_etud'],$tab['exampleRadios'],$tab['submit_modif_infos']);
            return $tab;
        }
    }
}
?>