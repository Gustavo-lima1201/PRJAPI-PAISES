<?php
$mensagem = "";
$region = filter_input(INPUT_GET, 'region', FILTER_SANITIZE_STRING);

if (!$region) {
    $mensagem = 'Região inválida';
} else {
    $url = "https://restcountries.com/v3.1/region/{$region}";

    $configuracoes = [
        "http" => [
            "method" => "GET",
            "header" => "Content-Type: application/json"
        ]
    ];
    $context = stream_context_create($configuracoes);
    $response = file_get_contents($url, false, $context);

    if ($response == false) {
        $mensagem = "Erro ao acessar a API RestCountries";
    } else {
        $dados = json_decode($response, true);

        if (isset($dados['erro'])) {
            $mensagem = "Região não encontrada ou sem países.";
        }
    }
}
echo "<p>$mensagem</p>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/style.css">
    <title>Document</title>
</head>
<body>              
   <!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/style.css">
    <title>RestCountries Região</title>
</head>
<body>
    <div id="region-buscada">
        <?php if (!empty($dados) && is_array($dados)): ?>
            <h2>Países da região: <?= $region ?></h2>
            <?php foreach ($dados as $pais): ?>
         <div class="card-grande">
    <div>
        <label>Nome:</label>
        <input value="<?= $pais['name']['common'] ?? '' ?>" disabled>
    </div>
    <div>
        <label>Capital:</label>
        <input value="<?= $pais['capital'][0] ?? '' ?>" disabled>
    </div>
    <div>
        <label>População:</label>
        <input value="<?= $pais['population'] ?? '' ?>" disabled>
    </div>
</div>

                
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</body>                 
</html>
