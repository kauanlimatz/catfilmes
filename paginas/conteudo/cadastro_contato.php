<?php
// ============ INÍCIO - CONFIGURAÇÃO ÚNICA ============
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id_user = 1;

// APENAS UMA CONEXÃO PARA TUDO
try {
    $pdo = new PDO("mysql:host=localhost;dbname=filmes25;charset=utf8", "root", "knlima");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div style='color:red;padding:20px;'>
        <h3>ERRO DE CONEXÃO</h3>
        <p><strong>Mensagem:</strong> " . $e->getMessage() . "</p>
        <p><strong>Solução:</strong> Verifique se o banco 'filmes25' existe no MySQL</p>
    </div>");
}

// ============ VERIFICAR E CRIAR FILMES SE NECESSÁRIO ============
try {
    // Verificar se tabela existe e tem dados
    $teste = $pdo->query("SELECT COUNT(*) as total FROM tb_catalogo_filmes");
    $resultado_teste = $teste->fetch(PDO::FETCH_OBJ);
    
    // Se não tem filmes, INSERIR automaticamente
    if ($resultado_teste->total == 0) {
     // LINHA ~30 - Substitua por:
$sql_insert = "INSERT INTO tb_catalogo_filmes (nome_filme, genero, classificacao, duracao, poster) VALUES
              ('F1', 'Ação, Aventura', '12 anos', 135, 'F1.jpg'),
              ('O Brutalista', 'Ficção Científica, Ação', '14 anos', 125, 'OBrutalista.jpg'),
              ('Pecadores', 'Terror, Suspense', '18 anos', 108, 'Pecadores.jpg'),
              ('Anora', 'Drama, Romance', '18 anos', 115, 'Anora.jpg'),
              ('Ainda Estou Aqui', 'Drama, Suspense', '14 anos', 120, 'AindaEstouAqui.jpg'),
              ('Bailarina', 'Ação', '12 anos', 110, 'Bailarina.jpg')";
        
        $pdo->exec($sql_insert);
        $_SESSION['mensagem'] = "✅ 6 filmes de exemplo foram adicionados ao catálogo!";
    }
} catch (PDOException $e) {
    // Ignorar erro se tabela não existir
}

