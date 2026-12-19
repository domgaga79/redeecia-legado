<?php
// inc/navbar.php
if (!isset($active_nav)) $active_nav = '';
function nav_active($key, $active_nav) {
  return ($key === $active_nav) ? ' active' : '';
}
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-redeecia sticky-top shadow-sm">
  <div class="container-fluid">
    
    <a class="navbar-brand d-flex align-items-center gap-2" href="./">
      <!--
        <img src="./images/logo_redeecia_mini.png" alt="Rede&Cia" style="height:32px;border-radius:8px"> 
      -->
      <span class="fw-semibold text-white">Rede&Cia</span>
    </a>
    

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarRedeCia" aria-controls="navbarRedeCia" aria-expanded="false" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarRedeCia">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link<?= nav_active('home', $active_nav) ?>" href="./"><i class="bi bi-house-door me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link<?= nav_active('multi', $active_nav) ?>" href="./multi.php"><i class="bi bi-grid-3x3-gap me-1"></i>Múltipla</a></li>
        <li class="nav-item"><a class="nav-link<?= nav_active('imoveis', $active_nav) ?>" href="./imoveis.php"><i class="bi bi-buildings me-1"></i>Imóveis</a></li>
        <li class="nav-item"><a class="nav-link<?= nav_active('dados', $active_nav) ?>" href="./trocar_senha.php"><i class="bi bi-person-gear me-1"></i>Dados</a></li>
      </ul>

      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link<?= nav_active('sair', $active_nav) ?>" href="./logout.php"><i class="bi bi-box-arrow-right me-1"></i>Sair</a></li>
      </ul>
    </div>
  </div>
</nav>
