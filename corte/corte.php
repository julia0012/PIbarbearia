<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link rel="stylesheet" href="./css/reset.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/corte.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/corte.js" defer></script>
    <title>Cortes - Imperial Barbearia</title>
    <link rel="icon" type="image/x-icon" href="../img/imperial_barbershop_logo.ico">
</head>

<body>
         <?php
$basePath = '../';
include '../includes/header.php';
?>

    <main class="principal">
        <section class="destaque-servico">
            <h1>Cortes</h1>
        </section>

        <div class="conteudo-servico">
            <section class="introducao-servico">
                <h2>Serviços de Cortes</h2>
                <p>Na Imperial Barbearia, cuidamos do seu cabelo com técnicas tradicionais e produtos premium. Nossos
                    barbeiros são especialistas em modelagem, hidratação e cuidados com a barba.</p>
            </section>

            <section class="opcoes-servico">
                <article class="cartao-servico">
                    <img src="../barba.img/corte1.png" alt="Cortes Tradicional">
                    <div class="conteudo-cartao">
                        <h3>Cortes Tradicional</h3>
                        <p>Modelagem completa em cortes com tesoura e máquinas, seguida de toalha quente.</p>
                        <div class="preco-servico">R$ 50,00</div>
                        <a href="../cliente/agendamento.php?servico=1" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/corte2.png" alt="Cortes Premium">
                    <div class="conteudo-cartao">
                        <h3>Cortes Premium</h3>
                        <p>Transforme seu visual com um corte impecável e luzes que realçam o seu estilo.</p>
                        <div class="preco-servico">R$ 80,00</div>
                        <a href="../cliente/agendamento.php?servico=2" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/corte3.png" alt="Cortes Completa">
                    <div class="conteudo-cartao">
                        <h3>Cortes Completa</h3>
                        <p>Corte infantil feito com atenção, paciência e carinho em um ambiente acolhedor.</p>
                        <div class="preco-servico">R$ 120,00</div>
                        <a href="../cliente/agendamento.php?servico=3" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/20932.jpg" alt="Corte com Desenho">
                    <div class="conteudo-cartao">
                        <h3>Corte com Desenho</h3>
                        <p>Técnica especializada para uniformizar a cor da barba e adicionar desenhos artísticos.</p>
                        <div class="preco-servico">R$ 90,00</div>
                        <a href="../cliente/agendamento.php?servico=4" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/Barba Navalha.jpg" alt="Pigmentação + Corte">
                    <div class="conteudo-cartao">
                        <h3>Pigmentação + Corte</h3>
                        <p>Combinação perfeita: pigmentação para uniformizar a cor e corte profissional para estilo.</p>
                        <div class="preco-servico">R$ 140,00</div>
                        <a href="../cliente/agendamento.php?servico=5" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/haircut1.jpg" alt="Corte Personalizada">
                    <div class="conteudo-cartao">
                        <h3>Corte Personalizada</h3>
                        <p>Serviço VIP com análise completa do seu rosto para criar um estilo único.</p>
                        <div class="preco-servico">R$ 150,00</div>
                        <a href="../cliente/agendamento.php?servico=6" class="botao">Agendar Este Corte</a>
                    </div>
                </article>
            </section>

            <div class="carrossel-container">
                <h2 id="clientes">VEJA AQUI NOSSOS CLIENTES SATISFEITOS</h2>
                <div class="carrossel" id="carrossel">
                    <img src="../corte.img/peluquero.jpg" alt="Cliente 1">
                    <img src="../corte.img/peluquero-en-el-trabajo.jpg" alt="Cliente 2">
                    <img src="../barba.img/peluquero-tatuado.jpg" alt="Cliente 3">
                    <img src="../corte.img/sobrancelha.jpg" alt="Cliente 4">
                    <img src="../barba.img/haircut1.jpg" alt="Cliente 5">
                </div>
                <div class="carrossel-controle">
                    <button class="carrossel-btn" id="btn-anterior">&#10094;</button>
                    <button class="carrossel-btn" id="btn-proximo">&#10095;</button>
                </div>
            </div>
        </div>
    </main>

     <?php
$basePath = '../';
include '../includes/footer.php';
?>
</body>
</html>