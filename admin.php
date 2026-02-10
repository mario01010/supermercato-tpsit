<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="get">
        Inserisci prodotto
        Nome <input type="text" name="nome" placeholder="Nome prodotto...">
        Prezzo <input type="number" min=0 placeholder="Prezzo del prodotto..." name="prezzo">
        Categoria 
        <select name="categoria">
            <option value="surgelato">Surgelato</option>
            <option value="carne">Carne</option>
            <option value="pesce">Pesce</option>
            <option value="bevanda">Bevanda</option>
        </select>
    </form>
</body>
</html>