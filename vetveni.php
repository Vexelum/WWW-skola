<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Větvení programu</title>
</head>
<body>
    <h1>Větvení Programu</h1>
    <p>Větvení programu je způsob, jakým program rozhoduje, jaká část kódu má být spuštěna dle určitých podmínek.   </p>
    <h2>Větvení typu IF...ELSE</h2>
    <p>Jedná se o univerzální způsob větvení, který lze použít v každé situaci. Podmínka se vyhodnotí a podle toho se spustí příslušný blok toků</p>
    <?php
        //obecná syntaxe větvení typu IF...ELSE
        /*
            if(podmínka)
                {
                    //blok kódu, který se spustí, pokdu je podmínka splněna
                }
           
            - část větvení IF() může existovat samostatně
            - větev IF() může existovat samostatně
            -větev IF() musí být zapsána vždy jako první
            -jedno větvení může obsahovat jen jedno IF()
            */
        $cislo = 5;
        if ($cislo > 3) {
            echo "Číslo je kladné.";
            echo "<br>";
            echo $cislo;
        };
    ?>    
</body>
</html> 