// ============ PROCESSAR FORMULÁRIO DE AGENDAMENTO ============
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filme'])) {
    // Debug para ver tudo que chegou
    error_log("📨 FORMULÁRIO RECEBIDO: " . print_r($_POST, true));
    
    // Receber dados com valores padrão para evitar erros
    $genero = $_POST['genero'] ?? '';
    $classificacao = $_POST['classificacao'] ?? '';
    $filme = $_POST['filme'] ?? '';
    $horario = $_POST['horario'] ?? '';
    $duracao = $_POST['duracao'] ?? 0;
    $cinema = $_POST['cinema'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $id_user = $_POST['id_user'] ?? 1; // Usa 1 como padrão se não vier
    
    error_log("🔍 DADOS PROCESSADOS: User=$id_user, Filme=$filme, Horario=$horario");

    // Verificar duplicidade
    $verificar = "SELECT COUNT(*) as total FROM tb_agendamentos 
                  WHERE id_user = :id_user 
                  AND nome_filme = :filme 
                  AND horario = :horario 
                  AND cinema = :cinema";
    
    try {
        $check = $pdo->prepare($verificar);
        $check->bindParam(':id_user', $id_user);
        $check->bindParam(':filme', $filme);
        $check->bindParam(':horario', $horario);
        $check->bindParam(':cinema', $cinema);
        $check->execute();
        $resultado = $check->fetch(PDO::FETCH_OBJ);
        
        if ($resultado->total > 0) {
            $_SESSION['mensagem'] = "⚠️ Este filme já está agendado!";
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['mensagem'] = "❌ Erro: " . $e->getMessage();
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }

    // INSERIR AGENDAMENTO
    $insert = "INSERT INTO tb_agendamentos 
              (id_user, nome_filme, genero, classificacao, duracao, cinema, nome_usuario, horario) 
              VALUES 
              (:id_user, :filme, :genero, :classificacao, :duracao, :cinema, :nome, :horario)";

    try {
        $result = $pdo->prepare($insert);
        $result->bindParam(':id_user', $id_user);
        $result->bindParam(':filme', $filme);
        $result->bindParam(':genero', $genero);
        $result->bindParam(':classificacao', $classificacao);
        $result->bindParam(':duracao', $duracao);
        $result->bindParam(':cinema', $cinema);
        $result->bindParam(':nome', $nome);
        $result->bindParam(':horario', $horario);
        
        if($result->execute()) {
            $_SESSION['mensagem'] = "🎉 Filme AGENDADO com sucesso!";
        } else {
            $_SESSION['mensagem'] = "❌ Erro ao agendar!";
        }
    } catch(PDOException $e) {
        $_SESSION['mensagem'] = "❌ Erro: " . $e->getMessage();
    }
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// ============ BUSCAR DADOS PARA EXIBIR ============

// BUSCAR FILMES DO CATÁLOGO
try {
    $query = $pdo->prepare("SELECT id_filme, nome_filme, genero, classificacao, duracao, poster FROM tb_catalogo_filmes ORDER BY id_filme DESC LIMIT 6");
    $query->execute();
    $filmes = $query->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $filmes = [];
}

// BUSCAR AGENDAMENTOS
try {
    $query_agendamentos = $pdo->prepare("SELECT * FROM tb_agendamentos WHERE id_user = :id_user ORDER BY data_agendamento DESC LIMIT 6");
    $query_agendamentos->bindParam(':id_user', $id_user);
    $query_agendamentos->execute();
    $agendamentos = $query_agendamentos->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $agendamentos = [];
}
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" style="background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%); min-height: 100vh; position: relative; overflow: hidden;">
    
    <!-- Efeitos de fundo -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: 
        radial-gradient(circle at 10% 20%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255, 119, 198, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 50% 50%, rgba(100, 210, 255, 0.05) 0%, transparent 70%); 
        z-index: 0;"></div>

    <!-- Content Header (Page header) -->
    <section class="content-header" style="padding: 30px 0; position: relative; z-index: 1;">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12 text-center">
            <h1 style="color: #ffffff; font-weight: 800; font-size: 2.5rem; margin-bottom: 10px; background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 0 4px 20px rgba(165, 180, 252, 0.3);">
              Cadastro de Filmes
            </h1>
            <p style="color: #c7d2fe; font-size: 1.1rem; font-weight: 500; letter-spacing: 0.5px;">
              Gerencie seus filmes de forma organizada e elegante
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Main content -->
    <section class="content" style="position: relative; z-index: 1;">
      <div class="container-fluid">
        
        <!-- MOSTRAR MENSAGENS -->
        <?php if (isset($_SESSION['mensagem'])): ?>
        <div class="row">
          <div class="col-md-12">
            <div class="alert alert-info alert-dismissible" style="border-radius: 12px; background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); color: #93c5fd;">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="color: #93c5fd;">×</button>
              <h5><i class="icon fas fa-info-circle"></i> Informação!</h5>
              <?php 
              echo $_SESSION['mensagem']; 
              unset($_SESSION['mensagem']);
              ?>
            </div>
          </div>
        </div>
        <?php endif; ?>
        
        <div class="row">
          
          <!-- Formulário de Cadastro -->
          <div class="col-md-4">
            <div class="card" style="border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(20px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05); overflow: hidden;">
              
              <!-- Header do Card -->
              <div class="card-header" style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.2) 0%, rgba(99, 102, 241, 0.1) 100%); border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 30px 25px; position: relative;">
                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, transparent 50%);"></div>
                <h3 class="card-title" style="color: #ffffff; font-weight: 700; margin: 0; text-align: center; font-size: 1.4rem;">
                  <i class="fas fa-film mr-2" style="background: linear-gradient(135deg, #a78bfa 0%, #c4b5fd 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                  Agendar Filme
                </h3>
              </div>

              <!-- Formulário -->
              <form role="form" action="" method="post" id="form-agendamento">
                <div class="card-body" style="padding: 35px 30px;">
                  
                 <!-- Campo Filme Escolhido -->
