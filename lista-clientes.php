<?php
include("conexao.php");

$busca = "";

if(isset($_GET['busca'])){
    $busca = $_GET['busca'];
    $sql = "SELECT * FROM tb_clientes 
            WHERE nm_nome LIKE '%$busca%'
            ORDER BY nm_nome";
}else{
    $sql = "SELECT * FROM tb_clientes ORDER BY nm_nome";
}

 
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

     $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<style>
body{font-family: Arial}
table{border-collapse: collapse; width:100%}
th,td{border:1px solid #ccc; padding:8px}
th{background:#eee}
.busca{margin-bottom:15px}
</style>
</head>
<body>

<h2>Listagem de Clientes</h2>

<!-- CAMPO DE BUSCA -->
<form method="GET" class="busca">
    <input type="text" name="busca" placeholder="Buscar por nome..."
           value="<?= $busca ?>" style="padding:5px; width:250px">
    <button type="submit">Buscar</button>
    <a href="clientes.php">Limpar</a>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Endereço</th>
        <th>Telefone</th>
        <th>Email</th>
        <th>Estado Civil</th>
    </tr>

  <?php foreach ($clientes as $cliente): ?>

    <tr>
        <td><?= $cliente['id'] ?></td>
        <td><?= $cliente['nm_nome'] ?></td>
        <td><?= $cliente['ds_endereco'] ?></td>
        <td><?= $cliente['nr_telefone'] ?></td>
        <td><?= $cliente['ds_email'] ?></td>
        <td>
            <?= $cliente['ds_estcivil'] == 1 ? "Casado(a)" : "Solteiro(a)" ?>
        </td>
    </tr>

<?php endforeach; ?>

</table>

</body>
</html>