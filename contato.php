<?php
$mensagemErro = "";
$nome = "";
$telefone = "";
$recado = "";
$imovel = trim(is_string($_POST["imovel"] ?? $_GET["imovel"] ?? null) ? ($_POST["imovel"] ?? $_GET["imovel"]) : "");
$local = trim(is_string($_POST["local"] ?? $_GET["local"] ?? null) ? ($_POST["local"] ?? $_GET["local"]) : "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim(is_string($_POST["nome"] ?? null) ? $_POST["nome"] : "");
    $telefone = trim(is_string($_POST["telefone"] ?? null) ? $_POST["telefone"] : "");
    $recado = trim(is_string($_POST["recado"] ?? null) ? $_POST["recado"] : "");
    $telefoneNumeros = preg_replace('/\D+/', '', $telefone);

    if (
        $nome === ""
        || strlen($telefoneNumeros) < 8
        || strlen($telefoneNumeros) > 15
        || !isset($_POST["consentimento"])
    ) {
        $mensagemErro = "Confira seu nome, telefone e autorização para continuar.";
    } else {
        $linhas = [
            "Olá! Tenho interesse no imóvel anunciado.",
            "Imóvel: " . ($imovel !== "" ? $imovel : "Não informado"),
        ];

        if ($local !== "") {
            $linhas[] = "Local: " . $local;
        }

        $linhas[] = "Nome: " . $nome;
        $linhas[] = "Telefone: " . $telefone;

        if ($recado !== "") {
            $linhas[] = "Mensagem: " . $recado;
        }

        $urlWhatsApp = "https://wa.me/5541998542196?text=" . rawurlencode(implode("\n", $linhas));
        header("Location: " . $urlWhatsApp);
        exit;
    }
}

$escapar = static function ($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
};
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenho Interesse - Prime Imóveis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">Prime<span> Imovéis Locaçoes</span></div>
    <a href="index.php#imoveis" class="btn">Voltar aos imóveis</a>
</header>

<section class="pesquisa">
    <h2>Fale com o proprietário</h2>

    <?php if ($imovel !== ""): ?>
        <p class="contato-imovel">
            Interesse em: <strong><?= $escapar($imovel) ?></strong>
            <?php if ($local !== ""): ?>
                — <?= $escapar($local) ?>
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <p class="contato-instrucao">
        Preencha seus dados. O WhatsApp será aberto com a mensagem pronta para você revisar e enviar.
    </p>

    <?php if ($mensagemErro !== ""): ?>
        <p class="contato-erro" role="alert"><?= $escapar($mensagemErro) ?></p>
    <?php endif; ?>

    <form class="form-contato" method="POST" action="contato.php">
        <input type="hidden" name="imovel" value="<?= $escapar($imovel) ?>">
        <input type="hidden" name="local" value="<?= $escapar($local) ?>">

        <label for="nome">Nome completo</label>
        <input class="campo" id="nome" name="nome" type="text"
            autocomplete="name" maxlength="120" value="<?= $escapar($nome) ?>" required>

        <label for="telefone">Telefone para contato</label>
        <input class="campo" id="telefone" name="telefone" type="tel"
            autocomplete="tel" maxlength="25" placeholder="(41) 99999-9999"
            value="<?= $escapar($telefone) ?>" required>

        <label for="recado">Mensagem (opcional)</label>
        <textarea class="campo" id="recado" name="recado" rows="4"
            maxlength="1000" placeholder="Escreva uma dúvida ou combine uma visita"><?= $escapar($recado) ?></textarea>

        <label class="consentimento">
            <input type="checkbox" name="consentimento" value="1" required>
            Autorizo o envio destes dados ao proprietário pelo WhatsApp para tratar do meu interesse.
        </label>

        <div class="acoes-contato">
            <button class="btn" type="submit">Continuar para o WhatsApp</button>
        </div>
    </form>
</section>

</body>
</html>
