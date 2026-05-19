<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Menu Vertical Slide</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="sidebar">
        <div class="logo">Sistema</div>
        <ul class="menu-items">
            <li><a href="#">Home</a></li>            
            <li class="has-submenu">
                <a href="#" id="btn-cadastro">Cadastro <span>▼</span></a>
               <ul class="submenu" id="submenu-cadastro">
                    <li><a href="#" class="link-menu" data-pagina="lista-clientes.php">Clientes</a></li>
                    <li><a href="#" class="link-menu" data-pagina="produtos.php">Produtos</a></li>
                    <li><a href="#" class="link-menu" data-pagina="fornecedores.php">Fornecedores</a></li>
                </ul>
            </li>

            <li><a href="#">Relatórios</a></li>
            <li><a href="#">Configurações</a></li>
        </ul>
    </nav>

    <main class="content" id="conteudo">
        <h1>Conteúdo Principal</h1>
        <p>O lado direito está livre para as informações do seu sistema.</p>
    </main>

    <script src="js/script.js"></script>
</body>
</html>