<div class="form-group" style="margin-bottom: 25px;">
    <label for="filme" style="color: #e2e8f0; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center;">
        <i class="fas fa-ticket-alt mr-2" style="color: #60a5fa; font-size: 1.1rem;"></i>
        Filme Escolhido
    </label>
    <div class="input-group">
        <select class="form-control" name="filme" id="filme" required 
               style="border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #ffffff; padding: 16px 20px; font-size: 1rem; transition: all 0.3s ease;">
            <option value="">Selecione um filme</option>
            <?php
            // Buscar filmes do banco de dados
            try {
                $stmt = $pdo->query("SELECT nome_filme FROM tb_catalogo_filmes ORDER BY nome_filme");
                $filmes_opcoes = $stmt->fetchAll(PDO::FETCH_OBJ);
                
                foreach ($filmes_opcoes as $filme_opcao) {
                    echo '<option value="' . htmlspecialchars($filme_opcao->nome_filme) . '">' 
                       . htmlspecialchars($filme_opcao->nome_filme) . '</option>';
                }
            } catch (PDOException $e) {
                // Em caso de erro, mostrar opções fixas
                echo '<option value="F1">F1</option>';
                echo '<option value="O Brutalista">O Brutalista</option>';
                echo '<option value="Pecadores">Pecadores</option>';
                echo '<option value="Anora">Anora</option>';
                echo '<option value="Ainda Estou Aqui">Ainda Estou Aqui</option>';
                echo '<option value="Bailarina">Bailarina</option>';
            }
            ?>
        </select>
        <div class="input-group-append">
            <span class="input-group-text" style="border-radius: 0 14px 14px 0; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #60a5fa;">
                <i class="fas fa-film"></i>
            </span>
        </div>
    </div>
</div>

                  <!-- Campo Classificação -->
                  <div class="form-group" style="margin-bottom: 25px;">
                    <label for="classificacao" style="color: #e2e8f0; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center;">
                      <i class="fas fa-star mr-2" style="color: #fbbf24; font-size: 1.1rem;"></i>
                      Classificação
                    </label>
                    <div class="input-group">
                      <select class="form-control" name="classificacao" id="classificacao" required 
                             style="border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #ffffff; padding: 16px 20px; font-size: 1rem; transition: all 0.3s ease;">
                        <option value="">Selecione a classificação</option>
                        <option value="Livre">Livre</option>
                        <option value="10 anos">10 anos</option>
                        <option value="12 anos">12 anos</option>
                        <option value="14 anos">14 anos</option>
                        <option value="16 anos">16 anos</option>
                        <option value="18 anos">18 anos</option>
                      </select>
                      <div class="input-group-append">
                        <span class="input-group-text" style="border-radius: 0 14px 14px 0; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #fbbf24;">
                          <i class="fas fa-star-half-alt"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  
     <!-- Campo Gênero do Filme -->
<div class="form-group" style="margin-bottom: 25px;">
    <label for="genero" style="color: #e2e8f0; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center;">
        <i class="fas fa-theater-masks mr-2" style="color: #a78bfa; font-size: 1.1rem;"></i>
        Gênero do Filme
    </label>
    <div class="input-group">
        <select class="form-control" name="genero" id="genero" required 
               style="border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #ffffff; padding: 16px 20px; font-size: 1rem; transition: all 0.3s ease;">
            <option value="">Selecione o gênero</option>
            <option value="Ação">Ação</option>
            <option value="Aventura">Aventura</option>
            <option value="Comédia">Comédia</option>
            <option value="Drama">Drama</option>
            <option value="Ficção Científica">Ficção Científica</option>
            <option value="Terror">Terror</option>
            <option value="Romance">Romance</option>
            <option value="Animação">Animação</option>
        </select>
        <div class="input-group-append">
            <span class="input-group-text" style="border-radius: 0 14px 14px 0; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #a78bfa;">
                <i class="fas fa-list"></i>
            </span>
        </div>
    </div>
