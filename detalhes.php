<?php
// 1. O Identificador já foi definido no index.php (contém o slug)
if (empty($identificador)) {
    echo "Selecione um curso.";
    exit;
}

// 2. Busca no banco usando a tabela 'cursos' e os nomes de colunas atualizados
// Forçamos o charset UTF8 para evitar erros de acentuação na exibição
$pdo->exec("SET NAMES utf8");

$stmt = $pdo->prepare("
    SELECT c.*, cat.nome as nome_categoria 
    FROM cursos c 
    LEFT JOIN categorias cat ON c.categoria = cat.id 
    WHERE c.url = ? AND c.status = 1
");
$stmt->execute([$identificador]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$c) {
    // Se não encontrar o curso na tabela 'cursos', exibe 404
    include '404.php';
    exit;
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $c['titulo']; ?> | FaberTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary: #FFCC00; --dark: #000; }
        body { font-family: 'Inter', sans-serif; background-color: #fdfdfd; color: #333; }
        
        .navbar { background: var(--dark); padding: 15px 0; border-bottom: 3px solid var(--primary); }
        .navbar-brand { font-weight: 900; color: var(--primary) !important; }

        .page-header { 
            background: var(--dark); 
            color: #fff; 
            padding: 80px 0; 
            border-bottom: 10px solid var(--primary);
        }
        .breadcrumb-custom { color: var(--primary); font-weight: 800; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }

        .content-card { background: #fff; padding: 40px; border-radius: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .content-text { font-size: 1.15rem; line-height: 1.8; white-space: pre-wrap; }
        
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
        .autor-box { font-weight: 700; color: var(--primary); margin-bottom: 15px; display: block; }
    </style>
</head>

    <header class="page-header">
        <div class="container">
            <div class="breadcrumb-custom mb-3">
                <i class="fas fa-bookmark me-2"></i> <?php echo $c['nome_categoria'] ?? 'Curso Técnico'; ?>
            </div>
            <h1 class="display-3 fw-900 text-uppercase mb-0"><?php echo $c['titulo']; ?></h1>
        </div>
    </header>

    <main class="container py-5 mt-4">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="content-card">
                    <span class="autor-box text-uppercase">
                        <i class="fas fa-user-tie me-2"></i> Instrutor: <?php echo $c['autor']; ?>
                    </span>
                    <h4 class="fw-bold text-uppercase mb-4 border-start border-warning border-4 ps-3">Detalhes do Curso</h4>
                    
                    <div class="content-text text-muted">
                        <?php echo "<div>" . nl2br($c['conteudo']) . "</div>"; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-action shadow-lg">
                    <h3 class="fw-bold mb-4 text-warning">Capacite sua equipe!</h3>
                    <p class="mb-4">Este curso foi desenvolvido para fornecer capacitação técnica para o profissional da indústria.</p>
                    
                    <ul class="list-unstyled mb-5">
                        <li class="mb-3"><i class="fas fa-certificate text-warning me-2"></i> Conteúdo Atualizado </li>
                        <li class="mb-3"><i class="fas fa-book-open text-warning me-2"></i> Material Didático</li>
                        <li class="mb-3"><i class="fas fa-clock text-warning me-2"></i> Certificado de Conclusão</li>
                        
                    </ul>

                    <a href="<?php echo url; ?>#contato" class="btn btn-faber w-100">Inscreva-se Agora</a>
                    
                    <div class="text-center mt-4 pt-4 border-top border-secondary">
                        <small class="d-block text-white-50">Dúvidas sobre o curso?</small>
                        <a href="https://wa.me/5581987125000" class="text-warning fw-bold text-decoration-none">
                            <i class="fab fa-whatsapp me-2"></i> WhatsApp FaberTech
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>