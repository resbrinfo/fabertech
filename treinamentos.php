<?php
// Forçar UTF-8
$pdo->exec("SET NAMES utf8");

// 2. Busca os treinamentos relacionando com a tabela de categorias
// t = treinamentos | c = categoria_treinamentos
$sql = "SELECT t.*, c.nome as nome_categoria 
        FROM treinamentos t 
        LEFT JOIN categoria_treinamentos c ON t.categoria_id = c.id 
        ORDER BY t.id ASC";

$treinamentos = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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
            <h1 class="fw-bold display-4">NOSSOS <span class="text-warning">TREINAMENTOS</span></h1>
            <p class="lead text-white-50">Capacitação técnica e estratégica para profissionais de alta performance.</p>
        </div>
    </header>

     <section class="section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-12">
                    <p class="lead text-muted">
                        Nós realizamos cursos abertos e "in company" e podemos fazer eventos específicos ou customizados. Fazemos parcerias com outras empresas de treinamento, universidades e pessoas físicas interessadas em desenvolver eventos conosco. Entre em contato para conhecer como podemos trabalhar juntos.
                    </p>
                    <p class="lead text-muted">
                        O foco da Fabertech é o trabalhador da indústria em suas diversas áreas como manutenção, projetos, automação, operação, qualidade, segurança e saúde, meio ambiente, administrativa e comercial. 
                    </p>
                    <p class="lead text-muted">
                        Nosso portfólio de cursos está sempre em crescimento objetivando atender às demandas do mercado. Dispomos hoje de uma equipe cadastrada de 160 instrutores, todos profissionais legalmente habilitados e de comprovada experiência no mercado. Acesse as categorias seguintes para conhecer nossos cursos principais. Para maiores informações sobre um determinado curso, os próximos eventos abertos ou outras demandas de sua empresa, entre em contato conosco. Conhecendo sua necessidade nós poderemos ver como ajudá-lo da melhor forma.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4">
            <?php if(count($treinamentos) > 0): ?>
                <?php foreach($treinamentos as $t): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-treinamento h-100 d-flex flex-column">
                        <div class="icon-header">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="card-body p-4 flex-grow-1">
                            <div class="mb-2">
                              <!--  <span class="badge badge-cat">
                                    <?php echo $t['nome_categoria'] ?? 'Sem Categoria'; ?>
                                </span> -->
                            </div>
                            <h4 class="fw-bold"><?php echo $t['nome']; ?></h4>
                            <p class="text-muted small">
                                <?php echo substr(strip_tags($t['texto']), 0, 120); ?>...
                            </p>
                        </div>
                        <div class="p-4 pt-0">
                            <a href="treinamento-detalhes/<?php echo $t['url']; ?>" class="btn btn-faber">SABER MAIS</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Nenhum treinamento disponível no momento.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>