</div>             
                  <!-- Campo Horário da Sessão -->
                  <div class="form-group" style="margin-bottom: 25px;">
                    <label for="horario" style="color: #e2e8f0; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center;">
                      <i class="fas fa-clock mr-2" style="color: #f472b6; font-size: 1.1rem;"></i>
                      Horário da Sessão
                    </label>
                    <div class="input-group">
                      <input type="time" class="form-control" name="horario" id="horario" required 
                             style="border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #ffffff; padding: 16px 20px; font-size: 1rem; transition: all 0.3s ease;">
                      <div class="input-group-append">
                        <span class="input-group-text" style="border-radius: 0 14px 14px 0; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #f472b6;">
                          <i class="fas fa-history"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                  <!-- Campo Duração -->
                  <div class="form-group" style="margin-bottom: 25px;">
                    <label for="duracao" style="color: #e2e8f0; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center;">
                      <i class="fas fa-hourglass-half mr-2" style="color: #34d399; font-size: 1.1rem;"></i>
                      Duração (minutos)
                    </label>
                    <div class="input-group">
                      <input type="number" class="form-control" name="duracao" id="duracao" required placeholder="Ex: 120" 
                             style="border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #ffffff; padding: 16px 20px; font-size: 1rem; transition: all 0.3s ease;">
                      <div class="input-group-append">
                        <span class="input-group-text" style="border-radius: 0 14px 14px 0; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #34d399;">
                          <i class="fas fa-stopwatch"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                  <!-- Campo Local/Cinema -->
                  <div class="form-group" style="margin-bottom: 25px;">
                    <label for="cinema" style="color: #e2e8f0; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center;">
                      <i class="fas fa-building mr-2" style="color: #f59e0b; font-size: 1.1rem;"></i>
                      Local/Cinema
                    </label>
                    <div class="input-group">
                      <select class="form-control" name="cinema" id="cinema" required 
                             style="border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #ffffff; padding: 16px 20px; font-size: 1rem; transition: all 0.3s ease;">
                        <option value="">Selecione o cinema</option>
                        <option value="Cinema Shopping Center">Cinema Shopping Center</option>
                        <option value="Cineplex Park">Cineplex Park</option>
                        <option value="MovieMax Downtown">MovieMax Downtown</option>
                        <option value="Arte & Cinema">Arte & Cinema</option>
                      </select>
                      <div class="input-group-append">
                        <span class="input-group-text" style="border-radius: 0 14px 14px 0; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #f59e0b;">
                          <i class="fas fa-map-marker-alt"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                  <!-- Campo Seu Nome -->
                  <div class="form-group" style="margin-bottom: 25px;">
                    <label for="nome" style="color: #e2e8f0; font-weight: 600; margin-bottom: 10px; display: flex; align-items: center;">
                      <i class="fas fa-user mr-2" style="color: #ec4899; font-size: 1.1rem;"></i>
                      Seu Nome
                    </label>
                    <div class="input-group">
                      <input type="text" class="form-control" name="nome" id="nome" required placeholder="Digite seu nome completo" 
                             style="border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #ffffff; padding: 16px 20px; font-size: 1rem; transition: all 0.3s ease;">
                      <div class="input-group-append">
                        <span class="input-group-text" style="border-radius: 0 14px 14px 0; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(15, 23, 42, 0.8); color: #ec4899;">
                          <i class="fas fa-signature"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                  <!-- Checkbox -->
                  <div class="form-check" style="margin-top: 30px; padding: 15px; background: rgba(15, 23, 42, 0.5); border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.1);">
                    <input type="checkbox" class="form-check-input" id="exampleCheck1" required 
                           style="border-radius: 4px; border: 1px solid rgba(255, 255, 255, 0.3); background: rgba(15, 23, 42, 0.8); margin-right: 10px;">
                    <label class="form-check-label" for="exampleCheck1" style="color: #e2e8f0; font-weight: 500;">
                      <i class="fas fa-shield-check mr-1" style="color: #60a5fa;"></i>
                      Confirmo que as informações estão corretas
                    </label>
                  </div>

                  <input type="hidden" name="id_user" id="id_user" value="<?php echo $id_user ?>">
                </div>

                <!-- Botão de Submit -->
                <div class="card-footer" style="background: transparent; border-top: 1px solid rgba(255, 255, 255, 0.1); padding: 30px;">
                  <input type="hidden" name="id_user" value="<?php echo $id_user; ?>">
