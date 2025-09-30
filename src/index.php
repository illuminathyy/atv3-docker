<?php

include 'conexao.php';

$sql = "SELECT Id_Cliente, Nome, Endereco, Cidade, Telefone FROM Clientes ORDER BY Nome ASC;";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f4; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        thead tr { background-color: #007bff; color: #ffffff; }
        tbody tr:nth-child(even) { background-color: #f2f2f2; }
        tbody tr:nth-child(odd) { background-color: #ffffff; }
    </style>
</head>
<body>
    <h1>Lista de Clientes Cadastrados</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Endereço</th>
                <th>Cidade</th>
                <th>Telefone</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Id_Cliente']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Nome']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Endereco']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Cidade']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Telefone']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Nenhum cliente encontrado.</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <?php
    mysqli_close($conn);
    ?>
</body>
</html>