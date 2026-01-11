<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border=1>
        <th>Nomi</th>
        <?php
            // $nomi=array('pippo','mario','giovanni','ezio','teodora');
            $nomi=['pippo','mario','giovanni','ezio','teodora'];
            for($i=0;$i<sizeof($nomi);$i++){
                echo '<tr><td>'.$nomi[$i].'</tr></td>';
            }

        ?>
    </table>
</body>
</html>