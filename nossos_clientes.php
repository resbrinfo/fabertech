<?php
// O index.php já incluiu a conexão, usamos o $pdo diretamente
$pdo->exec("SET NAMES utf8mb4");

// Capturamos a letra do array $url criado no seu index.php ($url[1] é o identificador)
$letra_filtro = (isset($url[1]) && !empty($url[1])) ? $url[1] : '';

if ($letra_filtro && strlen($letra_filtro) == 1 && ctype_alpha($letra_filtro)) {
    $stmt = $pdo->prepare("SELECT nome FROM clientes WHERE nome LIKE ? ORDER BY nome ASC");
    $stmt->execute([$letra_filtro . '%']);
} else {
    $stmt = $pdo->query("SELECT nome FROM clientes ORDER BY nome ASC");
}
$clientes = $stmt->fetchAll();
?>

<header class="hero-clientes text-center" style="background: #000; color: #fff; padding: 100px 0; border-bottom: 8px solid #FFCC00;">
    <div class="container">
        <h1 class="display-3 fw-900 text-uppercase">Nossos Clientes</h1>
        <p class="lead text-warning fw-bold">Compromisso com o Suporte às Maiores Corporações</p>
    </div>
</header>

<main class="py-5 bg-light">
    <div class="container">
        
        <div class="text-center mb-5">
            <p class="fw-bold mb-2">Filtrar por letra:</p>
            <div class="d-flex flex-wrap justify-content-center">
                <a href="<?= url ?>nossos_clientes" class="btn btn-sm btn-outline-dark m-1 <?= !$letra_filtro ? 'active' : '' ?>" style="width: 60px; font-weight: bold;">TODOS</a>
                <?php foreach(range('A', 'Z') as $char): ?>
                    <a href="<?= url ?>nossos_clientes/<?= $char ?>" 
                       class="btn btn-sm btn-outline-dark m-1 <?= ($letra_filtro == $char) ? 'active' : '' ?>" 
                       style="width: 40px; font-weight: bold;">
                        <?= $char ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-4">
            <?php if(count($clientes) > 0): ?>
                <?php foreach($clientes as $cli): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm" style="border-bottom: 3px solid #eee; transition: 0.3s;">
                        <div class="card-body d-flex align-items-center justify-content-center p-4">
                            <div class="text-center">
                                <i class="fas fa-building text-muted mb-2 opacity-50"></i>
                                <h6 class="fw-bold mb-0 text-uppercase small" style="font-size: 0.85rem;"><?php echo $cli['nome']; ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Nenhum cliente encontrado com a inicial "<?= $letra_filtro ?>".</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
    /* Mantendo o efeito hover original que você gostou */
    .card:hover { 
        border-bottom-color: #FFCC00 !important; 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; 
    }
    .btn-outline-dark.active {
        background-color: #FFCC00 !important;
        border-color: #FFCC00 !important;
        color: #000 !important;
    }
</style>