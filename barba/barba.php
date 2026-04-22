<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link rel="stylesheet" href="../css/reset.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Barba - Imperial Barbearia</title>
      <link rel="icon" type="image/x-icon" href="../img/imperial_barbershop_logo.ico">
    <link rel="stylesheet" href="../css/barba.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/barba.js"></script>
</head>

<body>
    <!-- Cabeçalho -->
        <?php
$basePath = '../';
include '../includes/header.php';
?>

    <!-- Conteúdo principal -->
    <main class="principal">
        <section class="destaque-servico">
            <h1>Barba</h1>
        </section>

        <div class="conteudo-servico">
            <section class="introducao-servico">
                <h2>Serviços de Barba</h2>
                <p>Na Imperial Barbearia, cuidamos da sua barba com técnicas tradicionais e produtos premium. Nossos
                    barbeiros são especialistas em modelagem, hidratação e cuidados com a barba, garantindo sempre o
                    melhor resultado para seu estilo.</p>
            </section>

            <section class="opcoes-servico">
                <article class="cartao-servico">
                    <img src="../barba.img/20932.jpg"
                        alt="Barba Tradicional">
                    <div class="conteudo-cartao">
                        <h3>Barba Tradicional</h3>
                        <p>Modelagem completa da barba com tesoura e navalha, seguida de toalha quente e finalização com
                            produtos profissionais para um acabamento impecável.</p>
                        <div class="preco-servico">R$ 50,00</div>
                        <a href="../cliente/agendamentobarba.php?servico=7" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/20972.jpg"
                        alt="Barba Premium">
                    <div class="conteudo-cartao">
                        <h3>Barba Premium</h3>
                        <p>Além da modelagem tradicional, inclui esfoliação, hidratação profunda e massagem facial para
                            relaxamento e revitalização da pele.</p>
                        <div class="preco-servico">R$ 80,00</div>
                        <a href="../cliente/agendamentobarba.php?servico=8" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/26258.jpg"
                        alt="Barba Completa">
                    <div class="conteudo-cartao">
                        <h3>Barba Completa</h3>
                        <p>Serviço completo que inclui modelagem, hidratação, coloração (se necessário) e finalização
                            com óleo e pomada para um visual impecável.</p>
                        <div class="preco-servico">R$ 120,00</div>
                        <a href="../cliente/agendamentobarba.php?servico=9" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <!-- Novos cards adicionados -->
                <article class="cartao-servico">
                    <img src="../barba.img/Barba maquina.jpg"
                        alt="Pigmentação de Barba">
                    <div class="conteudo-cartao">
                        <h3>Pigmentação de Barba</h3>
                        <p>Técnica especializada para uniformizar a cor da barba, disfarçando falhas e deixando com
                            aspecto mais denso e uniforme.</p>
                        <div class="preco-servico">R$ 90,00</div>
                        <a href="../cliente/agendamentobarba.php?servico=10" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/Barba Navalha.jpg"
                        alt="Pigmentação + Corte">
                    <div class="conteudo-cartao">
                        <h3>Pigmentação + Corte</h3>
                        <p>Combinação perfeita: pigmentação para uniformizar a cor e corte profissional para dar formato
                            e estilo à sua barba.</p>
                        <div class="preco-servico">R$ 140,00</div>
                        <a href="../cliente/agendamentobarba.php?servico=11" class="botao">Agendar Este Corte</a>
                    </div>
                </article>

                <article class="cartao-servico">
                    <img src="../barba.img/pigmentacao-barba.jpg"
                        alt="Barba Personalizada">
                    <div class="conteudo-cartao">
                        <h3>Barba Personalizada</h3>
                        <p>Serviço VIP com análise completa do seu tipo de barba e rosto para criar um estilo único e
                            personalizado para você.</p>
                        <div class="preco-servico">R$ 150,00</div>
                        <a href="../cliente/agendamentobarba.php?servico=12" class="botao">Agendar Este Corte</a>
                    </div>
                </article>
            </section>

            <!-- Carrossel de imagens -->
            <div class="carrossel-container">
              <h2 id="clientes">VEJA AQUI NOSSOS CLIENTES SATISFEITOS</h2>

                <div class="carrossel" id="carrossel">
                    <img src="https://images.unsplash.com/photo-1583864697784-a0efc8379f70?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80"
                        alt="Barba estilo 1">
                    <img src="../barba.img/peluquero-en-el-trabajo.jpg"
                        alt="Barba estilo 2">
                    <img src="https://images.unsplash.com/photo-1605497788044-5a32c7078486?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80"
                        alt="Barba estilo 3">
                    <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80"
                        alt="Barba estilo 4">
                    <img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80"
                        alt="Barba estilo 5">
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