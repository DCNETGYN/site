<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><i class="fas fa-palette"></i> Tintas Profissionais</h1>
                </div>
                <nav class="nav">
                    <ul class="nav-menu">
                        <li><a href="index.php" class="active">Home</a></li>
                        <li><a href="sobre.php">Sobre</a></li>
                        <li><a href="produtos.php">Produtos</a></li>
                        <li><a href="servicos.php">Serviços</a></li>
                        <li><a href="contato.php">Contato</a></li>
                    </ul>
                </nav>
                <div class="header-info">
                    <div class="phone">
                        <i class="fas fa-phone"></i>
                        <span><?php echo SITE_PHONE; ?></span>
                    </div>
                    <button class="mobile-menu-toggle" id="mobileMenuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>