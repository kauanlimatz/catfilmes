<?php
// ============ VERIFICAR ID ============
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<script>alert('ID do agendamento não especificado!'); window.location.href='../home.php?acao=relatorio';</script>");
}

$id_agendamento = intval($_GET['id']);

// ============ CONEXÃO COM BANCO ============
try {
    $conect = new PDO("mysql:host=localhost;dbname=filmes25;charset=utf8mb4", "root", "knlima");
    $conect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div style='padding:20px;color:red;'>
        <h3>Erro de Conexão</h3>
        <p>" . $e->getMessage() . "</p>
        <a href='../home.php?acao=relatorio'>Voltar</a>
        </div>");
}

// ============ BUSCAR AGENDAMENTO ============
try {
    $select = "SELECT * FROM tb_agendamentos WHERE id_agendamento = :id";
    $result = $conect->prepare($select);
    $result->bindParam(':id', $id_agendamento, PDO::PARAM_INT);
    $result->execute();
    $agendamento = $result->fetch(PDO::FETCH_OBJ);
    
    if (!$agendamento) {
        die("<script>alert('Agendamento não encontrado!'); window.location.href='../home.php?acao=relatorio';</script>");
    }
    
} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}

// Formatar datas
$data_formatada = date('d/m/Y', strtotime($agendamento->data_agendamento));
$hora_formatada = date('H:i', strtotime($agendamento->horario));
$data_emissao = date('d/m/Y H:i:s');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresso - <?php echo htmlspecialchars($agendamento->nome_filme); ?></title>
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .ticket-container {
            max-width: 400px;
            width: 100%;
        }
        
        .ticket {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }
        
        /* Linha de corte pontilhada */
        .ticket::before {
            content: "";
            position: absolute;
            left: 20px;
            right: 20px;
            height: 2px;
            background: repeating-linear-gradient(
                90deg,
                #8b5cf6,
                #8b5cf6 10px,
                transparent 10px,
                transparent 20px
            );
            top: 180px;
            z-index: 10;
        }
        
        .ticket-header {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .ticket-header::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        }
        
        .cinema-logo {
            font-size: 3rem;
            margin-bottom: 10px;
            display: block;
        }
        
        .cinema-name {
            font-size: 2rem;
            font-weight: 900;
            letter-spacing: 2px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .ticket-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            letter-spacing: 1px;
        }
        
        .ticket-body {
            padding: 30px;
        }
        
        .movie-title {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px dashed #e2e8f0;
        }
        
        .movie-title h2 {
            color: #1e293b;
            font-weight: 800;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }
        
        .movie-meta {
            color: #64748b;
            font-size: 1rem;
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .detail-card {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
            border-left: 4px solid #8b5cf6;
            transition: all 0.3s ease;
        }
        
        .detail-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1);
        }
        
        .detail-label {
            color: #64748b;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .detail-value {
            color: #1e293b;
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        .barcode-container {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 2px dashed #cbd5e1;
        }
        
        .barcode {
            font-family: 'Libre Barcode 128', cursive;
            font-size: 40px;
            letter-spacing: 2px;
            color: #1e293b;
            margin-bottom: 10px;
            line-height: 1;
        }
        
        .ticket-code {
            font-family: monospace;
            background: #f1f5f9;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 1.3rem;
            letter-spacing: 2px;
            color: #8b5cf6;
            font-weight: 900;
            display: inline-block;
            margin-top: 10px;
            border: 2px dashed #c4b5fd;
        }
        
        .footer-note {
            text-align: center;
            color: #64748b;
            font-size: 0.85rem;
            margin-top: 20px;
            line-height: 1.5;
            padding: 15px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        
        .controls {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
        }
        
        .btn-control {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            border: none;
            padding: 14px 35px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .btn-control:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
            color: white;
            text-decoration: none;
        }
        
        .btn-print {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }
        
        .btn-back {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
        }
        
        .emission-info {
            text-align: center;
            color: #94a3b8;
            font-size: 0.8rem;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #cbd5e1;
        }
        
        /* Estilos para impressão */
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            
            .ticket {
                box-shadow: none !important;
                margin: 0 !important;
                border: none !important;
            }
            
            .controls {
                display: none !important;
            }
            
            .ticket::before {
                display: none !important;
            }
            
            .btn-control {
                display: none !important;
            }
            
            .footer-note {
                border: 1px solid #ddd !important;
            }
        }
    </style>
    
    <!-- Fonte para código de barras -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+128&display=swap" rel="stylesheet">
</head>
<body>
    <div class="ticket-container">
        <div class="ticket">
            <div class="ticket-header">
                <span class="cinema-logo">🎬</span>
                <h1 class="cinema-name">CINEMA VIP</h1>
                <p class="ticket-subtitle">INGRESSO VÁLIDO</p>
            </div>
            
            <div class="ticket-body">
                <div class="movie-title">
                    <h2><?php echo htmlspecialchars($agendamento->nome_filme); ?></h2>
                    <div class="movie-meta">
                        <i class="fas fa-tags"></i> <?php echo htmlspecialchars($agendamento->genero); ?> | 
                        <i class="fas fa-star"></i> <?php echo htmlspecialchars($agendamento->classificacao); ?>
                    </div>
                </div>
                
                <div class="details-grid">
                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="far fa-calendar" style="color: #60a5fa;"></i> DATA
                        </div>
                        <div class="detail-value"><?php echo $data_formatada; ?></div>
                    </div>
                    
                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="far fa-clock" style="color: #f472b6;"></i> HORÁRIO
                        </div>
                        <div class="detail-value"><?php echo $hora_formatada; ?></div>
                    </div>
                    
                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="fas fa-map-marker-alt" style="color: #f59e0b;"></i> CINEMA
                        </div>
                        <div class="detail-value"><?php echo htmlspecialchars($agendamento->cinema); ?></div>
                    </div>
                    
                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="fas fa-hourglass-half" style="color: #34d399;"></i> DURAÇÃO
                        </div>
                        <div class="detail-value"><?php echo $agendamento->duracao; ?> minutos</div>
                    </div>
                    
                    <div class="detail-card full-width">
                        <div class="detail-label">
                            <i class="fas fa-user" style="color: #8b5cf6;"></i> CLIENTE
                        </div>
                        <div class="detail-value"><?php echo htmlspecialchars($agendamento->nome_usuario); ?></div>
                    </div>
                </div>
                
                <!-- Código do ingresso -->
                <div class="barcode-container">
                    <div class="barcode">
                        ||| || ||| || ||| || ||| || ||| || ||| || ||| || |||
                    </div>
                    <div class="ticket-code">
                        COD: ING-<?php echo str_pad($agendamento->id_agendamento, 6, '0', STR_PAD_LEFT); ?>
                    </div>
                </div>
                
                <div class="footer-note">
                    <i class="fas fa-info-circle" style="color: #3b82f6;"></i>
                    Apresente este ingresso na entrada do cinema.<br>
                    <i class="fas fa-clock" style="color: #f59e0b;"></i>
                    Chegue com 30 minutos de antecedência.<br>
                    <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i>
                    Válido apenas para a sessão especificada.
                </div>
                
                <div class="emission-info">
                    <i class="fas fa-file-contract"></i>
                    Emitido em: <?php echo $data_emissao; ?>
                </div>
            </div>
        </div>
        
        <!-- Botões de controle -->
        <div class="controls">
            <button onclick="window.print()" class="btn-control btn-print">
                <i class="fas fa-print"></i> Imprimir Ingresso
            </button>
            <a href="../home.php?acao=relatorio" class="btn-control btn-back">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <script>
        // Adicionar efeito de brilho ao carregar
        document.addEventListener('DOMContentLoaded', function() {
            const ticket = document.querySelector('.ticket');
            ticket.style.animation = 'glow 2s ease-in-out';
            
            // Criar estilo para animação
            const style = document.createElement('style');
            style.textContent = `
                @keyframes glow {
                    0% { box-shadow: 0 0 0px rgba(139, 92, 246, 0); }
                    50% { box-shadow: 0 0 30px rgba(139, 92, 246, 0.4); }
                    100% { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
                }
            `;
            document.head.appendChild(style);
        });
        
        // Configurar impressão
        function imprimirIngresso() {
            window.print();
        }
    </script>
</body>
</html>