<input type="hidden" name="botao" value="agendar">
                  <button type="submit" name="botao" id="botao-submit" class="btn" 
                          style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 50%, #c4b5fd 100%); border: none; border-radius: 14px; padding: 18px; font-weight: 700; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4); width: 100%; color: white; font-size: 1.1rem; position: relative; overflow: hidden;">
                    <i class="fas fa-calendar-plus mr-2"></i>
                    Agendar Filme
                    <div style="position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent); transition: left 0.6s;"></div>
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Lista de Filmes Recentes -->
          <div class="col-md-8">
            <div class="card" style="border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(20px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05); overflow: hidden;">
              
              <!-- Header da Lista -->
              <div class="card-header" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(79, 70, 229, 0.1) 100%); border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 30px 25px; position: relative;">
                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, transparent 50%);"></div>
                <h3 class="card-title" style="color: #ffffff; font-weight: 700; margin: 0; font-size: 1.4rem;">
                  <i class="fas fa-film mr-2" style="background: linear-gradient(135deg, #60a5fa 0%, #93c5fd 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                  Catálogo de Filmes
                </h3>
              </div>

              <!-- Cards de Filmes -->
              <div class="card-body">
                <div class="row">
                  <?php
                  $select = "SELECT id_filme, nome_filme, genero, classificacao, duracao, poster FROM tb_catalogo_filmes ORDER BY id_filme DESC LIMIT 6";
                  try {
                      $result = $pdo->prepare($select); 
                      $result->execute();
                      $contar = $result->rowCount();
                      
                      if ($contar > 0) {
                          while ($show = $result->fetch(PDO::FETCH_OBJ)) {
                  ?>  
                  <div class="col-md-6 col-lg-4 mb-4">
                    <div class="movie-card" style="border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(30, 41, 59, 0.8); overflow: hidden; transition: all 0.3s ease;">
                     <!-- IMAGEM DO FILME -->
                      <div style="height: 300px; overflow: hidden; position: relative;">
                          <?php
                          $caminho_web = "http://localhost/index/clonefilmes/clonefilmes/filmes/" . $show->poster;
                          echo '<img src="' . $caminho_web . '" 
                                style="width: 100%; height: 100%; object-fit: cover;" 
                                alt="' . $show->nome_filme . '">';
                          ?>
                          <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 20px 15px 15px 15px;">
                              <h5 style="color: #ffffff; font-weight: 700; margin: 0; font-size: 1.2rem;"><?php echo $show->nome_filme; ?></h5>
                          </div>
                      </div>

                      <!-- INFORMAÇÕES DO FILME -->
                      <div style="padding: 20px; background: rgba(15, 23, 42, 0.8);">
                        <div style="color: #e2e8f0; font-size: 0.95rem;">
                          <!-- NOME DO FILME -->
                          <div style="margin-bottom: 12px; display: flex; align-items: center;">
                            <span style="color: #a78bfa; margin-right: 8px;">🎬</span>
                            <strong><?php echo $show->nome_filme; ?></strong>
                          </div>
                          
                          <!-- DURAÇÃO -->
                          <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <span style="color: #f59e0b; margin-right: 8px;">⏱️</span>
                            <span><?php echo $show->duracao; ?> minutos</span>
                          </div>
                          
                          <!-- GÊNERO -->
                          <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <span style="color: #f472b6; margin-right: 8px;">🎭</span>
                            <span><?php echo $show->genero; ?></span>
                          </div>
                          
                          <!-- CLASSIFICAÇÃO -->
                          <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <span style="color: #fbbf24; margin-right: 8px;">⭐</span>
                            <span>Classificação: <?php echo $show->classificacao; ?></span>
                          </div>
                          
                          <!-- STATUS -->
                          <div style="display: flex; align-items: center; margin-top: 12px; padding: 8px; background: rgba(34, 197, 94, 0.1); border-radius: 6px;">
                            <span style="color: #34d399; margin-right: 8px;">✅</span>
                            <span style="color: #34d399; font-weight: 600;">Disponível para agendamento</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php
                          }
                      } else {
                  ?>
                  <div class="col-12 text-center py-5">
                    <i class="fas fa-film" style="font-size: 4rem; color: #94a3b8; margin-bottom: 20px;"></i>
                    <h4 style="color: #e2e8f0; margin-bottom: 10px;">Nenhum filme encontrado</h4>
                    <p style="color: #94a3b8;">Catálogo de filmes vazio</p>
                  </div>
                  <?php
                      }
                  } catch (PDOException $e) {
                      echo '<div class="col-12 text-center py-4" style="color: #ef4444;">Erro ao carregar filmes: ' . $e->getMessage() . '</div>';
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
        </div>  


<!-- SEÇÃO DE AGENDAMENTOS RECENTES -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card" style="border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(20px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05); overflow: hidden;">
            
            <!-- Header dos Agendamentos -->
            <div class="card-header" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(5, 150, 105, 0.1) 100%); border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 25px; position: relative;">
                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, transparent 50%);"></div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 class="card-title" style="color: #ffffff; font-weight: 700; margin: 0; font-size: 1.4rem;">
                        <i class="fas fa-calendar-alt mr-2" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                        Meus Agendamentos
                    </h3>
                    <span style="color: #94a3b8; font-size: 0.9rem;">
                        <?php echo count($agendamentos); ?> agendamento(s)
                    </span>
                </div>
            </div>

            <!-- Corpo -->
            <div class="card-body" style="padding: 0;">
                <?php if (count($agendamentos) > 0): ?>
                    <div class="row" style="margin: 0; padding: 20px;">
                        <?php foreach ($agendamentos as $agendamento): ?>
                            <?php
                            // BUSCAR IMAGEM DESTE FILME NO CATÁLOGO
                            $stmt_imagem = $pdo->prepare("SELECT poster FROM tb_catalogo_filmes WHERE nome_filme = ?");
                            $stmt_imagem->execute([$agendamento->nome_filme]);
                            $imagem_data = $stmt_imagem->fetch(PDO::FETCH_OBJ);
                            
                            // Se encontrar imagem no catálogo, usa ela.
                            $poster = ($imagem_data && $imagem_data->poster) ? $imagem_data->poster : 'default.jpg';
                            $caminho_imagem = "http://localhost/index/clonefilmes/clonefilmes/filmes/" . $poster;
                            ?>
                            
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div style="background: rgba(15, 23, 42, 0.8); border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.1); overflow: hidden; height: 100%;">

                                    <!-- IMAGEM DO FILME SEM TÍTULO -->
                                    <div style="height: 350px; overflow: hidden;">
                                        <img src="<?php echo $caminho_imagem; ?>" 
                                             style="width: 100%; height: 100%; object-fit: cover;" 
                                             alt="<?php echo htmlspecialchars($agendamento->nome_filme); ?>"
                                             onerror="this.src='http://localhost/index/clonefilmes/clonefilmes/filmes/default.jpg'">
                                    </div>

                                    <!-- TÍTULO DO FILME FORA DA IMAGEM -->
                                    <div style="text-align: center; padding: 15px 10px 5px 10px;">
                                        <h4 style="
                                            color: #ffffff; 
                                            font-weight: 900; 
                                            font-size: 1.6rem; 
                                            text-transform: uppercase; 
                                            letter-spacing: 2px;
                                        ">
                                            <?php echo htmlspecialchars($agendamento->nome_filme); ?>
                                        </h4>
                                    </div>

                                    <!-- INFORMAÇÕES DO FILME -->
                                    <div style="padding: 20px;">

                                        <div style="text-align: center; margin-bottom: 15px;">
                                            <span style="font-size: 1.2rem; color: #34d399; font-weight: 700;">
                                                <i class="fas fa-clock mr-2"></i><?php echo $agendamento->duracao; ?> minutos
                                            </span>
                                        </div>
                                        
                                        <div style="text-align: center; margin-bottom: 15px;">
                                            <span style="color: #94a3b8; font-weight: 600; font-size: 1rem;">
                                                <?php echo htmlspecialchars($agendamento->genero); ?>
                                            </span>
                                        </div>
                                        
                                        <div style="text-align: center; margin-bottom: 15px;">
                                            <span style="background: rgba(245, 158, 11, 0.2); color: #fbbf24; padding: 8px 18px; border-radius: 20px; font-size: 0.95rem; font-weight: 600; display: inline-block;">
                                                <i class="fas fa-star mr-1"></i> Classificação: <?php echo htmlspecialchars($agendamento->classificacao); ?>
                                            </span>
                                        </div>
                                        
                                        <div style="text-align: center; margin-bottom: 20px;">
                                            <span style="background: rgba(139, 92, 246, 0.3); color: #c4b5fd; padding: 10px 24px; border-radius: 20px; font-size: 1.1rem; font-weight: 700; display: inline-block; border: 2px solid rgba(139, 92, 246, 0.5);">
                                                <i class="fas fa-check-circle mr-2"></i>Agendado
                                            </span>
                                        </div>
                                        
                                        <div style="border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 15px; margin-top: 10px;">
                                            <div style="color: #e2e8f0; font-size: 0.95rem;">
                                                <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                                    <i class="fas fa-map-marker-alt" style="color: #f59e0b; margin-right: 10px; width: 20px; text-align: center;"></i>
                                                    <span><?php echo htmlspecialchars($agendamento->cinema); ?></span>
                                                </div>
                                                
                                                <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                                    <i class="fas fa-clock" style="color: #f472b6; margin-right: 10px; width: 20px; text-align: center;"></i>
                                                    <span><?php echo date('H:i', strtotime($agendamento->horario)); ?></span>
                                                </div>
                                                
                                                <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255, 255, 255, 0.05);">
                                                    <small style="color: #94a3b8; display: block; font-size: 0.85rem;">
                                                        <i class="far fa-calendar mr-1"></i>
                                                        Agendado em: <?php echo date('d/m/Y H:i', strtotime($agendamento->data_agendamento)); ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>

                                 <!-- BOTÕES CORRETOS - ADICIONE 'conteudo/' -->
