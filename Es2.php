<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border=1>
        <th>Musicista</th>
        <th>Ruolo</th>
        <?php
            // $nomi=array('pippo','mario','giovanni','ezio','teodora');
            $band=['Lemmy'=>'basso, voce','Wizzo'=>'chitarra','Mikkey'=>'percussioni'];
            foreach($band as $key => $value){
                echo '<tr><td>'.$key.'</td><td>'.$value.'</td></tr>';
            }

        ?>
    </table>
</body>
</html>