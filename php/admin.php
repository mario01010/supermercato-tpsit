<?php
require_once "Prodotto.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nome"])) {
    $nome = $_POST["nome"];
    $prezzo = $_POST["prezzo"];
    $categoria = $_POST["categoria"];

    $nuovoProdotto = new Prodotto($nome, $prezzo, $categoria);
    $file = "prodotti.json";
    $categorie = [];

    if (file_exists($file) && filesize($file) > 0) {
        $categorie = json_decode(file_get_contents($file), true);
    }

    if (!isset($categorie[$categoria])) {
        $categorie[$categoria] = [];
    }
    
    $datiDaSalvare = [
        "nome" => $nuovoProdotto->getNome(),
        "prezzo" => $nuovoProdotto->getPrezzo(),
        "categoria" => $nuovoProdotto->getCategoria()
    ];

    $categorie[$categoria][] = $datiDaSalvare;
    file_put_contents($file, json_encode($categorie, JSON_PRETTY_PRINT));
    
    header("Location: " . $_SERVER['PHP_SELF'] . "?inviato=1");
    exit(); 
}

if (isset($_GET["inviato"])) {
    $messaggio = "Prodotto aggiunto correttamente!";
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Gestione Prodotti</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container fade-in">
        <h1>Admin Panel</h1>
        
        <?php if (isset($messaggio)): ?>
            <div class="message"><?php echo $messaggio; ?></div>
        <?php endif; ?>
        
        
        <h2>Nuovo Prodotto</h2>
        
        <form method="post">
            <label for="nome">Nome prodotto</label>
            <input type="text" id="nome" name="nome" placeholder="Es. Pizza Margherita" required>
            
            <label for="prezzo">Prezzo (€)</label>
            <input type="number" id="prezzo" min="0" step="0.01" name="prezzo" placeholder="0.00" required>
            <span class="info-tip">Usa il punto per i decimali (es. 10.50)</span>
            
            <label for="categoria">Categoria</label>
            <select name="categoria" id="categoria" required>
                <option value="" disabled selected>Seleziona una categoria</option>
                <option value="surgelato">❄️ Surgelato</option>
                <option value="carne">🥩 Carne</option>
                <option value="pesce">🐟 Pesce</option>
                <option value="bevanda">🥤 Bevanda</option>
            </select>
            
            <button type="submit">Aggiungi Prodotto</button>
        </form>
    </div>
</body>
</html>