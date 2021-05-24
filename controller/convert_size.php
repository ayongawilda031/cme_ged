<?php 

function conversion($octet)
{
    // Array contenant les differents unités 
    $unite = array('Octet','Ko','Mo','Go');
    
    if ($octet < 1000) // octet
    {
        return $octet.' '.$unite[0];
    }
    else 
    {
        if ($octet < 1000000) // ko
        {
            $ko = round($octet/1024,2);
            return $ko.' '.$unite[1];
        }
        else // Mo ou Go 
        {
            if ($octet < 1000000000) // Mo 
            {
                $mo = round($octet/(1024*1024),2);
                return $mo.' '.$unite[2];
            }
            else // Go 
            {
                $go = round($octet/(1024*1024*1024),2);
                return $go.' '.$unite[3];    
            }
        }
    }
}