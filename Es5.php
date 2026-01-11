<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $numeri=[23,454,56,1,75];
        var_dump($numeri);
        echo 'Array dei Numeri <br>';
        $numeri[1]=null;
        var_dump($numeri);
        echo 'Array dopo aver fatto null <br>';
        $numeri=[23,454,56,1,75];
        var_dump($numeri);
        echo 'Reset <br>';
        array_splice($numeri,1,1);
        var_dump($numeri);
        echo 'Array dopo aver usato splice <br>';
        $numeri=[23,454,56,1,75];
        var_dump($numeri);
        echo 'Reset <br>';
        unset($numeri[1]);
        var_dump($numeri);
        echo 'Array dopo aver usato unset <br>';
    ?>
</body>
</html>