<div style="display: flex; gap: 10px; margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
    <!-- EDITAR: Adicione 'conteudo/' -->
    <a href="conteudo/editar_agendamento.php?id=<?php echo $agendamento->id_agendamento; ?>" 
       style="flex: 1; background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%); border: none; border-radius: 10px; padding: 12px; color: white; font-weight: 600; text-align: center; text-decoration: none; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px;">
        <i class="fas fa-edit"></i>
        Editar
    </a>
    
    <!-- EXCLUIR: Adicione 'conteudo/' -->
    <a href="conteudo/deletar_agendamento.php?id=<?php echo $agendamento->id_agendamento; ?>" 
       style="flex: 1; background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); border: none; border-radius: 10px; padding: 12px; color: white; font-weight: 600; text-align: center; text-decoration: none; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px;"
       onclick="return confirm('Tem certeza que deseja excluir este agendamento?')">
        <i class="fas fa-trash-alt"></i>
        Excluir
    </a>
</div>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <div style="width: 80px; height: 80px; background: rgba(139, 92, 246, 0.1); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                            <i class="fas fa-calendar-times" style="font-size: 2rem; color: #8b5cf6;"></i>
                        </div>
                        <h4 style="color: #e2e8f0; margin-bottom: 10px;">Nenhum agendamento</h4>
                        <p style="color: #94a3b8; margin-bottom: 25px;">Use o formulário ao lado para agendar seu primeiro filme!</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (count($agendamentos) > 0): ?>
            <div class="card-footer" style="background: transparent; border-top: 1px solid rgba(255, 255, 255, 0.1); padding: 20px 25px; text-align: center;">
                <a href="ver_agendamentos.php" class="btn" style="background: rgba(139, 92, 246, 0.1); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.3); border-radius: 10px; padding: 10px 25px;">
                    <i class="fas fa-list mr-2"></i> Ver Todos os Agendamentos
                </a>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<!-- FIM DA SEÇÃO DE AGENDAMENTOS -->      </div>
    </section>
