<?php
// ============ INÍCIO - CONFIGURAÇÃO ============
session_start();
// DEBUG - Adicione no topo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORREÇÃO: O arquivo está em paginas/conteudo/, conexao.php está em config/
// Precisamos voltar DUAS pastas: ../../config/conexao.php
include('../../config/conexao.php');

$id_user = 1;

// Verificar se o parâmetro 'id' foi passado via GET
if (!isset($_GET['id'])) {
    $_SESSION['mensagem'] = "❌ ID do agendamento não informado!";
    // CORREÇÃO: Voltar para HOME.PHP (página principal com agendamentos)
    header("Location: ../../paginas/home.php");
    exit();
}

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

// Buscar os dados do agendamento
$select = "SELECT * FROM tb_agendamentos WHERE id_agendamento = :id AND id_user = :user";
try {
    $resultado = $conect->prepare($select);
    $resultado->bindParam(':id', $id, PDO::PARAM_INT);
    $resultado->bindParam(':user', $id_user, PDO::PARAM_INT);
    $resultado->execute();

    $contar = $resultado->rowCount();
    if ($contar > 0) {
        $agendamento = $resultado->fetch(PDO::FETCH_OBJ);
    } else {
        $_SESSION['mensagem'] = "❌ Agendamento não encontrado!";
        // CORREÇÃO: Voltar para HOME.PHP
        header("Location: ../../paginas/home.php");
        exit();
    }
} catch (PDOException $e) {
    die("<div style='color:red;padding:20px;'><strong>ERRO AO BUSCAR DADOS:</strong> " . $e->getMessage() . "</div>");
}

// ============ PROCESSAR ATUALIZAÇÃO ============
if (isset($_POST['upAgendamento'])) {
    // DEBUG DETALHADO
    echo "<div style='background:blue;color:white;padding:20px;margin:20px;'>";
    echo "<h3>🔍 DEBUG DETALHADO</h3>";
    echo "<p>ID do agendamento: <strong>$id</strong></p>";
    echo "<p>ID do usuário: <strong>$id_user</strong></p>";
    echo "<p>Dados recebidos:</p>";
    echo "<pre>" . print_r($_POST, true) . "</pre>";
    echo "</div>";
    
    $filme = $_POST['filme'] ?? '';
    $genero = $_POST['genero'] ?? '';
    $classificacao = $_POST['classificacao'] ?? '';
    $horario = $_POST['horario'] ?? '';
    $duracao = $_POST['duracao'] ?? 0;
    $cinema = $_POST['cinema'] ?? '';
    $nome_usuario = $_POST['nome_usuario'] ?? '';
    
    try {
        // Verificar se o novo horário já existe
        $verificar = "SELECT COUNT(*) as total FROM tb_agendamentos 
                      WHERE id_user = :user 
                      AND nome_filme = :filme 
                      AND horario = :horario 
                      AND cinema = :cinema
                      AND id_agendamento != :id";
        
        $check = $conect->prepare($verificar);
        $check->bindParam(':user', $id_user);
        $check->bindParam(':filme', $filme);
        $check->bindParam(':horario', $horario);
        $check->bindParam(':cinema', $cinema);
        $check->bindParam(':id', $id);
        $check->execute();
        $resultado_check = $check->fetch(PDO::FETCH_OBJ);
        
        if ($resultado_check->total > 0) {
            $mensagem_erro = "⚠️ Este horário já está agendado para este filme no mesmo cinema!";
        } else {
            // Atualizar o agendamento
            $update = "UPDATE tb_agendamentos SET 
                      nome_filme = :filme,
                      genero = :genero,
                      classificacao = :classificacao,
                      horario = :horario,
                      duracao = :duracao,
                      cinema = :cinema,
                      nome_usuario = :nome_usuario
                      WHERE id_agendamento = :id AND id_user = :user";
            
            echo "<!-- DEBUG: Consulta UPDATE: $update -->";
            echo "<!-- DEBUG: ID: $id, User: $id_user, Filme: $filme -->";
            
            $result = $conect->prepare($update);
            $result->bindParam(':id', $id, PDO::PARAM_INT);
            $result->bindParam(':user', $id_user, PDO::PARAM_INT);
            $result->bindParam(':filme', $filme, PDO::PARAM_STR);
            $result->bindParam(':genero', $genero, PDO::PARAM_STR);
            $result->bindParam(':classificacao', $classificacao, PDO::PARAM_STR);
            $result->bindParam(':horario', $horario, PDO::PARAM_STR);
            $result->bindParam(':duracao', $duracao, PDO::PARAM_INT);
            $result->bindParam(':cinema', $cinema, PDO::PARAM_STR);
            $result->bindParam(':nome_usuario', $nome_usuario, PDO::PARAM_STR);
            
            if ($result->execute()) {
                echo "<div style='background:green;color:white;padding:20px;'>✅ UPDATE EXECUTADO!</div>";
                $_SESSION['mensagem'] = "✅ Agendamento atualizado com sucesso!";
                // CORREÇÃO: Redirecionar para HOME.PHP (página principal)
                echo '<script>
                    window.location.href = "../../paginas/home.php";
                </script>';
                exit();
            } else {
                echo "<div style='background:red;color:white;padding:20px;'>❌ UPDATE FALHOU!</div>";
                $error = $result->errorInfo();
                echo "<div style='background:darkred;color:white;padding:20px;'>";
                echo "<h4>Erro SQL:</h4>";
                echo "<pre>" . print_r($error, true) . "</pre>";
                echo "</div>";
                $mensagem_erro = "❌ Erro ao atualizar o agendamento!";
            }
        }
    } catch (PDOException $e) {
        $mensagem_erro = "❌ Erro: " . $e->getMessage();
    }
}

