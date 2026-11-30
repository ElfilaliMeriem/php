<?php class Batiment{
    protected $adresse;
    public function __construct($a="mekes"){
        $this->adresse = $a;
    }
    public function getAdresse(){
        return $this->adresse;
    }
    public function setAdresse($adr){
        $this->adresse = $adr;
    }
    public function toString(){
        return "Adresse est :".$this->adresse;
    }
}
class Maison extends Batiment{
    protected $NbPieces;
    public function __construct($a="",$NbPieces=0){
        parent::__construct($a);
        $this->NbPieces = $NbPieces;
    }
    public function getNbPieces(){
        return $this->NbPieces;
    }
    public function setNbPieces($nbp){
        $this->NbPieces = $nbp;
    }
    public function toString(){
        return parent::toString()."Le nombre de pieces de la maison :".$this->NbPieces;
    }
} 
$bt1= new Batiment();
$bt2= new Batiment("zerhon");
$m1= new Maison();
$m2= new Maison("fes",34);
echo $bt1->getAdresse()."<br>";
echo $bt2->getAdresse()."<br>";
echo $bt1->setAdresse("rabat")."<br>";
echo $bt1->toString()."<br>";
echo $bt2->toString()."<br>";
echo $m1->getNbPieces()."<br>";
echo $m2->getNbPieces()."<br>";
echo $m1->setNbPieces(15)."<br>";
echo $m1->toString()."<br>";
echo $m2->toString()."<br>";
?>