</div>

<style>
/* CORREÇÃO DO TAMANHO - IGUAL AOS INPUTS */
select.form-control,
#genero, 
#classificacao,
#filme,
#cinema {
    background: rgba(15, 23, 42, 0.8) !important;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 14px !important;
    padding: 16px 20px !important;
    font-size: 1rem !important;
    appearance: menulist !important;
    -webkit-appearance: menulist !important;
    height: 54px !important;
    line-height: normal !important;
    min-height: 54px !important;
    max-height: 54px !important;
}

/* Garantir que os inputs também tenham altura consistente */
input.form-control {
    height: 54px !important;
    min-height: 54px !important;
    max-height: 54px !important;
}

select.form-control option,
#genero option,
#classificacao option, 
#filme option,
#cinema option {
    background: #1e293b !important;
    color: #ffffff !important;
    padding: 12px 20px !important;
    font-size: 1rem !important;
}

select.form-control:focus,
#genero:focus, 
#classificacao:focus,
#filme:focus,
#cinema:focus {
    border-color: #8b5cf6 !important;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2) !important;
    background: rgba(15, 23, 42, 0.9) !important;
}

/* Efeitos para os cards de filmes */
.movie-card:hover,
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(139, 92, 246, 0.3);
    border-color: rgba(139, 92, 246, 0.3);
}

