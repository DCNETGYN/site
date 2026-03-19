<?php
require 'config.php';
?>

<?php include 'includes/header.php'; ?>

    <!-- Page Title -->
    <section class="page-title" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('../img/hero-bg.jpg'); background-size: cover; background-position: center; padding: 100px 0; text-align: center; color: white;">
        <div class="container">
            <h1>Produtos</h1>
            <p>Todos os nossos produtos com qualidade garantida</p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="section products">
        <div class="container">
            <!-- Product Filters -->
            <div class="product-filters" style="text-align: center; margin-bottom: 40px;">
                <button class="product-filter active" data-category="all">
                    <i class="fas fa-th"></i> Todos
                </button>
                <button class="product-filter" data-category="imobiliaria">
                    <i class="fas fa-home"></i> Imobiliárias
                </button>
                <button class="product-filter" data-category="automotiva">
                    <i class="fas fa-car"></i> Automotivas
                </button>
                <button class="product-filter" data-category="acessorios">
                    <i class="fas fa-tools"></i> Acessórios
                </button>
                <button class="product-filter" data-category="especializadas">
                    <i class="fas fa-spray-can"></i> Especializadas
                </button>
            </div>
            
            <div class="products-grid">
                <div class="product-card" data-category="imobiliaria">
                    <div class="product-image">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Tintas Imobiliárias</div>
                        <h3 class="product-name">Tinta Acrílica Premium</h3>
                        <div class="product-price"><?php echo formatPrice(89.90); ?></div>
                        <p class="product-description">Tinta acrílica de alta performance para interiores e exteriores.</p>
                        <button class="product-btn">Ver Detalhes</button>
                    </div>
                </div>
                
                <div class="product-card" data-category="imobiliaria">
                    <div class="product-image">
                        <i class="fas fa-paint-roller"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Tintas Imobiliárias</div>
                        <h3 class="product-name">Tinta Emborrachada</h3>
                        <div class="product-price"><?php echo formatPrice(79.90); ?></div>
                        <p class="product-description">Tinta emborrachada para ambientes úmidos e áreas de alta circulação.</p>
                        <button class="product-btn">Ver Detalhes</button>
                    </div>
                </div>
                
                <div class="product-card" data-category="automotiva">
                    <div class="product-image">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Tintas Automotivas</div>
                        <h3 class="product-name">Tinta Automotiva Base</h3>
                        <div class="product-price"><?php echo formatPrice(149.90); ?></div>
                        <p class="product-description">Tinta base para automóveis com alta opacidade e brilho.</p>
                        <button class="product-btn">Ver Detalhes</button>
                    </div>
                </div>
                
                <div class="product-card" data-category="automotiva">
                    <div class="product-image">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Tintas Automotivas</div>
                        <h3 class="product-name">Verniz Automotivo</h3>
                        <div class="product-price"><?php echo formatPrice(129.90); ?></div>
                        <p class="product-description">Verniz de alta qualidade para acabamento profissional em automóveis.</p>
                        <button class="product-btn">Ver Detalhes</button>
                    </div>
                </div>
                
                <div class="product-card" data-category="acessorios">
                    <div class="product-image">
                        <i class="fas fa-roller"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Acessórios</div>
                        <h3 class="product-name">Kit Pincéis Profissionais</h3>
                        <div class="product-price"><?php echo formatPrice(45.90); ?></div>
                        <p class="product-description">Kit com 5 pincéis de alta qualidade para pintura.</p>
                        <button class="product-btn">Ver Detalhes</button>
                    </div>
                </div>
                
                <div class="product-card" data-category="acessorios">
                    <div class="product-image">
                        <i class="fas fa-tape"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Acessórios</div>
                        <h3 class="product-name">Fita Masking</h3>
                        <div class="product-price"><?php echo formatPrice(12.90); ?></div>
                        <p class="product-description">Fita masking de alta performance para proteção durante pintura.</p>
                        <button class="product-btn">Ver Detalhes</button>
                    </div>
                </div>
                
                <div class="product-card" data-category="especializadas">
                    <div class="product-image">
                        <i class="fas fa-spray-can"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Tintas Especializadas</div>
                        <h3 class="product-name">Tinta Anti-Água</h3>
                        <div class="product-price"><?php echo formatPrice(69.90); ?></div>
                        <p class="product-description">Tinta impermeável para áreas molhadas e exteriores.</p>
                        <button class="product-btn">Ver Detalhes</button>
                    </div>
                </div>
                
                <div class="product-card" data-category="especializadas">
                    <div class="product-image">
                        <i class="fas fa-fire"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Tintas Especializadas</div>
                        <h3 class="product-name">Tinta Anti-Incêndio</h3>
                        <div class="product-price"><?php echo formatPrice(199.90); ?></div>
                        <p class="product-description">Tinta com propriedades ignifugas para ambientes com risco de incêndio.</p>
                        <button class="product-btn">Ver Detalhes</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>