<?php
class client{
    private $code;
    public $nom;
    public $email;
    public function __construct($c, $n, $e){
        $this->code = $c;
        $this->nom = $n;
        $this->email = $e;
    }
    public function getcode(){
        return $this->code;
    }
    public function affecher(){
        return $this->getcode().":".$this->nom."-".$this->email;
    }
}
class compte{
    public $numer;
    public $solde;
    public client $cl;
    public function __construct($n,$s,$c){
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
$cl1=new client(123,"meriem","mer@");
$cl2=new client(111,"hajar","hajar@");
$cl3=new client(123,"abdelhaq","abd@");
$cl4=new client(123,"ayoub","ay@");
$cl5=new client(123,"layla","lay@");
$listclient=[$cl1,$cl2,$cl3,$cl4,$cl5];

$cp1= new compte(129,39990,$cl1);
$cp2= new compte(8888,5674,$cl2);
$cp3= new compte(2222,3388,$cl3);
$cp4= new compte(3333,2348,$cl4);
$cp5= new compte(5555,40000,$cl5);
$compte = [$cp1,$cp2,$cp3,$cp4,$cp5];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>afficher la liste des clients</h2>
    <ul>
        <?php foreach ($listclient as $cl):?>
            <li><?= $cl->affecher() ?></li>
        <?php endforeach;?>
    </ul>
    <table border="1">
        <tr>
            <th>numero</th>
            <th>solde</th>
            <th>nomclient</th>
        </tr>
        <?php foreach ($compte as $cp):?>
        <tr>
            <td><?= $cp->numer?></td>
            <td><?= $cp->solde?></td>
            <td><?=$cp->cl->nom?></td>
        </tr>
        <?php endforeach;?>
    </table>
    <br><br>
    <?php
    $cp1->debiter(500,$cp2);
    $cp3->debiter(100,$cp4);
    $cp4->debiter(800,$cp5);
    $cp3->crediter(1000,$cp1);
    $cp4->crediter(2300,$cp2);
    $cp5->crediter(6600,$cp1);
    ?>
    <table border="1">
        <tr>
            <th>numero</th>
            <th>solde</th>
            <th>nomclient</th>
        </tr>
        <?php foreach ($compte as $cp):?>
        <tr>
            <td><?= $cp->numer?></td>
            <td><?= $cp->solde?></td>
            <td><?=$cp->cl->nom?></td>
        </tr>
        <?php endforeach;?>
    </table>
    <ul>
        <?php foreach ($compte as $cp):?>
        <li>
            <?= $cp->afficher() ?>
        </li>
        <?php endforeach;?>
    </ul>
</body>
</html>