/* Scroll personalizado */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(15, 23, 42, 0.5);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: rgba(139, 92, 246, 0.5);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(139, 92, 246, 0.7);
}
</style>

<script>
// ============ PREVENIR MÚLTIPLOS CLIQUES ============
document.addEventListener('DOMContentLoaded', function() {
    // Efeito de brilho no botão principal
    const mainButton = document.querySelector('button[type="submit"]');
    if (mainButton) {
        mainButton.addEventListener('mouseenter', function() {
            this.querySelector('div').style.left = '100%';
        });
        
        mainButton.addEventListener('mouseleave', function() {
            this.querySelector('div').style.left = '-100%';
        });
    }
    
    // Prevenir múltiplos envios do formulário
    const form = document.querySelector('#form-agendamento');
    if (form) {
        const submitButton = form.querySelector('#botao-submit');
        let isSubmitting = false;
        
        form.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                alert('Processando seu agendamento... Aguarde!');
                return false;
            }
            
            // Desabilitar botão durante envio
            isSubmitting = true;
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processando...';
                submitButton.style.opacity = '0.7';
                submitButton.style.cursor = 'not-allowed';
            }
            
            // Permitir reenvio após 5 segundos se houver erro
            setTimeout(() => {
                isSubmitting = false;
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="fas fa-calendar-plus mr-2"></i> Agendar Filme';
                    submitButton.style.opacity = '1';
                    submitButton.style.cursor = 'pointer';
                }
            }, 5000);
        });
    }
});
// ============ FIM DA PROTEÇÃO ============
</script>