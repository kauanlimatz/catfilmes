<?php
// ============ CONEXÃO COM BANCO ============
try {
    $conect = new PDO("mysql:host=localhost;dbname=filmes25;charset=utf8mb4", "root", "knlima");
    $conect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

$id_user = 1;

// ============ BUSCAR TODOS AGENDAMENTOS ============
try {
    $select = "SELECT * FROM tb_agendamentos WHERE id_user = :id_user ORDER BY data_agendamento DESC";
    $result = $conect->prepare($select);
    $result->bindParam(':id_user', $id_user, PDO::PARAM_INT);
    $result->execute();
    $agendamentos = $result->fetchAll(PDO::FETCH_OBJ);
    
    if (count($agendamentos) == 0) {
        die("<script>alert('Nenhum agendamento encontrado!'); window.location.href='../home.php?acao=relatorio';</script>");
    }
    
} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}

$data_emissao = date('d/m/Y H:i:s');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todos os Ingressos</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            padding: 30px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            padding: 40px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 3px solid #8b5cf6;
        }
        
        .header h1 {
            color: #8b5cf6;
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 15px;
        }
        
        .header p {
            color: #64748b;
            font-size: 1.2rem;
        }
        
        .stats-box {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px dashed #cbd5e1;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            text-align: center;
        }
        
        .stat-item {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 900;
            color: #8b5cf6;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #64748b;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .tickets-container {
            margin-top: 40px;
        }
        
        .section-title {
            color: #1e293b;
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .tickets-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
        
        @media (max-width: 768px) {
            .tickets-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 20px;
            }
        }
        
        .ticket-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .ticket-card:hover {
            transform: translateY(-5px);
            border-color: #8b5cf6;
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.15);
        }
        
        .ticket-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(to bottom, #8b5cf6, #7c3aed);
        }
        
        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .ticket-number {
            background: #8b5cf6;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.1rem;
        }
        
        .movie-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 5px;
        }
        
        .movie-info {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }
        
        .ticket-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .detail-icon {
            color: #8b5cf6;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }
        
        .detail-text {
            color: #475569;
            font-size: 0.95rem;
            font-weight: 600;
        }
        
        .ticket-code {
            background: #f8fafc;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-top: 15px;
            font-family: monospace;
            font-size: 1.1rem;
            color: #8b5cf6;
            font-weight: 700;
            letter-spacing: 1px;
            border: 1px dashed #c4b5fd;
        }
        
        .controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            padding-top: 40px;
            border-top: 2px solid #e2e8f0;
        }
        
        .btn-control {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .btn-control:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.3);
            color: white;
            text-decoration: none;
        }
        
        .btn-print {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }
        
        .btn-back {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
        }
        
        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 0.9rem;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Estilos para impressão */
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            
            .container {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 20px !important;
            }
            
            .controls {
                display: none !important;
            }
            
            .btn-control {
                display: none !important;
            }
            
            .ticket-card {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
    
    <!-- Fonte para código de barras -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+128&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-ticket-alt"></i> TODOS OS INGRESSOS</h1>
            <p>Resumo de todos os seus agendamentos</p>
        </div>
        
        <div class="stats-box">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-icon" style="color: #8b5cf6;"><i class="fas fa-ticket-alt"></i></span>
                    <div class="stat-value"><?php echo count($agendamentos); ?></div>
                    <div class="stat-label">Total de Ingressos</div>
                </div>
                
                <div class="stat-item">
                    <?php
                    $agora = new DateTime();
                    $agendados = 0;
                    $realizados = 0;
                    
                    foreach ($agendamentos as $agendamento) {
                        $data_sessao = date('Y-m-d', strtotime($agendamento->data_agendamento));
                        $data_hora_sessao = $data_sessao . ' ' . $agendamento->horario;
                        $sessao_dt = new DateTime($data_hora_sessao);
                        
                        if ($sessao_dt > $agora) {
                            $agendados++;
                        } else {
                            $realizados++;
                        }
                    }
                    ?>
                    <span class="stat-icon" style="color: #10b981;"><i class="fas fa-clock"></i></span>
                    <div class="stat-value"><?php echo $agendados; ?></div>
                    <div class="stat-label">Agendados</div>
                </div>
                
                <div class="stat-item">
                    <span class="stat-icon" style="color: #3b82f6;"><i class="fas fa-check-circle"></i></span>
                    <div class="stat-value"><?php echo $realizados; ?></div>
                    <div class="stat-label">Realizados</div>
                </div>
            </div>
        </div>
        
        <div class="tickets-container">
            <h2 class="section-title"><i class="fas fa-list-ul"></i> Lista de Ingressos</h2>
            
            <div class="tickets-grid">
                <?php
                $cont = 1;
                foreach ($agendamentos as $agendamento):
                    $data_formatada = date('d/m/Y', strtotime($agendamento->data_agendamento));
                    $hora_formatada = date('H:i', strtotime($agendamento->horario));
                    
                    // Verificar status
                    $agora = new DateTime();
                    $data_sessao = date('Y-m-d', strtotime($agendamento->data_agendamento));
                    $data_hora_sessao = $data_sessao . ' ' . $agendamento->horario;
                    $sessao_dt = new DateTime($data_hora_sessao);
                    
                    if ($sessao_dt > $agora) {
                        $status = "Agendado";
                        $status_color = "#10b981";
                        $status_icon = "fa-clock";
                    } else {
                        $status = "Realizado";
                        $status_color = "#3b82f6";
                        $status_icon = "fa-check-circle";
                    }
                ?>
                <div class="ticket-card">
                    <div class="ticket-header">
                        <div class="ticket-number"><?php echo $cont++; ?></div>
                        <span style="background: <?php echo $status_color; ?>20; color: <?php echo $status_color; ?>; padding: 6px 15px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">
                            <i class="fas <?php echo $status_icon; ?>"></i> <?php echo $status; ?>
                        </span>
                    </div>
                    
                    <div class="movie-title"><?php echo htmlspecialchars($agendamento->nome_filme); ?></div>
                    <div class="movie-info">
                        <i class="fas fa-tags"></i> <?php echo htmlspecialchars($agendamento->genero); ?> | 
                        <i class="fas fa-star"></i> <?php echo htmlspecialchars($agendamento->classificacao); ?> | 
                        <i class="fas fa-hourglass-half"></i> <?php echo $agendamento->duracao; ?>min
                    </div>
                    
                    <div class="ticket-details">
                        <div class="detail-item">
                            <span class="detail-icon"><i class="far fa-calendar"></i></span>
                            <span class="detail-text"><?php echo $data_formatada; ?></span>
                        </div>
                        
                        <div class="detail-item">
                            <span class="detail-icon"><i class="far fa-clock"></i></span>
                            <span class="detail-text"><?php echo $hora_formatada; ?></span>
                        </div>
                        
                        <div class="detail-item">
                            <span class="detail-icon"><i class="fas fa-map-marker-alt"></i></span>
                            <span class="detail-text"><?php echo htmlspecialchars($agendamento->cinema); ?></span>
                        </div>
                        
                        <div class="detail-item">
                            <span class="detail-icon"><i class="fas fa-user"></i></span>
                            <span class="detail-text"><?php echo htmlspecialchars($agendamento->nome_usuario); ?></span>
                        </div>
                    </div>
                    
                    <div class="ticket-code">
                        COD: ING-<?php echo str_pad($agendamento->id_agendamento, 6, '0', STR_PAD_LEFT); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="footer">
            <i class="fas fa-file-contract"></i> Documento emitido em: <?php echo $data_emissao; ?><br>
            <small>Para imprimir, use o botão abaixo ou Ctrl+P</small>
        </div>
        
        <div class="controls">
            <button onclick="window.print()" class="btn-control btn-print">
                <i class="fas fa-print"></i> Imprimir Todos
            </button>
            <a href="../home.php?acao=relatorio" class="btn-control btn-back">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <script>
        // Auto-impressão opcional (descomente se quiser)
        // setTimeout(() => { window.print(); }, 1000);
        
        // Configurar impressão
        function imprimirTodos() {
            window.print();
        }
        
        // Adicionar efeito de brilho ao carregar
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.container');
            container.style.animation = 'fadeIn 1s ease-in-out';
            
            // Criar estilo para animação
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fadeIn {
                    0% { opacity: 0; transform: translateY(20px); }
                    100% { opacity: 1; transform: translateY(0); }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>