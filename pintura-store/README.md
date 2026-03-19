# Tintas Profissionais - Sistema de Loja de Tintas

## Sobre o Projeto

Site institucional completo para loja de tintas imobiliárias e automotivas, desenvolvido em PHP. O sistema inclui página pública com catálogo de produtos, serviços, contato e painel administrativo.

## Funcionalidades

### Página Pública
- **Home Page**: Seção de destaque com serviços e produtos em destaque
- **Sobre Nós**: História da empresa e valores
- **Produtos**: Catálogo completo com filtros por categoria
- **Serviços**: Lista de serviços oferecidos
- **Contato**: Formulário de contato com validação

### Painel Administrativo
- **Dashboard**: Visão geral de stats e atividades recentes
- **Gerenciamento de Produtos**: CRUD de produtos
- **Pedidos**: Visualização e gerenciamento de pedidos
- **Clientes**: Cadastro e gerenciamento de clientes
- **Mensagens**: Visualização de mensagens do formulário de contato
- **Configurações**: Ajustes do sistema

## Tecnologias Utilizadas

- **PHP 7.4+**: Linguagem server-side
- **HTML5**: Estrutura do site
- **CSS3**: Estilização com Grid e Flexbox
- **JavaScript**: Funcionalidades interativas
- **Font Awesome**: Ícones
- **Google Fonts**: Tipografia Inter
- **PDO**: Conexão com banco de dados MySQL

## Instalação

1. **Clone o repositório**:
   ```bash
   git clone https://github.com/seu-usuario/tintas-profissionais.git
   cd tintas-profissionais
   ```

2. **Configurar o banco de dados**:
   - Crie um banco de dados MySQL com o nome `tintasprofissionais`
   - Importe o arquivo `database.sql` (se houver) ou execute os comandos SQL abaixo
   - Configure as credenciais no arquivo `config.php`

3. **Configurar o servidor**:
   - Certifique-se de ter PHP 7.4+ e MySQL instalados
   - Configure o virtual host para apontar para o diretório do projeto
   - Acesse o site no navegador

## Estrutura do Projeto

```
pintura-store/
├── config.php              # Configurações do site e banco de dados
├── index.php               # Página inicial
├── sobre.php               # Página sobre nós
├── produtos.php            # Página de produtos
├── servicos.php            # Página de serviços
├── contato.php             # Página de contato
├── css/                    # Arquivos CSS
│   └── style.css           # Estilos principais
├── js/                     # Arquivos JavaScript
│   └── script.js           # Funcionalidades do site
├── includes/               # Arquivos inclusos em todas as páginas
│   ├── header.php          # Header com navegação
│   └── footer.php          # Footer com informações de contato
├── admin/                  # Painel administrativo
│   ├── index.php           # Dashboard
│   ├── produtos.php        # Gerenciamento de produtos
│   ├── pedidos.php         # Gerenciamento de pedidos
│   ├── clientes.php        # Gerenciamento de clientes
│   ├── mensagens.php       # Gerenciamento de mensagens
│   ├── configuracoes.php   # Configurações
│   ├── css/
│   │   └── admin.css       # Estilos do painel
│   └── js/
│       └── admin.js        # Funcionalidades do painel
└── img/                    # Imagens do site
```

## Uso

### Página Pública
1. Acesse o site no navegador
2. Navegue pelas seções usando o menu superior
3. Filtre produtos por categoria na página de produtos
4. Envie mensagens pelo formulário de contato

### Painel Administrativo
1. Acesse `/admin/` no navegador
2. Faça login (configurações de autenticação)
3. Gerencie produtos, pedidos, clientes e mensagens
4. Visualize relatórios no dashboard

## Banco de Dados

### Tabelas Principais

1. **produtos**: Armazena informações sobre os produtos
2. **categorias**: Categorias de produtos
3. **pedidos**: Pedidos dos clientes
4. **clientes**: Informações de clientes
5. **mensagens**: Mensagens do formulário de contato

### Exemplo de Criação de Tabela

```sql
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL DEFAULT 0,
    imagem VARCHAR(255),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    mensagem TEXT NOT NULL,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -m 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

## Licença

Este projeto está licenciado sob a MIT License - veja o arquivo [LICENSE.md](LICENSE.md) para detalhes.

## Contato

- Email: contato@tintasprofissionais.com.br
- Telefone: (11) 99999-8888
- Endereço: Rua das Flores, 123 - São Paulo/SP

## Agradecimentos

- Font Awesome: Ícones gratuitos
- Google Fonts: Tipografia
- Unsplash: Imagens de fundo