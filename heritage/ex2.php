<?php
class Personne{
    protected $nom;
    protected $prenom;
    protected $date;
    protected $naissance;
    public function __construct($n="",$p="",$d="",$nss=""){
        $this->nom = $n;
        $this->prenom = $p;
        $this->date = $d;
        $this->naissance = $nss;
    }
    public function afficher(){
        return "Le nom : ".$this->nom."<br>Le prenom: ".$this->prenom."<br>Le date: ".$$this->date"<br>Le naissance: ".$this->naissance;
    }

}
class Employe extends Personne{
    protected $Salaire;
    public function __construct($n="",$p="",$d="",$nss="",$s=0.0){
        parent::__construct($n,$p,$d,$nss);
        $this->Salaire = $s;
    }
    public function afficher(){
        return parent::afficher()."<br>Le Salaire: ".$this->Salaire;
    }
}
class Chef extends Employe {
    protected $service;
    public function __construct($n="",$p="",$d="",$nss="",$s=0.0,$sr=""){
        parent::__construct($n,$p,$d,$nss,$s);
        $this->service = $sr;
    }
    public function afficher(){
        return parent::afficher()."<br>Le service: ".$this->service;
    }
}
class Chef extends Directeur {
    protected $societe;
    public function __construct($n="",$p="",$d="",$nss="",$s=0.0,$sr="",$sc=""){
        parent::__construct($n,$p,$d,$nss,$sr);
        $this->societe = $sc;
    }
    public function afficher(){
        return parent::afficher()."<br>Le societe: ".$this->societe;
    }
}
$tabPer=[
$p1= new Personne("El Filali","meriem","2026-07-01","2003-06-26"),
$p2= new Personne("Bakadir","meriem","2026-07-01","2003-06-26"),
$p3= new Personne("El Aoula","hajar","2026-07-01","2006-05-22"),
$p4= new Personne(),
$p5= new Personne(),
$p6= new Personne(),
$p7= new Personne(),
$p8= new Personne()
];
?>