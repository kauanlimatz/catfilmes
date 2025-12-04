<?php
session_start(); 

// Verifica se o usuário está autenticado
if (isset($_SESSION['loginUser']) && isset($_SESSION['senhaUser'])) {
    header("Location: paginas/home.php");
    exit;
}

include_once('config/conexao.php');

// Processar o formulário de login ANTES de qualquer HTML
$mensagem = '';
if (isset($_POST['login'])) {
    $login = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_DEFAULT);

    if ($login && $senha) {
        $select = "SELECT * FROM tb_user WHERE email_user = :emailLogin";

        try {
            $resultLogin = $conect->prepare($select);
            $resultLogin->bindParam(':emailLogin', $login, PDO::PARAM_STR);
            $resultLogin->execute();

            $verificar = $resultLogin->rowCount();
            if ($verificar > 0) {
                $user = $resultLogin->fetch(PDO::FETCH_ASSOC);

                // Verifica a senha
                if (password_verify($senha, $user['senha_user'])) {
                    // Criar sessão
                    $_SESSION['loginUser'] = $login;
                    $_SESSION['senhaUser'] = $user['id_user'];

                    // Redirecionar imediatamente sem output
                    header("Location: paginas/home.php?acao=bemvindo");
                    exit;
                } else {
                    $mensagem = '<div class="alert-message error">
                        <div class="alert-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="alert-content">
                            <h4>Senha Incorreta</h4>
                            <p>Verifique suas credenciais e tente novamente.</p>
                        </div>
                        <div class="alert-close">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>';
                }
            } else {
                $mensagem = '<div class="alert-message error">
                    <div class="alert-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <div class="alert-content">
                        <h4>E-mail não encontrado</h4>
                        <p>Verifique se o e-mail está correto ou crie uma nova conta.</p>
                    </div>
                    <div class="alert-close">
                        <i class="fas fa-times"></i>
                    </div>
                </div>';
            }
        } catch (PDOException $e) {
            error_log("ERRO DE LOGIN DO PDO: " . $e->getMessage());
            $mensagem = '<div class="alert-message error">
                <div class="alert-icon">
                    <i class="fas fa-server"></i>
                </div>
                <div class="alert-content">
                    <h4>Erro de Conexão</h4>
                    <p>Problema técnico. Tente novamente em alguns instantes.</p>
                </div>
                <div class="alert-close">
                    <i class="fas fa-times"></i>
                </div>
            </div>';
        }
    } else {
        $mensagem = '<div class="alert-message warning">
            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="alert-content">
                <h4>Campos obrigatórios</h4>
                <p>Preencha todos os campos para continuar.</p>
            </div>
            <div class="alert-close">
                <i class="fas fa-times"></i>
            </div>
        </div>';
    }
}

