
<body>

    <div class="container">
        <h2>Cadastro de Informações Pessoais</h2>
        <form action="insert-clientes.php" method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nm_nome" required>

            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="ds_endereco" required>

            <label for="telefone">Telefone:</label>
            <input type="tel" id="telefone" name="nr_telefone" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="ds_email" required>

            <div class="checkbox">
                <input type="checkbox" id="estado_civil" name="ds_estcivil">
                <label for="estado_civil">Casado(a)?</label>
            </div>

            <button type="submit">Confirmar</button>
        </form>
    </div>
  
</body>

