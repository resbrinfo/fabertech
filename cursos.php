<?php

// Forçar UTF-8
$pdo->exec("SET NAMES utf8");

// Busca cursos ativos
$sql = "SELECT c.*, cat.nome as nome_categoria 
        FROM cursos c 
        LEFT JOIN categorias cat ON c.categoria = cat.id 
        WHERE c.status = 1 
        ORDER BY c.data_cadastro DESC";
$cursos = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>


<style>
        :root { --primary: #FFCC00; --dark: #000; }
        body { font-family: 'Inter', sans-serif; background-color: #f9f9f9; }
        
        .hero-section { background: var(--dark); color: #fff; padding: 60px 0; border-bottom: 5px solid var(--primary); }
        
        .card-treinamento {
            border: none;
            border-radius: 15px;
            background: #fff;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .card-treinamento:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        
        .icon-header {
            background: var(--dark);
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 2.5rem;
        }
        
        .badge-cat { background: var(--primary); color: #000; font-weight: bold; font-size: 0.7rem; text-transform: uppercase; }
        .btn-saiba-mais { background: var(--dark); color: var(--primary); font-weight: bold; border-radius: 8px; }
        .btn-saiba-mais:hover { background: #333; color: var(--primary); }
    </style>


    <header class="page-header text-center">
        <div class="container">
            <h1 class="fw-bold display-4">PRÓXIMOS <span class="text-warning">CURSOS</span></h1>
            <p class="lead text-white-50">Capacitação técnica e estratégica para profissionais de alta performance.</p>
        </div>
    </header>

<section id="cursos" class="py-5 bg-light">
    <div class="container py-5">
        <div class="row g-4">
            <?php 
        
            foreach($cursos as $c): 
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-curso h-100 shadow-sm border-0" style="border-radius: 0;">
                    <div style="height: 5px; background: #FFCC00;"></div>
                    
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-dark text-warning text-uppercase">
                                <?php echo $c['nome_categoria'] ?? 'Geral'; ?>
                            </span>
                            <small class="text-muted"><i class="fas fa-calendar-alt"></i> <?php echo date('Y'); ?></small>
                        </div>

                        <h5 class="fw-bold text-uppercase mb-3"><?php echo $c['titulo']; ?></h5>
                        
                        <p class="small mb-2 text-dark">
                            <i class="fas fa-user-tie text-warning me-1"></i> 
                            Instrutor: <strong><?php echo $c['autor']; ?></strong>
                        </p>

                        <p class="text-muted small mb-4">
                            <?php 
                                // Limpa tags HTML e limita o texto para não quebrar o layout
                                $resumo = strip_tags($c['conteudo']);
                                echo mb_strimwidth($resumo, 0, 120, "..."); 
                            ?>
                        </p>
                        
                        <div class="mt-auto">
                            <a href="detalhes/<?php echo $c['url']; ?>" class="btn btn-faber w-100 fw-bold">
                                ACESSAR CONTEÚDO
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

