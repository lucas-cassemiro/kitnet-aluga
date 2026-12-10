
<?php
$kitnets = [
    [
        "nome" => "Kitnet Centro",
        "local" => "Curitiba - Portão",
        "preco" => 1850,
        "imagem" =>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTwCMXRbzaWyUoCMMHnZ11GVlATwtJdC0wNOhOl4h_zAw&s=10",
        "descricao" => "Kitnet mobiliada, com banheiro e cozinha."
    ],
      
    ["nome" => "Kitnet Simples",
        "local" => "Curitiba - fazendinha",
        "preco" => 1300,
        "imagem" =>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTrrFU7kXUYA6c_-aO2s0px4bWBXdItBu2gFpHPnvPsNg&s=10",
        "descricao" => "Kitnet mobiliada, com banheiro e cozinha."
    ],    
    [
        "nome" => "Kitnet Moderna",
        "local" => "Curitiba - Santa Felicidade",
        "preco" => 2000,
        "imagem" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSi38bRXAn4SLuKuzrqjOZUHakRfpOzrXlJy7qdVq2wWg&s=10",
        "descricao" => "Ambiente moderno, confortável e espaçoso."
    ],
    [
        "nome" => "Kitnet Econômica",
        "local" => "Curitiba  - Barrerinha",
        "preco" => 800,
        "imagem" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR3jI-viEKWGNqnzc-WjWlhpX80G_94av8m0xMXeAdymw&s=10",
        "descricao" => "Ótima opção para estudantes e trabalhadores."
    ],
    [
         "nome" => "Kitnet de Madeira",
        "local" => "Colombo  - Maracanã",
        "preco" => 1000,
        "imagem" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTVqD6Mw6S6mT0k5KjW1ujmlLXiSnI7JMLSFSaKtUg63VQMQHUxy_Pp-g0&s=10",
        "descricao" => "Ótima localizaçao"

    ],
    [
        "nome" => "Kitnet Gratis",
        "local" => "Piraquara - colonia",
        "preco" => 000,
        "imagem" =>"https://i0.wp.com/apublica.org/wp-content/uploads/2020/05/a-pior-prisao-do-rio-de-janeiro-em-tempos-de-coronavirus-img1.jpg?fit=893%2C816&ssl=1",
        "descricao" => "ambiente seguro e moderno , bem  arejado."


    ],
    [
        
         "nome" => "Kitnet de Alvenaria",
        "local" => "Curitiba  - Xaxim",
        "preco" => 1600,
        "imagem" => "https://static.arboimoveis.com.br/CA0157_RILJ/640x480/casa-com-3-dormitorios-para-alugar-por-r-3-000-mes-cajueiros-marica-rj1684012000276bqejt.jpg",
        "descricao" => "Preços acessiveis"


    ],
    [
          "nome" => "Apartamento a venda ",
        "local" => "Curitiba  - Pinheirinho",
        "preco" => 160000,
        "imagem" => "https://storage.robustcrm.com.br/souzagomes/files/imoveis__condominios/2885/media/gloria-tower-residence-jardim-gloria-juiz-de-fora-mg--66bda264--small.jpg",
        "descricao" => "Preços acessiveis"




    ],
    
    
    
    
    
];

