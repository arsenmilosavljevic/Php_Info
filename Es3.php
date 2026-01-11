<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border=1>
        <th>Nome</th>
        <th>Cognome</th>
        <th>Strumento</th>
            <?php
                $arr1=['james','heatfield','chitarra'];
                $arr2=['kirk','hemmet','chitarra'];
                $arr3=['lars','ulrich','batteria'];
                $metallica=[$arr1,$arr2,$arr3];
                foreach($metallica as $value){
                    echo '<tr><td>'.$value[0].'</td><td>'.$value[1].'</td><td>'.$value[2].'</td></tr>';
                }
            ?>
    </table>
</body>
</html>