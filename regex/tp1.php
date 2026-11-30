<?php
$chaine = "ddsjCVXNM@_.%#!^123344-*(=>? ";
if (preg_match("/[a-zA-Z]*@_\./",$chaine)){
    echo "ok";
}else{
    echo "no";
}
?>