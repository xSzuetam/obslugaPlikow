<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="POST">
        <label for="notatka"></label>
        <input type="text" name="notatka" id="notatka">
        <button type="submit" name="notatki" value="dodaj">Dodaj</button>
        <button type="submit" name="notatki" value="wyswietl">Wyswietl</button>
        <button type="submit" name="notatki" value="usun" onclick="return confirm('Czy chcesz usunac plik?');">Usuń</button>
        <button type="submit" name="notatki" value="zamknij">Zamknij Program</button>
    </form>
    <?php
        $plik = fopen("notes.txt","a+") or die("Błąd!");
        $sciezka = "notes.txt";
        if(isset($_POST['notatki']))
        {
            $przycisk = $_POST['notatki'];
            if ($przycisk == 'wyswietl') {
                if (file_exists($sciezka) && filesize($sciezka) > 0) {
                    $zawartosc = file_get_contents($sciezka);
                    $linie = file($sciezka);
                    foreach($linie as $index => $linia){
                        echo ($index+1) . ". " . $linia . "<br>";
                    }
                } else {
                    echo "Brak notatki lub jest pusta";
                }
            }
            if($przycisk == 'dodaj')
            {
                if($_POST['notatka'] == ""){
                    echo "Notatka nie moze byc pusta";
                }
                else{
                    $date = date('Y-m-d'). " ". date('H:i:s');
                    $notatka = "[".$date."] ".$_POST['notatka']."\n";
                    fwrite($plik, $notatka);
                }
            }
            if($przycisk == 'usun')
            {
                unlink($sciezka);
                echo "Usunieto plik";
            }
            if($przycisk == 'zamknij'){
                fclose($plik);
                echo "Plik zostal zamkniety";
            }
        }      
        else
        {
            echo "Wpisz notatke";
        }
    ?>
</body>
</html>