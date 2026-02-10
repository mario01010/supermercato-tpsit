<?

$nome = $_GET["nome"];
$prezzo = $_GET["prezzo"];
$categoria = $_GET["categoria"];

$prodotto = new Prodotto($nome, $prezzo, $categoria);

file_put_contents("carrello.json", json_encode($prodotto));

