<?php
// NÃO precisa de session_start() porque já foi iniciado no header.php

// ============ CONEXÃO COM BANCO ============
try {
    $conect = new PDO("mysql:host=localhost;dbname=filmes25;charset=utf8mb4", "root", "knlima");
    $conect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div class='alert alert-danger m-3'>
        <h4><i class='fas fa-database'></i> Erro de Conexão</h4>
        <p><strong>Mensagem:</strong> " . $e->getMessage() . "</p>
        </div>");
}

$id_user = 1; // Ou $_SESSION['id_user'] se tiver login

// ============ BUSCAR AGENDAMENTOS ============
$agendamentos = [];
try {
    $select = "SELECT * FROM tb_agendamentos WHERE id_user = :id_user ORDER BY data_agendamento DESC";
    $result = $conect->prepare($select);
    $result->bindParam(':id_user', $id_user, PDO::PARAM_INT);
    $result->execute();
    $agendamentos = $result->fetchAll(PDO::FETCH_OBJ);
    
} catch (PDOException $e) {
    $erro_db = "Erro ao carregar agendamentos: " . $e->getMessage();
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); min-height: calc(100vh - 100px);">
    
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12 text-center">
                    <h1 style="color: #ffffff; font-weight: 800; margin: 20px 0 10px 0; font-size: 2.2rem;">
                        🎟️ GERADOR DE INGRESSOS
                    </h1>
                    <p style="color: #c7d2fe; font-size: 1.1rem;">
                        <i class="fas fa-info-circle mr-1"></i> Selecione um agendamento para gerar seu ingresso em PDF
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            
            <?php if (isset($erro_db)): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-ban"></i> Erro!</h5>
                <?php echo $erro_db; ?>
            </div>
            <?php endif; ?>
            
            <div class="card" style="border-radius: 15px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(30, 41, 59, 0.95); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);">
                
                <div class="card-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 15px 15px 0 0;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title" style="color: #ffffff; font-weight: 700;">
                            <i class="fas fa-calendar-alt mr-2"></i> Meus Agendamentos
                        </h3>
                        <span class="badge badge-pill" style="background: rgba(255,255,255,0.2); color: white; font-size: 1rem; padding: 8px 15px;">
                            <i class="fas fa-file-pdf mr-1"></i> <?php echo count($agendamentos); ?> PDF(s)
                        </span>
                    </div>
                </div>
                
                <div class="card-body" style="padding: 25px;">
                    
                    <?php if (count($agendamentos) > 0): ?>
                    
                    <div class="table-responsive">
                        <table class="table table-hover" style="color: #ffffff; margin-bottom: 0;">
                            <thead>
                                <tr style="background: rgba(139, 92, 246, 0.25);">
                                    <th style="width: 5%; text-align:center;">#</th>
                                    <th style="width: 30%;">Filme</th>
                                    <th style="width: 20%;">Data/Horário</th>
                                    <th style="width: 20%;">Cinema</th>
                                    <th style="width: 10%; text-align:center;">Status</th>
                                    <th style="width: 15%; text-align:center;">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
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
                                        $status_bg = "rgba(16, 185, 129, 0.2)";
                                        $status_icon = "fa-clock";
                                    } else {
                                        $status = "Realizado";
                                        $status_color = "#3b82f6";
                                        $status_bg = "rgba(59, 130, 246, 0.2)";
                                        $status_icon = "fa-check-circle";
                                    }
                                ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                                    <td style="text-align:center; color: #94a3b8; font-weight: 600;"><?php echo $cont++; ?></td>
                                    
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <div style="width: 50px; height: 50px; background: rgba(139, 92, 246, 0.2); border-radius: 8px; margin-right: 12px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-film" style="color: #8b5cf6; font-size: 1.2rem;"></i>
                                            </div>
                                            <div>
                                                <strong style="color: #ffffff; font-size: 1.05rem;"><?php echo htmlspecialchars($agendamento->nome_filme); ?></strong><br>
                                                <small style="color: #94a3b8;">
                                                    <i class="fas fa-tags mr-1"></i><?php echo htmlspecialchars($agendamento->genero); ?><br>
                                                    <i class="fas fa-star mr-1"></i><?php echo htmlspecialchars($agendamento->classificacao); ?> | 
                                                    <i class="fas fa-hourglass-half mr-1"></i><?php echo $agendamento->duracao; ?>min
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td style="color: #e2e8f0;">
                                        <div><i class="far fa-calendar mr-1" style="color: #60a5fa;"></i> <?php echo $data_formatada; ?></div>
                                        <div><i class="far fa-clock mr-1" style="color: #f472b6;"></i> <?php echo $hora_formatada; ?></div>
                                    </td>
                                    
                                    <td style="color: #e2e8f0;">
                                        <i class="fas fa-map-marker-alt mr-1" style="color: #f59e0b;"></i>
                                        <?php echo htmlspecialchars($agendamento->cinema); ?>
                                    </td>
                                    
                                    <td style="text-align:center;">
                                        <span class="badge" style="background: <?php echo $status_bg; ?>; color: <?php echo $status_color; ?>; border: 1px solid <?php echo $status_color; ?>; padding: 6px 12px; border-radius: 20px; font-weight: 600;">
                                            <i class="fas <?php echo $status_icon; ?> mr-1"></i> <?php echo $status; ?>
                                        </span>
                                    </td>
                                    
                                    <td style="text-align:center;">
                                        <div class="btn-group-vertical" style="gap: 8px;">
                                            <!-- BOTÃO GERAR PDF INDIVIDUAL -->
                                            <a href="conteudo/gerar_pdf_unico.php?id=<?php echo $agendamento->id_agendamento; ?>" 
                                               class="btn btn-success btn-sm" 
                                               title="Gerar PDF do Ingresso"
                                               target="_blank"
                                               style="border-radius: 6px; padding: 8px 15px; font-weight: 600; min-width: 110px;">
                                                <i class="fas fa-file-pdf mr-1"></i> Gerar PDF
                                            </a>
                                            
                                            <div style="display: flex; gap: 5px;">
                                                <a href="home.php?acao=editar&id=<?php echo $agendamento->id_agendamento; ?>" 
                                                   class="btn btn-primary btn-sm" 
                                                   title="Editar"
                                                   style="border-radius: 6px; padding: 8px 12px; flex: 1;">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <a href="conteudo/deletar_agendamento.php?id=<?php echo $agendamento->id_agendamento; ?>" 
                                                   class="btn btn-danger btn-sm" 
                                                   title="Excluir"
                                                   style="border-radius: 6px; padding: 8px 12px; flex: 1;"
                                                   onclick="return confirm('Tem certeza que deseja excluir este agendamento?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
                        <!-- BOTÃO GERAR PDF COM TODOS -->
                        <a href="conteudo/gerar_pdf_todos.php" 
                           class="btn btn-lg btn-primary" 
                           target="_blank"
                           style="border-radius: 12px; padding: 12px 40px; font-weight: 700; font-size: 1.1rem;">
                            <i class="fas fa-file-pdf mr-2"></i> GERAR PDF COM TODOS
                        </a>
                        <p class="mt-3" style="color: #94a3b8; font-size: 0.9rem;">
                            <i class="fas fa-lightbulb mr-1"></i> Gera um único PDF com todos os ingressos
                        </p>
                    </div>
                    
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <div style="width: 120px; height: 120px; background: rgba(139, 92, 246, 0.1); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: 3px dashed rgba(139, 92, 246, 0.3);">
                                <i class="fas fa-file-pdf" style="font-size: 3.5rem; color: #8b5cf6;"></i>
                            </div>
                        </div>
                        <h3 style="color: #e2e8f0; margin-bottom: 15px;">Nenhum agendamento encontrado</h3>
                        <p style="color: #94a3b8; font-size: 1.1rem; margin-bottom: 30px; max-width: 500px; margin-left: auto; margin-right: auto;">
                            Você ainda não fez nenhum agendamento de filmes. <br>
                            Faça seu primeiro agendamento para gerar ingressos em PDF!
                        </p>
                        <a href="home.php?acao=bemvindo" class="btn btn-primary btn-lg" style="border-radius: 10px; padding: 12px 35px; font-weight: 700; font-size: 1.1rem;">
                            <i class="fas fa-plus-circle mr-2"></i> FAZER PRIMEIRO AGENDAMENTO
                        </a>
                    </div>
                    <?php endif; ?>
                    
                </div>
            </div>
            
        </div>
    </section>
</div>

<style>
    .table tbody tr {
        transition: all 0.3s ease;
    }
    
    .table tbody tr:hover {
        background: rgba(139, 92, 246, 0.1) !important;
        transform: translateY(-2px);
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .badge {
        transition: all 0.3s ease;
    }
    
    /* Estilo especial para botão PDF */
    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        border-color: #10b981;
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #0da271 0%, #2bbf8a 100%);
        border-color: #0da271;
    }
</style>