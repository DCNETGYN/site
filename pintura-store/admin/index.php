<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Tintas Profissionais</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-palette"></i> Admin</h2>
            </div>
            
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="produtos.php" class="nav-item">
                    <i class="fas fa-box"></i>
                    <span>Produtos</span>
                </a>
                <a href="pedidos.php" class="nav-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Pedidos</span>
                </a>
                <a href="clientes.php" class="nav-item">
                    <i class="fas fa-users"></i>
                    <span>Clientes</span>
                </a>
                <a href="mensagens.php" class="nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>Mensagens</span>
                </a>
                <a href="configuracoes.php" class="nav-item">
                    <i class="fas fa-cog"></i>
                    <span>Configurações</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Sair</span>
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <header class="top-bar">
                <div class="top-bar-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>Dashboard</h1>
                </div>
                
                <div class="top-bar-right">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="badge">3</span>
                    </div>
                    <div class="user-profile">
                        <img src="https://i.pravatar.cc/40?img=1" alt="Admin">
                        <span>Administrador</span>
                    </div>
                </div>
            </header>
            
            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <div class="stat-number">128</div>
                            <div class="stat-label">Produtos</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-info">
                            <div class="stat-number">25</div>
                            <div class="stat-label">Pedidos Hoje</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-info">
                            <div class="stat-number">52</div>
                            <div class="stat-label">Clientes</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-info">
                            <div class="stat-number">12</div>
                            <div class="stat-label">Mensagens</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-clock"></i> Pedidos Recentes</h3>
                        <a href="pedidos.php" class="view-all">Ver Todos</a>
                    </div>
                    <div class="card-content">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID Pedido</th>
                                    <th>Cliente</th>
                                    <th>Data</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#1234</td>
                                    <td>João Silva</td>
                                    <td>2024-01-15</td>
                                    <td>R$ 245,90</td>
                                    <td><span class="status status-success">Concluído</span></td>
                                    <td>
                                        <button class="btn-sm"><i class="fas fa-eye"></i></button>
                                        <button class="btn-sm btn-sm-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#1233</td>
                                    <td>Maria Santos</td>
                                    <td>2024-01-14</td>
                                    <td>R$ 189,50</td>
                                    <td><span class="status status-warning">Pendente</span></td>
                                    <td>
                                        <button class="btn-sm"><i class="fas fa-eye"></i></button>
                                        <button class="btn-sm btn-sm-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#1232</td>
                                    <td>Carlos Oliveira</td>
                                    <td>2024-01-13</td>
                                    <td>R$ 320,00</td>
                                    <td><span class="status status-danger">Cancelado</span></td>
                                    <td>
                                        <button class="btn-sm"><i class="fas fa-eye"></i></button>
                                        <button class="btn-sm btn-sm-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Recent Messages -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-comments"></i> Mensagens Recentes</h3>
                        <a href="mensagens.php" class="view-all">Ver Todos</a>
                    </div>
                    <div class="card-content">
                        <div class="messages-list">
                            <div class="message-item">
                                <div class="message-info">
                                    <h4>Anna Souza</h4>
                                    <p>Olá, gostaria de solicitar orçamento...</p>
                                    <span class="message-date">10:30 AM</span>
                                </div>
                                <button class="btn-sm"><i class="fas fa-reply"></i></button>
                            </div>
                            <div class="message-item">
                                <div class="message-info">
                                    <h4>Pedro Costa</h4>
                                    <p>Tinha uma dúvida sobre a tinta automotiva...</p>
                                    <span class="message-date">Yesterday</span>
                                </div>
                                <button class="btn-sm"><i class="fas fa-reply"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="js/admin.js"></script>
</body>
</html>