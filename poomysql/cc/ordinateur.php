<?php 
class Ordinateur {
    public static $c = 0 ;
    private $code;
    private $marque;
    private $prix;
    public function __construct($m, $p){
        $this->code = ++self::$c;
        $this->marque = $m;
        $this->prix = $p;
    }
    public function getPrix(){
        return $this->prix;
    }
    public function setPrix($pr){
        $this->prix = $pr;
    }
    public function afficher(){
        return $this->code ." -". $this->marque ."(" . $this->prix .")";
    }

}
?>