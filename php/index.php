<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/index.css">
    <title>Document</title>
</head>
<body>
    <form action="app.php" method="post">
        Nome <input type="text" name="nome" placeholder="Nome...">
        Cognome <input type="text" name="cognome" placeholder="Cognome...">
        
        <legend>Scegli i prodotti:</legend>
        <?php 
        $file = "prodotti.json";

        if (file_exists($file) && filesize($file) > 0) {
            $dati = json_decode(file_get_contents($file), true);
            
            echo '<div class="prodotti-container">';
            
            foreach($dati as $nomeCategoria => $listaProdotti) {
                echo '<div class="categoria">';
                echo "<h3>" . htmlspecialchars($nomeCategoria) . "</h3>";
                echo '<div class="prodotti-lista">';
                
                $prodottiUnivoci = [];
                foreach ($listaProdotti as $p) {
                    $prodottiUnivoci[$p['nome']] = $p['prezzo'];
                }
                
                foreach($prodottiUnivoci as $nome => $prezzo) {
                    $nomeSafe = htmlspecialchars($nome);
                    echo '<div class="prodotto-item">';
                    echo "<input type='checkbox' name='prodotti[]' value='$nomeSafe' id='prod_$nomeSafe'>";
                    echo "<label for='prod_$nomeSafe'>$nomeSafe - € " . number_format($prezzo, 2) . "</label>";
                    echo '</div>';
                }
                
                echo '</div>'; // Close prodotti-lista
                echo '</div>'; // Close categoria
            }
            
            echo '</div>'; // Close prodotti-container
        } else {
            echo '<div class="empty-catalogo">📦 Catalogo vuoto</div>';
        }
        ?>
        <button type="submit">Compra</button>
    </form>
</body>
</html>