<?php
require_once("ex1.php")
class compte{
    public $numer;
    public $solde;
    public client $cl;
    public function __contruct($n,$s,$c){
        $this->numer = $n;
        $this->solde = $s;
        $this->cl = $c;
    }
    public function afficher(){
        return $this->numer.":".$this->solde."(".$this->cl->nom.")";
    }
    public function debiter($so,$cp){
        $this->solde -= $so;
        $cp->solde += $so;
    }
    public function crediter($so,$cp){
        $this->solde += $so;
        $cp->solde -= $so;
    }
}
$cp1= new compte(129,3999,$cl1);
echo $cp1->afficher();
?>