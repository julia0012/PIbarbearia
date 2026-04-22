<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 
$basePath = $basePath ?? '';
?>
 
<header class="header">
    <div class="logo">
        <a href="<?= $basePath ?>index.php">
            <img src="<?= $basePath ?>img/Mídia.png" alt="Logo Imperial">
        </a>
    </div>
 
    <nav class="navigation" id="navMenu">
        <ul>
            <li><a href="<?= $basePath ?>index.php#Inicio">Home</a></li>
            <li><a href="<?= $basePath ?>index.php#servicos">Serviços</a></li>
            <li><a href="<?= $basePath ?>index.php#contato">Contato</a></li>
        </ul>
    </nav>
 
    <div class="social-icons">
 
        <?php if (isset($_SESSION['user'])): ?>
 
            <div class="user-menu">
                <button class="user-btn" onclick="toggleUserMenu()">
                    <i class="fa-regular fa-circle-user"></i>
                </button>
 
                <div class="user-dropdown" id="userDropdown">
                    <p>
                        <?= ($_SESSION['user']['role'] === 'admin' ? 'Barbeiro: ' : 'Olá, ') ?>
                        <?= htmlspecialchars($_SESSION['user']['nome']) ?>
                    </p>
 
                    <?php if ($_SESSION['user']['role'] === 'cliente'): ?>
                        <a href="<?= $basePath ?>cliente/perfil.php">Meu Perfil</a>
                        <a href="<?= $basePath ?>cliente/agendamento.php">Agendamentos</a>
                    <?php endif; ?>
 
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="<?= $basePath ?>admbarbeiro/perfiladm.php">Painel Admin</a>
                    <?php endif; ?>
 
                    <a href="<?= $basePath ?>cadastro/logout.php">Sair</a>
                </div>
            </div>
 
        <?php else: ?>
 
            <a href="<?= $basePath ?>cadastro/cadastro.php">Cadastro</a>
            <a href="<?= $basePath ?>cadastro/login.php">Login</a>
 
        <?php endif; ?>
 
        <div class="menu-toggle" id="menu-toggle">&#9776;</div>
 
    </div>
</header>
 
<script>
function toggleUserMenu() {
    document.getElementById("userDropdown")?.classList.toggle("active");
}
 
document.addEventListener("click", function(e){
    const menu = document.getElementById("userDropdown");
    const btn = document.querySelector(".user-btn");
 
    if(menu && btn && !btn.contains(e.target) && !menu.contains(e.target)){
        menu.classList.remove("active");
    }
});
</script>
 