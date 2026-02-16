<?php
$nome = $_POST["nome"] ?? "";
$cognome = $_POST["cognome"] ?? "";
$prodotti_scelti = $_POST["prodotti"] ?? [];

$file_carrello = "carrello.json";
file_put_contents($file_carrello, json_encode([
    "nome" => $nome,
    "cognome" => $cognome,
    "prodotti" => $prodotti_scelti
], JSON_PRETTY_PRINT));

$dati_carrello = json_decode(file_get_contents($file_carrello), true);
$catalogo = json_decode(file_get_contents("prodotti.json"), true);

$totale = 0;
$lista = [];
$categorie_acquistate = [];

if (!empty($dati_carrello['prodotti'])) {
    foreach ($dati_carrello['prodotti'] as $nome_scelto) {
        foreach ($catalogo as $categoria => $prodotti_cat) {
            foreach ($prodotti_cat as $p) {
                if ($p['nome'] == $nome_scelto) {
                    $lista[] = [
                        "categoria" => $categoria,
                        "nome" => $p['nome'],
                        "prezzo" => $p['prezzo']
                    ];
                    $totale += $p['prezzo'];
                    $categorie_acquistate[$categoria] = true;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riepilogo Ordine</title>
    <link rel="stylesheet" href="../css/app.css">
</head>
<body>
    <div class="order-container fade-in">
        <div class="order-header">
            <h1>📋 Riepilogo Ordine</h1>
            <div class="order-id">#<?php echo strtoupper(uniqid()); ?></div>
        </div>
        
        <div class="customer-info">
            <div class="info-icon">👤</div>
            <div class="info-details">
                <span class="info-label">Cliente</span>
                <span class="info-value"><?php echo htmlspecialchars($dati_carrello['nome'] . " " . $dati_carrello['cognome']); ?></span>
            </div>
        </div>
        
        <div class="products-section">
            <h3>🛍️ Prodotti selezionati</h3>
            
            <?php if (!empty($lista)): ?>
                <div class="products-list">
                    <?php foreach ($lista as $item): ?>
                        <div class="product-item">
                            <div class="product-info">
                                <span class="product-category"><?php echo strtoupper($item['categoria']); ?></span>
                                <span class="product-name"><?php echo htmlspecialchars($item['nome']); ?></span>
                            </div>
                            <span class="product-price">€ <?php echo number_format($item['prezzo'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-summary">
                    <div class="summary-row">
                        <span>Subtotale</span>
                        <span>€ <?php echo number_format($totale, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>IVA (22%)</span>
                        <span>€ <?php echo number_format($totale * 0.22, 2); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>TOTALE</span>
                        <span>€ <?php echo number_format($totale * 1.22, 2); ?></span>
                    </div>
                </div>
                
            <?php else: ?>
                <div class="empty-cart">
                    🛒 Il carrello è vuoto
                </div>
            <?php endif; ?>
        </div>

        <div class="order-actions">
            <a href="conferma.php" class="confirm-btn">
                <button>Conferma ordine</button>
            </a>
            <a href="index.php" class="back-link">← Modifica ordine</a>
        </div>
    </div>
</body>
</html>