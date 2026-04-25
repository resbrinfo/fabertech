<?php
// Garantimos a conexão
if (!isset($pdo)) {
    include 'conexao.php';
}

try {
    // Ajustado: ON c.categoria = cat.id (conforme sua estrutura)
    $stmt_home = $pdo->query("
        SELECT c.*, cat.nome AS nome_categoria 
        FROM cursos c 
        LEFT JOIN categorias cat ON c.categoria = cat.id 
        WHERE c.status = 1
        ORDER BY c.id DESC LIMIT 6
    ");
    $cursos = $stmt_home->fetchAll();
} catch (PDOException $e) {
    // Caso haja erro, tentamos uma busca simples para não travar o site
    $stmt_home = $pdo->query("SELECT *, 'Treinamento' as nome_categoria FROM cursos WHERE status = 1 ORDER BY id DESC LIMIT 6");
    $cursos = $stmt_home->fetchAll();
}
?>

<header id="home" class="hero">
    <div class="container text-center text-lg-start">
        <div class="row">
            <div class="col-lg-7">
                <h1 class="mb-4 text-uppercase fw-900">TREINAMENTOS <span>PARA</span> RESULTADOS</h1>
                <p class="lead mb-5 text-white-50">Treinamentos corporativos e cursos especializados com foco em resultados práticos e alta performance profissional.</p>
                <a href="<?php echo url; ?>treinamentos" class="btn btn-warning btn-lg fw-bold">VER TREINAMENTOS</a>
            </div>
        </div>
    </div>
</header>

<section id="cursos" class="py-5 bg-light">
    <div class="container py-5">
        <h2 class="section-title text-uppercase fw-900 mb-5">Próximos Cursos</h2>
        <div class="row g-4">
    <?php foreach($cursos as $c): ?>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 card-curso">
            <div class="card-body p-4 d-flex flex-column">
                
                <div class="mb-2">
                    <span class="badge bg-warning text-dark text-uppercase fw-900" style="font-size: 0.7rem;">
                        <?php echo $c['nome_categoria'] ?? 'Treinamento'; ?>
                    </span>
                </div>

                <h4 class="fw-900 mb-3 text-dark">
                    <?php echo $c['titulo']; ?>
                </h4>

                <p class="text-muted small mb-4">
                    <?php 
                        // Ajustado para 'conteudo' ou 'conteúdo' conforme seu banco
                        $texto = $c['conteudo'] ?? $c['conteúdo'] ?? '';
                        echo mb_strimwidth(strip_tags($texto), 0, 100, "..."); 
                    ?>
                </p>

                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                    <small class="text-muted"><i class="fas fa-user-tie me-1"></i> <?php echo $c['autor']; ?></small>
                    <a href="detalhes/<?php echo $c['url']; ?>" class="btn btn-dark text-warning fw-bold btn-sm px-3">
                        VER DETALHES
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
    </div>
</section>

<section id="sobre" class="py-5 bg-white">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title fw-900 text-uppercase">Quem Somos</h2>
                <p class="lead">A Fabertech é referência em treinamentos de alta performance há mais de duas décadas.</p>
                <p class="text-muted">Nossa metodologia foca na prática real do mercado, garantindo que cada aluno saia pronto para enfrentar os desafios tecnológicos atuais.</p>
                <div class="row g-4 mt-4">
                    <div class="col-4 text-center">
                        <h2 class="fw-bold text-warning mb-0">20+</h2>
                        <small class="text-uppercase fw-bold">Anos</small>
                    </div>
                    <div class="col-4 text-center">
                        <h2 class="fw-bold text-warning mb-0">30k+</h2>
                        <small class="text-uppercase fw-bold">Alunos</small>
                    </div>
                    <div class="col-4 text-center">
                        <h2 class="fw-bold text-warning mb-0">500+</h2>
                        <small class="text-uppercase fw-bold">Cursos</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" class="img-fluid shadow-lg" alt="Equipe FaberTech">
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-dark text-white border-top border-warning border-5">
    <div class="container py-5 text-center">
        <h4 class="text-warning fw-bold text-uppercase mb-3">Nossa Credibilidade</h4>
        <h2 class="display-4 fw-900 mb-4 text-uppercase">Conheça as empresas que já trabalhamos</h2>
        <p class="lead mb-5 text-white-50">Atendemos as maiores indústrias e instituições do país com treinamentos técnicos de excelência.</p>
        <a href="<?php echo url; ?>nossos_clientes" class="btn btn-warning btn-lg px-5 py-3 fw-900 text-uppercase shadow">
            Ver Portfólio Completo
        </a>
    </div>
</section>

<section id="contato" class="py-5 bg-black text-white" style="background-color: #000;">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 class="fw-900 text-uppercase mb-4 text-warning">Fale Conosco</h2>
                <p class="text-white-50 mb-5">Escolha o canal de atendimento ou entre em uma de nossas listas de divulgação de cursos no WhatsApp.</p>
                
                <div class="mb-4">
                    <h5 class="fw-bold text-uppercase small text-warning">Contatos Diretos</h5>
                    <p class="mb-1"><i class="fas fa-phone text-warning me-3"></i> 81-3082.4339 / 81-9.8712.5000</p>
                    <p class="mb-1"><i class="fas fa-envelope text-warning me-3"></i> fabertechtreinamento@gmail.com</p>
                    <p><i class="fas fa-map-marker-alt text-warning me-3"></i> Rua Demócrito de Souza Filho, 335 – Salas 1005/1006 - Madalena – Recife – PE - CEP 50610-120</p>
                </div>

                <div class="mt-5">
                    <h5 class="fw-bold text-uppercase small text-warning mb-3">Redes Sociais</h5>
                    <a href="https://www.instagram.com/fabertechcursos" class="btn btn-outline-warning btn-sm me-2"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/in/mauricio-trindade-3797a32a/" class="btn btn-outline-warning btn-sm me-2"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://x.com/FabertechCursos" class="btn btn-outline-warning btn-sm"><i class="fab fa-twitter mx-2"></i></a>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-4 p-md-5 bg-dark shadow-lg border-start border-warning border-5" style="background-color: #111 !important;">
                    <h4 class="fw-900 text-uppercase mb-4 text-white">
                        <i class="fab fa-whatsapp text-success me-2"></i>Listas de divulgação
                    </h4>
                    <p class="small text-white-50 mb-4">Escolha o canal de atendimento ou entre em uma de nossas listas de divulgação de cursos no WhatsApp.</p>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <a href="https://chat.whatsapp.com/G368jRWQs752x3WBKJRLMX" target="_blank" class="btn btn-warning w-100 text-start py-3 px-4 fw-900 shadow">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-graduation-cap me-2 text-dark"></i> TODOS OS CURSOS</span>
                                    <i class="fas fa-external-link-alt small text-dark"></i>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a href="https://chat.whatsapp.com/GZMoovCo2QD15foBxpFOmC" target="_blank" class="btn btn-outline-light w-100 text-start py-3 px-3 small opacity-75">
                                <i class="fas fa-tools me-2 text-warning"></i> Manutenção Geral
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a href="https://chat.whatsapp.com/K64nsMV8zvz7eH7uUhF0nP" target="_blank" class="btn btn-outline-light w-100 text-start py-3 px-3 small opacity-75">
                                <i class="fas fa-bolt me-2 text-warning"></i> Manutenção Elétrica
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a href="https://chat.whatsapp.com/LBL5jtvijX9302HZNgC5wq" target="_blank" class="btn btn-outline-light w-100 text-start py-3 px-3 small opacity-75">
                                <i class="fas fa-cog me-2 text-warning"></i> Manutenção Mecânica
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a href="https://chat.whatsapp.com/Dp7iprbLKIP854DICHV1g6" target="_blank" class="btn btn-outline-light w-100 text-start py-3 px-3 small opacity-75">
                                <i class="fas fa-hard-hat me-2 text-warning"></i> Segurança (SST)
                            </a>
                        </div>

                        <div class="col-12">
                            <a href="https://chat.whatsapp.com/KcB4tWhdmpjDs3Tu2d1DGp" target="_blank" class="btn btn-outline-secondary w-100 text-start py-2 px-4 small">
                                <i class="fas fa-ellipsis-h me-2"></i> Outros (Produção, Qualidade...)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>