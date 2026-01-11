<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border=1>
        <th>Paese</th>
        <th>Capitale</th>
    <?php
        $citta=['Italia'=>'Roma','Serbia'=>'Belgrado','Germainia'=>'Berlino'];

        foreach($citta as $key => $value){
            echo '<tr><th><td></td></tr>'
        }
    ?>
    </table>
</body>
</html>