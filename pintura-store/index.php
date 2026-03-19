<?php
require 'config.php';
?>

<?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Sua Loja de <span>Tintas Profissionais</span></h1>
                <p>Tintas de qualidade para imóveis, automóveis e mais. Soluções completas para todos os seus projetos de pintura.</p>
                <a href="produtos.php" class="btn">Ver Produtos</a>
                <a href="contato.php" class="btn btn-outline">Contatar</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section services">
        <div class="container">
            <div class="section-title">
                <h2>O Que Oferecemos</h2>
                <p>Serviços completos de pintura para residências, comércios e automotivos</p>
            </div>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Tintas Imobiliárias</h3>
                    <p>Tintas de alta durabilidade para interiores e exteriores. Cores vibrantes e resistentes ao desgaste.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Tintas Automotivas</h3>
                    <p>Tintas profissionais para automóveis. Qualidade OEM e acabamento premium.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Acessórios</h3>
                    <p>Todos os acessórios necessários para a sua pintura: pincéis, rolos, tapes, proteções e mais.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3>Cores Personalizadas</h3>
                    <p>Crie a cor perfeito para seu projeto. Temos sistema de coloração digital com milhares de opções.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Entrega Rápida</h3>
                    <p>Atendimento ágil e entrega em toda a região. Orçamentos personalizados e atendimento especializado.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Garantia</h3>
                    <p>Todos os nossos produtos têm garantia de qualidade. Estamos sempre prontos para ajudar.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="section products">
        <div class="container">
            <div class="section-title">
                <h2>Produtos em Destaque</h2>
                <p>Conheça nossos produtos mais populares</p>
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
            </div>
            
            <div class="text-center" style="margin-top: 40px;">
                <a href="produtos.php" class="btn">Ver Todos os Produtos</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section about">
        <div class="container">
            <div class="section-title">
                <h2>Sobre Nós</h2>
                <p>Uma história de qualidade e compromisso com nossos clientes</p>
            </div>
            
            <div class="about-content">
                <div class="about-image">
                    <i class="fas fa-paint-roller"></i>
                </div>
                <div class="about-text">
                    <h3>Qualidade e Confiança desde 2010</h3>
                    <p>Somos uma empresa familiar com mais de 10 anos de experiência no mercado de tintas. Nosso objetivo é oferecer produtos de alta qualidade com atendimento especializado para cada cliente.</p>
                    <p>Trabalhamos com as melhores marcas do mercado e investimos constantemente em tecnologia para oferecer soluções inovadoras.</p>
                    <p>Seu projeto é nosso projeto. Conte conosco para transformar suas ideias em realidade.</p>
                    
                    <div class="stats">
                        <div class="stat-item">
                            <div class="stat-number">10+</div>
                            <div class="stat-label">Anos de Experiência</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Projetos Concluídos</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">200+</div>
                            <div class="stat-label">Clientes Satisfeitos</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section contact">
        <div class="container">
            <div class="section-title">
                <h2>Entre em Contato</h2>
                <p>Estamos aqui para ajudar com todas as suas necessidades de pintura</p>
            </div>
            
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Informações de Contato</h3>
                    <p>Entre em contato conosco para orçamentos, dúvidas ou agendamentos. Estamos prontos para atender você.</p>
                    
                    <div class="contact-details">
                        <div class="contact-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Endereço</h4>
                                <p>Rua das Flores, 123<br>São Paulo - SP, 01234-567</p>
                            </div>
                        </div>
                        
                        <div class="contact-detail">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h4>Telefone</h4>
                                <p><?php echo SITE_PHONE; ?></p>
                            </div>
                        </div>
                        
                        <div class="contact-detail">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <p><?php echo SITE_EMAIL; ?></p>
                            </div>
                        </div>
                        
                        <div class="contact-detail">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h4>Horário de Atendimento</h4>
                                <p>Seg-Sex: 8h-18h<br>Sáb: 8h-13h</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <form class="contact-form" id="contactForm">
                    <h3>Envie uma Mensagem</h3>
                    <div class="form-group">
                        <label for="name">Nome</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Telefone</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Mensagem</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">Enviar Mensagem</button>
                </form>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>