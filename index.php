<?php 
// --- 1. ENTRADA DATOS ---
$VENDA = [
    "PRODUCTO" => " tenis nike Air",
    "preco" => 299.90,
    "qtd" => 2,
    "Desconto" => 20.00
    "frete" => 10.00,
    
];
//--- 2. PROCESAMIENTO ---
$totalbruto = $VENDA["preco"] * $VENDA["qtd"];
$totalpagar = $totalbruto - $VENDA["Desconto"];
$totalpagar = $totalbruto + $VENDA["frete"];

// --- 3. FORMATAÇAO ---
$totalformatado = number_format($totalpagar, 2, ',', '.');
?> 

<!DOCTYPE html>
<html lang="pt-br">
<head> 
    <meta charset="UTF-8">
    <title>Caixa da loja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-dark text-light"> 
    <div class="container mt-5"> 
</div class=" card bg-secondary text-white">
</div class=" card-body">
<h4><?php echo $VENDA["PRODUCTO"]; ?></h4>
<hr>
<p>Qtd: <?php echo $VENDA["qtd"]; ?></p>
<div class=" alert alert-success"> 
    <h2>total: R$ <?php echo $totalformatado; ?></h2>
</div>
    </div>
</div>
</div>
</body>
</html>
    
