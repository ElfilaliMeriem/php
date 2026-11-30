<?php
$Modules=[];
function lecture(){
    global $Modules;
    if (file_exists("data.txt")){
        $file = fopen("data.txt","r");
        while(!feof($file)){
            $l=fgets($file);
            $t=explode(",",$l);
            $module["code"]=$t[0];
            $module["nom"]=$t[1];
            $module["masse_horaire"]=$t[2];
            array_push($Modules,$module);
        }
    fclose($file);
    }
}
function Enregistrer(){
    global $Modules;
    $f=fopen("data.txt","w");
        foreach($Modules as $m){
            $ligne=$m["code"].",".$m["nom"].",".$m["masse_horaire"]."\n";
            fwrite($f,$ligne);
    }
    fclose($f);
}
?>