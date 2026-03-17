<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
 <title>Boletim 8 Ano A</title>
</head>
<body>
   <H1 class="w3-center w3-animate-top">8 Ano A</H1>
   <!-- Div centralizada com animação e espaçamento interno -->
 <div class=" w3-center w3-animate-top w3-padding">
 <?php
 $boletim = array(
    array("Alunos" => "Lucas", "1.bimestre" => "8,0", "2.bimestre" => "5,0", "3.bimestre" => "7,0", "4.bimestre" => "7,0"),
    array("Alunos" => "Mariana", "1.bimestre" => "7,0", "2.bimestre" => "5,0", "3.bimestre" => "3,0", "4.bimestre" => "10,0"),
    array("Alunos" => "Pedro", "1.bimestre" => "9,0", "2.bimestre" => "7,0", "3.bimestre" => "8,0", "4.bimestre" => "9,0"),
    array("Alunos" => "Juliana", "1.bimestre" => "6,0", "2.bimestre" => "4,0", "3.bimestre" => "9,0", "4.bimestre" => "10,0"),
    array("Alunos" => "Rafael", "1.bimestre" => "2,0", "2.bimestre" => "5,0", "3.bimestre" => "5,0", "4.bimestre" => "6,0"),
 ); ?>
 <table class="w3-table-all w3-hoverable w3-textblack">
 <tr class="w3-teal">
    <th class="w3-center">Alunos</th>
    <th class="w3-center">1.bimestre</th>
    <th class="w3-center">2.bimestre</th>
    <th class="w3-center">3.bimestre</th>
    <th class="w3-center">4.bimestre</th>
    <th class="w3-center">Media Final</th>
 </tr>

 <?php
 // foreach percorre cada elemento do array $boletim a cada repetição
// a variável $aluno recebe os dados de um aluno por vez (nome e notas)
// dentro do loop, calculamos a média convertendo vírgula em ponto para fazer a conta
// o operador ?? garante que bimestres sem nota usem 0 no cálculo(caso houver)
// ao final de cada volta, exibe uma linha da tabela com as notas e a média colorida.
// Essa atividade foi desafiadora para mim.
 foreach ($boletim as $aluno) {
     // str_replace troca a vírgula pelo ponto em cada nota
    $nota1 = str_replace(',', '.', $aluno['1.bimestre'] ?? 0);
    $nota2 = str_replace(',', '.', $aluno['2.bimestre'] ?? 0);
    $nota3 = str_replace(',', '.', $aluno['3.bimestre'] ?? 0);
    $nota4 = str_replace(',', '.', $aluno['4.bimestre'] ?? 0);

    $media = ($nota1 + $nota2 + $nota3 + $nota4) / 4;
 ?>
 <tr>
    <td class="w3-center"><?php echo $aluno['Alunos'] ?></td>
    <td class="w3-center"><?php echo $aluno['1.bimestre'] ?? '-' ?></td>
    <td class="w3-center"><?php echo $aluno['2.bimestre'] ?? '-' ?></td>
    <td class="w3-center"><?php echo $aluno['3.bimestre'] ?? '-' ?></td>
    <td class="w3-center"><?php echo $aluno['4.bimestre'] ?? '-' ?></td>
    <td class="w3-center <?php echo $media >= 6 ? 'w3-green' : 'w3-red' ?>">
        <?php echo number_format($media, 1, ',', '') ?>
    </td>
 </tr>
 <?php } ?>
 </table>
 <br>
 </div>
</body>
</html>