$arquivoCadastros = __DIR__ . "/cadastros.json";
if (is_file($arquivoCadastros)) {
    $conteudoCadastros = file_get_contents($arquivoCadastros);
    $cadastros = $conteudoCadastros !== false
        ? json_decode($conteudoCadastros, true)
        : null;

    if (is_array($cadastros)) {
        foreach ($cadastros as $cadastro) {
            if (is_array($cadastro)) {
                $kitnets[] = $cadastro;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Prime Imoveis Locaçoes - Aluguel de Kitnets</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Prime<span> Imovéis Locaçoes</span></div>

    <nav>
        <a href="#inicio">Início</a>
        <a href="#imoveis">Kitnets</a>
        <a href="#sobre">Sobre</a>
        <a href="#contato">Contato</a>
    </nav>
</header>

<section class="banner" id="inicio">
    <div class="banner-content">
        <h1>Encontre sua nova kitnet!</h1>

        <p>Seu novo lar está a poucos cliques de distância.</p>

        <a href="#imoveis" class="btn">Ver imóveis</a>
    </div>
</section>

<section class="pesquisa">
    <h2>Encontre sua kitnet ideal</h2>

    <div class="filtros">
        <input type="text" id="busca"
            placeholder="Digite a cidade ou bairro">

        <select id="preco">
            <option value="">Todos os preços</option>
            <option value="800">Até R$ 800</option>
            <option value="1000">Até R$ 1.000</option>
            <option value="1500">Até R$ 1.500</option>
            <option value="500">Até R$ 500</option>
            <option value="2000">Até R$ 2.000</option>
        </select>

        <button onclick="filtrar()">Pesquisar</button>
    </div>
</section>

<section class="imoveis" id="imoveis">

    <h2>Kitnets disponíveis</h2>

    <div class="cards" id="lista-imoveis">

        <?php foreach ($kitnets as $kitnet): ?>

        <?php
            $imagens = $kitnet["imagens"] ?? [];
            if (!is_array($imagens) || !$imagens) {
                $imagens = !empty($kitnet["imagem"]) ? [$kitnet["imagem"]] : [];
            }
            $mensagemWhatsApp = "Olá! Tenho interesse no imóvel \"" . $kitnet["nome"] . "\" localizado em " . $kitnet["local"] . ".";
            $linkWhatsApp = "https://wa.me/5541998542196?text=" . rawurlencode($mensagemWhatsApp);
        ?>

        <article class="card"
            data-local="<?= htmlspecialchars($kitnet['local']) ?>"
            data-preco="<?= $kitnet['preco'] ?>">

            <div class="card-imagens">
                <?php foreach ($imagens as $imagem): ?>
                    <img
                        src="<?= htmlspecialchars($imagem) ?>"
                        alt="Foto da <?= htmlspecialchars($kitnet['nome']) ?>">
                <?php endforeach; ?>
            </div>

            <div class="card-info">

                <h3><?= htmlspecialchars($kitnet['nome']) ?></h3>

                <p class="local">
                    📍 <?= htmlspecialchars($kitnet['local']) ?>
                </p>

                <p><?= htmlspecialchars($kitnet['descricao']) ?></p>

                <h2>
                    R$ <?= number_format($kitnet['preco'], 2, ',', '.') ?>
                    <small>/mês</small>
                </h2>

                <a class="btn btn-interesse"
                   href="<?= htmlspecialchars($linkWhatsApp, ENT_QUOTES, "UTF-8") ?>"
                   target="_blank"
                   rel="noopener"
                   aria-label="Conversar no WhatsApp sobre <?= htmlspecialchars($kitnet['nome']) ?>">
                    <svg class="icone-interesse" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m12 2 3.09 6.26 6.91 1-5 4.87 1.18 6.87L12 17.76l-6.18 3.24L7 14.13 2 9.26l6.91-1L12 2z"/>
                    </svg>
                    Tenho Interesse no WhatsApp
                </a>

            </div>
        </article>

        <?php endforeach; ?>

    </div>
</section>

<section class="sobre" id="sobre">
    <h2>Sobre a Prime Imoveis</h2>

    <p>
        Nossa missão é ajudar você a encontrar um lugar confortável,
        seguro e com preço acessível para morar.
    </p>
</section>

<section class="contato" id="contato">
    <h2>Quer anunciar sua kitnet?</h2>

    <p>Cadastre seu imóvel e encontre novos interessados.</p>

    <a href="cadastro.php" class="btn">Cadastrar imóvel</a>
</section>

<a class="whatsapp-flutuante"
   href="https://wa.me/5541998542196?text=<?= rawurlencode("Olá! Gostaria de informações sobre os imóveis disponíveis.") ?>"
   target="_blank"
   rel="noopener"
   aria-label="Falar no WhatsApp">
    <span>WhatsApp</span>
</a>

<footer>
    <p>© 2026 Kitnet Fácil - Todos os direitos reservados.</p>
</footer>

<script src="script.js"></script>

</body>
</html>