// DEBUG para ver se o formulário foi enviado (mantenha no topo do HTML)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div style='background:orange;color:black;padding:20px;'>";
    echo "<h3>📨 FORMULÁRIO ENVIADO VIA POST</h3>";
    echo "<p>Dados: " . print_r($_POST, true) . "</p>";
    echo "</div>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Agendamento - Sistema de Filmes</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            color: #fff;
            min-height: 100vh;
            padding: 20px;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .card-glass {
            background: rgba(30, 41, 59, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .input-modern {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: white;
            border-radius: 10px;
            padding: 14px 18px;
            width: 100%;
            margin-bottom: 20px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .input-modern:focus {
            background: rgba(15, 23, 42, 1);
            border-color: #8b5cf6;
            color: white;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.25);
            outline: none;
            transform: translateY(-2px);
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);
            border: none;
            color: white;
            font-weight: 700;
            padding: 16px 32px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 17px;
            width: 100%;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .btn-gradient:hover {
            background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 100%);
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(139, 92, 246, 0.4);
        }
        
        .btn-voltar {
            background: rgba(108, 117, 125, 0.9);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-bottom: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-voltar:hover {
            background: rgba(108, 117, 125, 1);
            color: white;
            text-decoration: none;
            transform: translateX(-5px);
        }
        
        .alert {
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
        }
        
        .alert-danger {
            background: rgba(239, 68, 68, 0.15);
            border-color: rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }
        
        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            border-color: rgba(34, 197, 94, 0.3);
            color: #86efac;
        }
        
        .info-box {
            background: rgba(15, 23, 42, 0.7);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid #8b5cf6;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        h1 {
            color: #ffffff;
            font-size: 2.8rem;
            margin-bottom: 15px;
            text-align: center;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        h2, h3 {
            color: #ffffff;
            font-weight: 700;
        }
        
        h3 {
            font-size: 1.5rem;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        label {
            color: #e2e8f0;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
            font-size: 1rem;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }
        
        .col-md-6, .col-md-8, .col-md-4 {
            padding: 0 15px;
            box-sizing: border-box;
        }
        
        .col-md-6 { width: 50%; }
        .col-md-8 { width: 66.66%; }
        .col-md-4 { width: 33.33%; }
        
        @media (max-width: 768px) {
            .col-md-6, .col-md-8, .col-md-4 {
                width: 100%;
            }
            
            .container {
                padding: 15px;
            }
            
            h1 {
                font-size: 2.2rem;
            }
        }
        
        .info-item {
            margin-bottom: 18px;
            padding-bottom: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #94a3b8;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        
        .info-value {
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 600;
            margin-left: 24px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mb-4 {
            margin-bottom: 30px;
        }
        
        .mr-2 {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Botão Voltar - CORRIGIDO para home.php -->
        <a href="../../paginas/home.php" class="btn-voltar">
            <i class="fas fa-arrow-left mr-2"></i> Voltar para Agendamentos
        </a>
        
        <!-- Título -->
        <div class="text-center mb-4">
            <h1>
                <i class="fas fa-edit mr-2"></i>Editar Agendamento
            </h1>
            <p style="color: #c7d2fe; font-size: 1.2rem; margin-top: 10px;">
                Atualize as informações do seu agendamento
            </p>
        </div>
        
        <!-- Mensagens de Erro/Sucesso -->
        <?php if (isset($mensagem_erro)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle mr-2"></i><?php echo $mensagem_erro; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['mensagem'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle mr-2"></i><?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <!-- Formulário de Edição -->
            <div class="col-md-8">
                <div class="card-glass">
                    <h3>
                        <i class="fas fa-edit mr-2"></i>Formulário de Edição
                    </h3>
                    
                    <form method="POST" action="">
                        <!-- Campo Filme -->
                        <div>
                            <label for="filme">
                                <i class="fas fa-film mr-2" style="color: #60a5fa;"></i>Filme
                            </label>
                            <input type="text" class="input-modern" name="filme" id="filme" required 
                                   value="<?php echo htmlspecialchars($agendamento->nome_filme); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Campo Gênero -->
                                <div>
                                    <label for="genero">
                                        <i class="fas fa-theater-masks mr-2" style="color: #a78bfa;"></i>Gênero
                                    </label>
                                    <select class="input-modern" name="genero" id="genero" required>
                                        <option value="">Selecione o gênero</option>
                                        <option value="Ação" <?php echo $agendamento->genero == 'Ação' ? 'selected' : ''; ?>>Ação</option>
                                        <option value="Aventura" <?php echo $agendamento->genero == 'Aventura' ? 'selected' : ''; ?>>Aventura</option>
                                        <option value="Comédia" <?php echo $agendamento->genero == 'Comédia' ? 'selected' : ''; ?>>Comédia</option>
                                        <option value="Drama" <?php echo $agendamento->genero == 'Drama' ? 'selected' : ''; ?>>Drama</option>
                                        <option value="Ficção Científica" <?php echo $agendamento->genero == 'Ficção Científica' ? 'selected' : ''; ?>>Ficção Científica</option>
                                        <option value="Terror" <?php echo $agendamento->genero == 'Terror' ? 'selected' : ''; ?>>Terror</option>
                                        <option value="Romance" <?php echo $agendamento->genero == 'Romance' ? 'selected' : ''; ?>>Romance</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <!-- Campo Classificação -->
                                <div>
                                    <label for="classificacao">
                                        <i class="fas fa-star mr-2" style="color: #fbbf24;"></i>Classificação
                                    </label>
                                    <select class="input-modern" name="classificacao" id="classificacao" required>
                                        <option value="">Selecione a classificação</option>
                                        <option value="Livre" <?php echo $agendamento->classificacao == 'Livre' ? 'selected' : ''; ?>>Livre</option>
                                        <option value="10 anos" <?php echo $agendamento->classificacao == '10 anos' ? 'selected' : ''; ?>>10 anos</option>
                                        <option value="12 anos" <?php echo $agendamento->classificacao == '12 anos' ? 'selected' : ''; ?>>12 anos</option>
                                        <option value="14 anos" <?php echo $agendamento->classificacao == '14 anos' ? 'selected' : ''; ?>>14 anos</option>
                                        <option value="16 anos" <?php echo $agendamento->classificacao == '16 anos' ? 'selected' : ''; ?>>16 anos</option>
                                        <option value="18 anos" <?php echo $agendamento->classificacao == '18 anos' ? 'selected' : ''; ?>>18 anos</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Campo Horário -->
                                <div>
                                    <label for="horario">
                                        <i class="fas fa-clock mr-2" style="color: #f472b6;"></i>Horário
                                    </label>
                                    <input type="time" class="input-modern" name="horario" id="horario" required 
                                           value="<?php echo date('H:i', strtotime($agendamento->horario)); ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <!-- Campo Duração -->
                                <div>
                                    <label for="duracao">
                                        <i class="fas fa-hourglass-half mr-2" style="color: #34d399;"></i>Duração (minutos)
                                    </label>
                                    <input type="number" class="input-modern" name="duracao" id="duracao" required 
                                           value="<?php echo $agendamento->duracao; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Campo Cinema -->
                        <div>
                            <label for="cinema">
                                <i class="fas fa-building mr-2" style="color: #f59e0b;"></i>Cinema
                            </label>
                            <select class="input-modern" name="cinema" id="cinema" required>
                                <option value="">Selecione o cinema</option>
                                <option value="Cinema Shopping Center" <?php echo $agendamento->cinema == 'Cinema Shopping Center' ? 'selected' : ''; ?>>Cinema Shopping Center</option>
                                <option value="Cineplex Park" <?php echo $agendamento->cinema == 'Cineplex Park' ? 'selected' : ''; ?>>Cineplex Park</option>
                                <option value="MovieMax Downtown" <?php echo $agendamento->cinema == 'MovieMax Downtown' ? 'selected' : ''; ?>>MovieMax Downtown</option>
                                <option value="Arte & Cinema" <?php echo $agendamento->cinema == 'Arte & Cinema' ? 'selected' : ''; ?>>Arte & Cinema</option>
                            </select>
                        </div>
                        
                        <!-- Campo Nome do Usuário -->
                        <div>
                            <label for="nome_usuario">
                                <i class="fas fa-user mr-2" style="color: #ec4899;"></i>Seu Nome
                            </label>
                            <input type="text" class="input-modern" name="nome_usuario" id="nome_usuario" required 
                                   value="<?php echo htmlspecialchars($agendamento->nome_usuario); ?>">
                        </div>
                        
                        <!-- Botão Salvar - Como botão -->
                        <button type="submit" name="upAgendamento" class="btn-gradient">
                            <i class="fas fa-save mr-2"></i>SALVAR ALTERAÇÕES
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Informações do Agendamento -->
            <div class="col-md-4">
                <div class="card-glass">
                    <h3>
                        <i class="fas fa-info-circle mr-2"></i>Detalhes Atuais
                    </h3>
                    
                    <div class="info-box">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-film" style="color: #60a5fa;"></i>Filme
                            </div>
                            <div class="info-value"><?php echo htmlspecialchars($agendamento->nome_filme); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-theater-masks" style="color: #a78bfa;"></i>Gênero
                            </div>
                            <div class="info-value"><?php echo htmlspecialchars($agendamento->genero); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-star" style="color: #fbbf24;"></i>Classificação
                            </div>
                            <div class="info-value"><?php echo htmlspecialchars($agendamento->classificacao); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-clock" style="color: #f472b6;"></i>Horário
                            </div>
                            <div class="info-value"><?php echo date('H:i', strtotime($agendamento->horario)); ?>h</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-hourglass-half" style="color: #34d399;"></i>Duração
                            </div>
                            <div class="info-value"><?php echo $agendamento->duracao; ?> minutos</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-building" style="color: #f59e0b;"></i>Cinema
                            </div>
                            <div class="info-value"><?php echo htmlspecialchars($agendamento->cinema); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-user" style="color: #ec4899;"></i>Nome
                            </div>
                            <div class="info-value"><?php echo htmlspecialchars($agendamento->nome_usuario); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="far fa-calendar" style="color: #94a3b8;"></i>Data do Agendamento
                            </div>
                            <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($agendamento->data_agendamento)); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Comente este script temporariamente para testar
    /*
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const submitBtn = form.querySelector('button[type="submit"]');
        
        form.addEventListener('submit', function(e) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> SALVANDO...';
        });
    });
    */
    </script>
</body>
</html>