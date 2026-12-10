<?php
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $local = trim($_POST["local"] ?? "");
    $preco = filter_var($_POST["preco"] ?? "", FILTER_VALIDATE_FLOAT);
    $descricao = trim($_POST["descricao"] ?? "");
    $linksImagens = preg_split('/\R/', trim($_POST["imagens"] ?? ""));
    $imagens = [];
    $imagensValidas = true;

    foreach ($linksImagens as $link) {
        $link = trim($link);
        if ($link === "") {
            continue;
        }

        $partesUrl = parse_url($link);
        if (
            filter_var($link, FILTER_VALIDATE_URL) === false
            || !isset($partesUrl["scheme"])
            || !in_array(strtolower($partesUrl["scheme"]), ["http", "https"], true)
        ) {
            $imagensValidas = false;
            break;
        }

        $imagens[] = $link;
    }

    if (!$nome || !$local || $preco === false || $preco <= 0 || !$descricao) {
        $mensagem = "Preencha corretamente todos os campos obrigatórios.";
    } elseif (!$imagensValidas) {
        $mensagem = "Informe links de imagem válidos (http ou https), um por linha.";
    } else {

        $dados = [
            "nome" => $nome,
            "local" => $local,
            "preco" => $preco,
            "descricao" => $descricao,
            "imagens" => $imagens,
            "imagem" => $imagens[0] ?? ""
        ];

        $arquivo = __DIR__ . "/cadastros.json";

        $lista = [];
        if (file_exists($arquivo)) {
            $conteudo = file_get_contents($arquivo);
            $lista = $conteudo !== false ? json_decode($conteudo, true) : null;
        }

        if (!is_array($lista)) {
            $mensagem = "Não foi possível ler os cadastros existentes.";
        } else {
            $lista[] = $dados;

            $salvou = file_put_contents(
                $arquivo,
                json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                LOCK_EX
            );

            $mensagem = $salvou === false
                ? "Não foi possível salvar o cadastro. Verifique a permissão de escrita."
                : "Kitnet cadastrada com sucesso!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Kitnet</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Kitnet<span>Fácil</span></div>
    <a href="index.php" class="btn">Voltar</a>
</header>

<section class="pesquisa">

    <h2>Cadastre sua kitnet</h2>

    <?php if ($mensagem): ?>
        <p><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <form method="POST" style="max-width:500px;margin:auto">

        <input class="campo" type="text"
            name="nome" placeholder="Nome da kitnet" required>

        <br><br>

        <input class="campo" type="text"
            name="local" placeholder="Cidade e bairro" required>

        <br><br>

        <input class="campo" type="number"
            name="preco" placeholder="Preço mensal" min="1"
            step="0.01" required>

        <br><br>

        <textarea class="campo"
            name="imagens"
            placeholder="Links das fotos (um por linha)"></textarea>

        <br><br>

        <textarea class="campo"
            name="descricao"
            placeholder="Descrição do imóvel"
            required></textarea>

        <br><br>

        <button class="btn" type="submit">
            Cadastrar kitnet
        </button>

    </form>

</section>

</body>
</html>