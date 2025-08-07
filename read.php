<?php 

include 'dp.php';

$sql = "SELECT * FROM usuarios";

$result = $con->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>Nome</th>   
            <th>Email</th>
            <th>Daya de Criação</th>
            <th>Ações</th>
        </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"]. "</td>
                <td>" . $row["nome"]. "</td>
                <td>" . $row["email"]. "</td>
                <td>" . $row["data_criacao"]. "</td>
                
                <td>
                    <a href='excluir.php?id=" . $row["id"] . "'>Excluir</a>
                    <a href='editar.php?id=" . $row["id"] . "'>Editar</a> | 
                </td>

            </tr>";
    }
    echo "</table>";
} else {
    echo "0 resultados";
}
?>