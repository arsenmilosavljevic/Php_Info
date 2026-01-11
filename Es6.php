<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $arr1=['Gianni'=>31,'Rino'=>51,'Paola'=>34,'Rosa'=>42];
        ksort($arr1);
        var_dump($arr1);
        echo ' Ordine per key ascendente <br>';
        $arr2=['Gianni'=>31,'Rino'=>51,'Paola'=>34,'Rosa'=>42];
        krsort($arr2);
        var_dump($arr2);
        echo ' Ordine per key decrescente <br>';
        $arr3=['Gianni'=>31,'Rino'=>51,'Paola'=>34,'Rosa'=>42];
        asort($arr3);
        var_dump($arr3);
        echo ' Ordine per value ascendente <br>';
        $arr4=['Gianni'=>31,'Rino'=>51,'Paola'=>34,'Rosa'=>42];
        arsort($arr4);
        var_dump($arr4);
        echo ' Ordine per value ascendente <br>';
    ?>
</body>
</html>