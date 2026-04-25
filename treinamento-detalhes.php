    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['nome']; ?> | FaberTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary: #FFCC00; --dark: #000; }
        body { font-family: 'Inter', sans-serif; background-color: #fdfdfd; color: #333; }
        
        /* Navbar Padrão */
        .navbar { background: var(--dark); padding: 15px 0; border-bottom: 3px solid var(--primary); }
        .navbar-brand { font-weight: 900; color: var(--primary) !important; }

        /* Header de Impacto */
        .page-header { 
            background: var(--dark); 
            color: #fff; 
            padding: 80px 0; 
            border-bottom: 10px solid var(--primary);
        }
        .breadcrumb-custom { color: var(--primary); font-weight: 800; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }

        /* Estilo do Conteúdo */
        .content-card { background: #fff; padding: 40px; border-radius: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .content-text { font-size: 1.15rem; line-height: 1.8; white-space: pre-wrap; }
        
        /* Sidebar de Ação */
        .sidebar-action { background: var(--dark); color: #fff; padding: 40px; position: sticky; top: 100px; }
        .btn-faber { 
            background: var(--primary); 
            color: var(--dark); 
            font-weight: 900; 
            border: none; 
            border-radius: 0; 
            padding: 15px; 
            transition: 0.3s;
            text-transform: uppercase;
        }
        .btn-faber:hover { background: #fff; color: var(--dark); }
    </style>

<?php
// Não precisa reconectar se a conexão já estiver no config.php incluído na index

// 1. O Identificador já foi definido no index.php
// Ele contém o slug (ex: seguranca-do-trabalho)
if (empty($identificador)) {
    // Se não houver slug, talvez você queira mostrar a listagem geral
    // ou redirecionar
    echo "Selecione um treinamento.";
    exit;
}

// 2. Busca no banco usando o $identificador que veio da URL
$stmt = $pdo->prepare("
    SELECT t.*, c.nome as nome_categoria 
    FROM treinamentos t 
    LEFT JOIN categoria_treinamentos c ON t.categoria_id = c.id 
    WHERE t.url = ?
");
$stmt->execute([$identificador]);
$t = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$t) {
    include '404.php';
    exit;
}

?>

    <header class="page-header">
        <div class="container">
            <div class="breadcrumb-custom mb-3">
              <!--  <i class="fas fa-bookmark me-2"></i> <?php echo $t['nome_categoria'] ?? 'Treinamento'; ?>-->
            </div>
            <h1 class="display-3 fw-900 text-uppercase mb-0"><?php echo $t['nome']; ?></h1>
        </div>
    </header>

    <main class="container py-5 mt-4">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="content-card">
                    <h4 class="fw-bold text-uppercase mb-4 border-start border-warning border-4 ps-3">CURSOS DISPONÍVEIS</h4>
                    <div class="content-text text-muted">

                        <?php echo "<div>" . nl2br($t['texto']) . "</div>";?>

                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-action shadow-lg">
                    <h3 class="fw-bold mb-4 text-warning">Treinamento “In company”</h3>
                    <p class="mb-4">Estes cursos podem ser oferecidos em turma aberta ao mercado ou fechada para sua empresa.</p>
                    
                    <ul class="list-unstyled mb-5">
                        <li class="mb-3"><i class="fas fa-check text-warning me-2"></i> Certificado </li>
                        <li class="mb-3"><i class="fas fa-check text-warning me-2"></i> Material Didático</li>
                        <li class="mb-3"><i class="fas fa-check text-warning me-2"></i> Customizações (Opcional)</li>
                    </ul>

                    <a href="<?php echo url?>#contato" class="btn btn-faber w-100">Solicitar Proposta</a>
                    
                    <div class="text-center mt-4 pt-4 border-top border-secondary">
                        <small class="d-block text-white-50">Dúvidas rápidas?</small>
                        <a href="https://wa.me/5581987125000" class="text-warning fw-bold text-decoration-none">
                            <i class="fab fa-whatsapp me-2"></i> WhatsApp FaberTech
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
