<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $a=["one"=>"html", "two"=>"css", "three"=>"js"];
    $b=["one"=>"python", "four"=>"php"];
    print_r(array_merge($a,$b));
    $c=[10=>"html", 20=>"css", 30=>"js"];
    $d=[40=>"python", 10=>"php"];
    print_r(array_merge($c,$d));
    ?>
    <?php
    $a=["html", "css", "js","python","php"];
    echo array_rand($a);//index
    echo $a[array_rand($a)];//ex js 
    print_r($a[array_rand($a,3)]);
    shuffle($a);
    print_r($a);
    $b=["one"=>"html", "two"=>"css", "three"=>"js","four"=>"python", "five"=>"php"];
    echo array_rand($b);//key
    echo $b[array_rand($b)];//value
    ?>
</body>
</html>