// Mensagens da URL
if (isset($_GET['acao'])) {
    $acao = $_GET['acao'];
    if ($acao == 'negado') {
        $mensagem = '<div class="alert-message warning">
            <div class="alert-icon">
                <i class="fas fa-lock"></i>
            </div>
            <div class="alert-content">
                <h4>Acesso Negado</h4>
                <p>Faça login para acessar o sistema.</p>
            </div>
            <div class="alert-close">
                <i class="fas fa-times"></i>
            </div>
        </div>';
    } elseif ($acao == 'sair') {
        $mensagem = '<div class="alert-message success">
            <div class="alert-icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <div class="alert-content">
                <h4>Logout realizado</h4>
                <p>Você saiu do sistema com sucesso!</p>
            </div>
            <div class="alert-close">
                <i class="fas fa-times"></i>
            </div>
        </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt_br">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>catálogo de filme | Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --primary-dark: #5a67d8;
      --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --dark-bg: #0f172a;
      --card-bg: rgba(30, 41, 59, 0.95);
      --card-border: rgba(255, 255, 255, 0.1);
      --text-primary: #f8fafc;
      --text-secondary: #94a3b8;
      --input-bg: rgba(15, 23, 42, 0.8);
      --input-border: rgba(148, 163, 184, 0.2);
      --success-color: #10b981;
      --error-color: #ef4444;
      --warning-color: #f59e0b;
      --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.3);
      --shadow-md: 0 10px 40px rgba(0, 0, 0, 0.2);
      --glow-effect: 0 0 40px rgba(102, 126, 234, 0.3);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      background: var(--dark-bg);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow-x: hidden;
      color: var(--text-primary);
    }
    
    /* Background Animations */
    .bg-animation {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      overflow: hidden;
    }
    
    .bg-particle {
      position: absolute;
      border-radius: 50%;
      background: var(--primary-gradient);
      animation: float 15s infinite linear;
    }
    
    .bg-particle:nth-child(1) {
      width: 400px;
      height: 400px;
      top: -200px;
      right: -200px;
      opacity: 0.1;
      animation-delay: 0s;
    }
    
    .bg-particle:nth-child(2) {
      width: 300px;
      height: 300px;
      bottom: -150px;
      left: -150px;
      opacity: 0.08;
      animation-delay: -5s;
    }
    
    .bg-particle:nth-child(3) {
      width: 200px;
      height: 200px;
      top: 50%;
      right: -100px;
      opacity: 0.05;
      animation-delay: -10s;
    }
    
    .bg-grid {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: 
        linear-gradient(rgba(148, 163, 184, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(148, 163, 184, 0.05) 1px, transparent 1px);
      background-size: 50px 50px;
    }
    
    /* Login Container */
    .login-container {
      width: 100%;
      max-width: 480px;
      padding: 20px;
      z-index: 1;
    }
    
    /* Logo */
    .brand-logo {
      text-align: center;
      margin-bottom: 40px;
      position: relative;
    }
    
    .brand-logo a {
      font-family: 'Poppins', sans-serif;
      font-size: 42px;
      font-weight: 800;
      text-decoration: none;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: -1px;
      position: relative;
      display: inline-block;
      padding: 0 10px;
    }
    
    .brand-logo a::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 10px;
      right: 10px;
      height: 4px;
      background: var(--primary-gradient);
      border-radius: 2px;
      transform: scaleX(0.8);
      transition: transform 0.3s ease;
    }
    
    .brand-logo a:hover::after {
      transform: scaleX(1);
    }
    
    .brand-tagline {
      color: var(--text-secondary);
      font-size: 14px;
      margin-top: 15px;
      letter-spacing: 2px;
      text-transform: uppercase;
      font-weight: 500;
    }
    
    /* Login Card */
    .login-card {
      background: var(--card-bg);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      border: 1px solid var(--card-border);
      padding: 50px 40px;
      box-shadow: var(--shadow-lg);
      position: relative;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg), var(--glow-effect);
    }
    
    .login-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: var(--primary-gradient);
    }
    
    .card-header {
      text-align: center;
      margin-bottom: 40px;
    }
    
    .welcome-text {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 10px;
      background: linear-gradient(135deg, var(--text-primary) 0%, #94a3b8 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .subtitle {
      color: var(--text-secondary);
      font-size: 15px;
      line-height: 1.6;
    }
    
    /* Form Styles */
    .form-group {
      margin-bottom: 28px;
      position: relative;
    }
    
    .form-label {
      display: block;
      margin-bottom: 8px;
      color: var(--text-primary);
      font-weight: 500;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .input-with-icon {
      position: relative;
    }
    
    .input-icon {
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-secondary);
      z-index: 1;
      transition: color 0.3s ease;
    }
    
    .form-input {
      width: 100%;
      padding: 18px 20px 18px 55px;
      background: var(--input-bg);
      border: 2px solid var(--input-border);
      border-radius: 16px;
      color: var(--text-primary);
      font-size: 15px;
      font-weight: 400;
      transition: all 0.3s ease;
      outline: none;
    }
    
    .form-input:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .form-input:focus + .input-icon {
      color: #667eea;
    }
    
    /* Password Toggle */
    .password-toggle {
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-secondary);
      cursor: pointer;
      transition: color 0.3s ease;
    }
    
    .password-toggle:hover {
      color: var(--text-primary);
    }
    
    /* Login Button */
    .login-btn {
      width: 100%;
      padding: 18px;
      background: var(--primary-gradient);
      border: none;
      border-radius: 16px;
      color: white;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      margin-top: 10px;
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }
    
    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
    }
    
    .login-btn:active {
      transform: translateY(0);
    }
    
    .login-btn i {
      margin-right: 10px;
    }
    
    /* Divider */
    .divider {
      text-align: center;
      margin: 30px 0;
      position: relative;
    }
    
    .divider::before {
      content: '';
      position: absolute;
      left: 0;
      top: 50%;
      width: 100%;
      height: 1px;
      background: var(--input-border);
    }
    
    .divider span {
      background: var(--card-bg);
      padding: 0 20px;
      color: var(--text-secondary);
      font-size: 14px;
      position: relative;
      z-index: 1;
    }
    
    /* Register Link */
    .register-section {
      text-align: center;
      margin-top: 30px;
      padding-top: 30px;
      border-top: 1px solid var(--input-border);
    }
    
    .register-link {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      color: var(--text-secondary);
      text-decoration: none;
      font-weight: 500;
      font-size: 15px;
      padding: 12px 24px;
      border: 2px solid var(--input-border);
      border-radius: 16px;
      transition: all 0.3s ease;
    }
    
    .register-link:hover {
      background: var(--input-bg);
      color: var(--text-primary);
      border-color: var(--primary-dark);
      transform: translateY(-2px);
    }
    
    /* Alert Messages */
    .alert-message {
      display: flex;
      align-items: flex-start;
      padding: 20px;
      border-radius: 16px;
      margin-bottom: 25px;
      animation: slideIn 0.3s ease;
      border: 1px solid transparent;
    }
    
    .alert-message.error {
      background: rgba(239, 68, 68, 0.1);
      border-color: rgba(239, 68, 68, 0.2);
    }
    
    .alert-message.success {
      background: rgba(16, 185, 129, 0.1);
      border-color: rgba(16, 185, 129, 0.2);
    }
    
    .alert-message.warning {
      background: rgba(245, 158, 11, 0.1);
      border-color: rgba(245, 158, 11, 0.2);
    }
    
    .alert-icon {
      flex-shrink: 0;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 12px;
      margin-right: 15px;
    }
    
    .alert-message.error .alert-icon {
      background: rgba(239, 68, 68, 0.2);
      color: var(--error-color);
    }
    
    .alert-message.success .alert-icon {
      background: rgba(16, 185, 129, 0.2);
      color: var(--success-color);
    }
    
    .alert-message.warning .alert-icon {
      background: rgba(245, 158, 11, 0.2);
      color: var(--warning-color);
    }
    
    .alert-content {
      flex: 1;
    }
    
    .alert-content h4 {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 5px;
    }
    
    .alert-content p {
      font-size: 14px;
      color: var(--text-secondary);
      line-height: 1.5;
    }
    
    .alert-close {
      flex-shrink: 0;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      color: var(--text-secondary);
    }
    
    .alert-close:hover {
      background: rgba(255, 255, 255, 0.1);
      color: var(--text-primary);
    }
    
    /* Features Grid */
    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 15px;
      margin-top: 30px;
    }
    
    .feature-item {
      text-align: center;
      padding: 15px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--input-border);
      transition: all 0.3s ease;
    }
    
    .feature-item:hover {
      background: rgba(255, 255, 255, 0.05);
      transform: translateY(-2px);
    }
    
    .feature-icon {
      font-size: 20px;
      margin-bottom: 8px;
      color: #667eea;
    }
    
    .feature-text {
      font-size: 11px;
      color: var(--text-secondary);
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    /* Animations */
    @keyframes float {
      0%, 100% {
        transform: translateY(0) rotate(0deg);
      }
      50% {
        transform: translateY(-20px) rotate(180deg);
      }
    }
    
    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes glow {
      0%, 100% {
        box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
      }
      50% {
        box-shadow: 0 0 40px rgba(102, 126, 234, 0.6);
      }
    }
    
    /* Responsive Design */
    @media (max-width: 576px) {
      .login-container {
        padding: 15px;
      }
      
      .login-card {
        padding: 40px 25px;
      }
      
      .brand-logo a {
        font-size: 36px;
      }
      
      .welcome-text {
        font-size: 24px;
      }
      
      .features-grid {
        grid-template-columns: 1fr;
      }
    }
    
    /* Floating Animation */
    .floating-element {
      position: absolute;
      width: 60px;
      height: 60px;
      background: var(--primary-gradient);
      border-radius: 20px;
      opacity: 0.1;
      animation: float 20s infinite ease-in-out;
    }
    
    .floating-element:nth-child(1) {
      top: 20%;
      left: 10%;
      animation-delay: 0s;
    }
    
    .floating-element:nth-child(2) {
      bottom: 20%;
      right: 10%;
      animation-delay: -10s;
    }
  </style>
</head>
<body>
  <!-- Background Animation -->
  <div class="bg-animation">
    <div class="bg-grid"></div>
    <div class="bg-particle"></div>
    <div class="bg-particle"></div>
    <div class="bg-particle"></div>
  </div>
  
  <!-- Floating Elements -->
  <div class="floating-element"></div>
  <div class="floating-element"></div>
  
  <div class="login-container">
    <!-- Brand Logo -->
    <div class="brand-logo">
      <a href="index.php">seus filmes</a>
      <div class="brand-tagline">Sua biblioteca cinematográfica</div>
    </div>
    
    <!-- Login Card -->
    <div class="login-card">
      <div class="card-header">
        <h1 class="welcome-text">Bem-vindo de volta</h1>
        <p class="subtitle">Entre com sua conta para acessar seu catálogo pessoal</p>
      </div>
      
      <!-- Alert Messages -->
      <?php echo $mensagem; ?>
      
      <!-- Login Form -->
      <form action="" method="post" id="loginForm">
        <div class="form-group">
          <label class="form-label">E-mail</label>
          <div class="input-with-icon">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" class="form-input" placeholder="seu@email.com" required>
          </div>
        </div>
        
        <div class="form-group">
          <label class="form-label">Senha</label>
          <div class="input-with-icon">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" name="senha" class="form-input" id="password" placeholder="••••••••" required>
            <button type="button" class="password-toggle" id="togglePassword">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>
        
        <button type="submit" name="login" class="login-btn">
          <i class="fas fa-sign-in-alt"></i>
          <span>Entrar no Catálogo</span>
        </button>
      </form>
      
      <!-- Features -->
      <div class="features-grid">
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-film"></i>
          </div>
          <div class="feature-text">+10.000 Filmes</div>
        </div>
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-star"></i>
          </div>
          <div class="feature-text">Avaliações</div>
        </div>
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-list"></i>
          </div>
          <div class="feature-text">Listas</div>
        </div>
      </div>
      
      <!-- Register Section -->
      <div class="register-section">
        <a href="cad_user.php" class="register-link">
          <i class="fas fa-user-plus"></i>
          <span>Criar Nova Conta</span>
        </a>
      </div>
    </div>
  </div>

  <!-- JavaScript -->
  <script>
    // Password toggle
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert-message');
      alerts.forEach(alert => {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-10px)';
        setTimeout(() => alert.remove(), 300);
      });
    }, 5000);
    
    // Close alert on click
    document.addEventListener('click', (e) => {
      if (e.target.closest('.alert-close')) {
        const alert = e.target.closest('.alert-message');
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-10px)';
        setTimeout(() => alert.remove(), 300);
      }
    });
    
    // Form validation
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', (e) => {
      const email = form.querySelector('input[name="email"]');
      const password = form.querySelector('input[name="senha"]');
      
      if (!email.value || !password.value) {
        e.preventDefault();
        [email, password].forEach(input => {
          if (!input.value) {
            input.style.borderColor = 'var(--error-color)';
            input.style.animation = 'shake 0.3s';
          }
        });
        setTimeout(() => {
          [email, password].forEach(input => {
            input.style.animation = '';
          });
        }, 300);
      }
    });
    
    // Input focus effects
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateY(-2px)';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateY(0)';
      });
    });
    
    // Create shake animation
    const style = document.createElement('style');
    style.textContent = `
      @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
      }
    `;
    document.head.appendChild(style);
  </script>
</body>
</html>