<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta http-equiv="X-UA-Compatible" content="ie=edge">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome/4.7.0/css/font-awesome.min.css">
 <title>Tabela Notas - MYSQLI</title>
</head>
<body class="w3-white">
 <div class="w3-paddingw3-content w3-half w3-display-topmiddle w3-margin">
 <h1 class="w3-center w3-green w3-round-large w3-margin">Alunos Concluintes</h1>

 <!-- Formulário de pesquisa e ordenação -->
 <form method="GET">
   <input
     class="w3-input w3-border w3-round w3-margin-bottom"
     type="text"
     name="busca"
     placeholder="Pesquisar por nome..."
     value="<?= htmlspecialchars($_GET['busca'] ?? '') ?>"
   >
   <select class="w3-select w3-border w3-round w3-margin-bottom" name="ordem">
     <option value="desc" <?= (($_GET['ordem'] ?? 'desc') === 'desc') ? 'selected' : '' ?>>Média ↓ (maior)</option>
     <option value="asc"  <?= (($_GET['ordem'] ?? '') === 'asc')  ? 'selected' : '' ?>>Média ↑ (menor)</option>
   </select>
   <button class="w3-button w3-green w3-round w3-margin-bottom" type="submit">
     <i class="fa fa-search"></i> Filtrar
   </button>
   <a href="?" class="w3-button w3-light-grey w3-round w3-margin-bottom">
     <i class="fa fa-times"></i> Limpar
   </a>
 </form>

 <table class="w3-table-all w3-centered w3-text-black">
 <thead>
 <tr class="w3-center w3-green ">
 <th>Código</th>
 <th>Nome</th>
 <th>nota1</th>
 <th>nota2</th>
 <th>nota3</th>
 <th>nota4</th>
 <th>Media</th>
 </tr>
 <thead>
 <?php
 $servername = "localhost";
 $username = "root";
 $password = "password exemplo";
 $dbname = "boletim";
 $conexao = new mysqli($servername, $username, $password, $dbname);
 if ($conexao->connect_error) {
 die("Connection failed: " . $conexao->connect_error);
 }

 $busca = $_GET['busca'] ?? '';
 $ordem = ($_GET['ordem'] ?? 'desc');

 $sql = "SELECT * FROM alunoconcluinte WHERE nome LIKE '%" . $conexao->real_escape_string($busca) . "%'";
 $resultado = $conexao->query($sql);
//Auxiliado por IA
 // Monta array com média calculada em PHP
 $alunos = [];
 if ($resultado != null) {
   foreach ($resultado as $linha) {
     $linha['media'] = ($linha['nota1'] + $linha['nota2'] + $linha['nota3'] + $linha['nota4']) / 4;
     $alunos[] = $linha;
   }
 }
//Auxiliado por IA
 // Ordena pelo PHP pela média
 usort($alunos, function($a, $b) use ($ordem) {
   if ($ordem === 'asc') {
     return $a['media'] <=> $b['media'];
   } else {
     return $b['media'] <=> $a['media'];
   }
 });

 foreach ($alunos as $linha) {
   echo '<tr>';
   echo '<td>' . $linha['idalunoconcluinte'] . '</td>';
   echo '<td>' . $linha['nome']              . '</td>';
   echo '<td>' . $linha['nota1']             . '</td>';
   echo '<td>' . $linha['nota2']             . '</td>';
   echo '<td>' . $linha['nota3']             . '</td>';
   echo '<td>' . $linha['nota4']             . '</td>';
   echo '<td>' . number_format($linha['media'], 2, ',', '.') . '</td>';
   echo '</tr>';
 }
 ?>
 </table>
</div>
</body>
</html>