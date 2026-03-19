CREATE DATABASE IF NOT EXISTS tintasprofissionais DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tintasprofissionais;

-- Criação da tabela de categorias
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    icone VARCHAR(50),
    ordem INT NOT NULL DEFAULT 0,
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criação da tabela de produtos
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT,
    nome VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    preco_promocional DECIMAL(10,2),
    estoque INT NOT NULL DEFAULT 0,
    imagem_principal VARCHAR(255),
    imagens TEXT,
    tags VARCHAR(255),
    destaque ENUM('sim', 'nao') NOT NULL DEFAULT 'nao',
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

-- Criação da tabela de clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    cpf VARCHAR(14),
    endereco TEXT,
    cep VARCHAR(10),
    cidade VARCHAR(100),
    estado VARCHAR(2),
    data_nascimento DATE,
    genero ENUM('masculino', 'feminino', 'outro'),
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criação da tabela de pedidos
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    numero_pedido VARCHAR(20) NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(100),
    status ENUM('pendente', 'processando', 'enviado', 'concluido', 'cancelado') NOT NULL DEFAULT 'pendente',
    data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL
);

-- Criação da tabela de itens de pedido
CREATE TABLE IF NOT EXISTS pedido_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT,
    produto_id INT,
    quantidade INT NOT NULL DEFAULT 1,
    preco_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE SET NULL
);

-- Criação da tabela de mensagens
CREATE TABLE IF NOT EXISTS mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    assunto VARCHAR(255),
    mensagem TEXT NOT NULL,
    lida ENUM('sim', 'nao') NOT NULL DEFAULT 'nao',
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criação da tabela de usuarios (administradores)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    nivel ENUM('admin', 'editor') NOT NULL DEFAULT 'editor',
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criação da tabela de noticias/blog
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    conteudo TEXT NOT NULL,
    resumo TEXT,
    imagem VARCHAR(255),
    autor_id INT,
    tags VARCHAR(255),
    destaque ENUM('sim', 'nao') NOT NULL DEFAULT 'nao',
    status ENUM('publicado', 'rascunho') NOT NULL DEFAULT 'rascunho',
    data_publicacao TIMESTAMP,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Criação da tabela de configurações
CREATE TABLE IF NOT EXISTS configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_site VARCHAR(255) NOT NULL,
    slogan VARCHAR(255),
    email_contato VARCHAR(255),
    telefone_contato VARCHAR(20),
    endereco TEXT,
    cep VARCHAR(10),
    cidade VARCHAR(100),
    estado VARCHAR(2),
    facebook VARCHAR(255),
    instagram VARCHAR(255),
    whatsapp VARCHAR(20),
    logo VARCHAR(255),
    favicon VARCHAR(255),
    descricao_site TEXT,
    keywords TEXT,
    analytics_code TEXT
);

-- Inserir dados padrão
INSERT INTO categorias (nome, descricao, icone, ordem) VALUES
('Tintas Imobiliárias', 'Tintas para interiores e exteriores de residências e comércios', 'fa-home', 1),
('Tintas Automotivas', 'Tintas profissionais para automóveis com qualidade OEM', 'fa-car', 2),
('Acessórios', 'Todos os acessórios necessários para pintura: pincéis, rolos, tapes, etc.', 'fa-tools', 3),
('Tintas Especializadas', 'Tintas com propriedades especiais: anti-água, anti-incêndio, etc.', 'fa-spray-can', 4);

INSERT INTO produtos (categoria_id, nome, slug, descricao, preco, estoque, destaque) VALUES
(1, 'Tinta Acrílica Premium', 'tinta-acrilica-premium', 'Tinta acrílica de alta performance para interiores e exteriores. Brilho matizado, fácil aplicação.', 89.90, 50, 'sim'),
(1, 'Tinta Emborrachada', 'tinta-emborrachada', 'Tinta emborrachada resistente ao desgaste, ideal para ambientes com alta circulação.', 79.90, 30, 'nao'),
(2, 'Tinta Automotiva Base', 'tinta-automotiva-base', 'Tinta base para automóveis com alta opacidade e brilho. Resistente à oxidação.', 149.90, 25, 'sim'),
(2, 'Verniz Automotivo', 'verniz-automotivo', 'Verniz de alta qualidade para acabamento profissional em automóveis. Alta resistência.', 129.90, 20, 'nao'),
(3, 'Kit Pincéis Profissionais', 'kit-pinceis-profissionais', 'Kit com 5 pincéis de alta qualidade para pintura. Resistentes e duráveis.', 45.90, 40, 'nao'),
(3, 'Fita Masking', 'fita-masking', 'Fita masking de alta performance para proteção durante pintura. Não deixa resíduos.', 12.90, 100, 'nao'),
(4, 'Tinta Anti-Água', 'tinta-anti-agua', 'Tinta impermeável para áreas molhadas e exteriores. Resistente à chuva e umidade.', 69.90, 35, 'nao'),
(4, 'Tinta Anti-Incêndio', 'tinta-anti-incendio', 'Tinta com propriedades ignifugas para ambientes com risco de incêndio.', 199.90, 15, 'nao');

INSERT INTO configuracoes (nome_site, slogan, email_contato, telefone_contato, endereco, cep, cidade, estado) VALUES
('Tintas Profissionais', 'Qualidade e Confiança Há Mais de 10 Anos', 'contato@tintasprofissionais.com.br', '(11) 99999-8888', 'Rua das Flores, 123', '01234-567', 'São Paulo', 'SP');

-- Inserir usuário admin padrão (senha: admin123)
INSERT INTO usuarios (nome, email, senha, nivel) VALUES
('Administrador', 'admin@tintasprofissionais.com.br', '$2y$10$N0X9V8Y5zW6Q7R8T9Y0U1I2O3P4A5S6D7F8G9H0J1K2L3Z4X5', 'admin');

-- Criação de índices para performance
CREATE INDEX idx_produtos_categoria ON produtos(categoria_id);
CREATE INDEX idx_produtos_status ON produtos(status);
CREATE INDEX idx_pedidos_cliente ON pedidos(cliente_id);
CREATE INDEX idx_pedidos_status ON pedidos(status);
CREATE INDEX idx_pedido_itens_pedido ON pedido_itens(pedido_id);
CREATE INDEX idx_pedido_itens_produto ON pedido_itens(produto_id);
CREATE INDEX idx_mensagens_lida ON mensagens(lida);