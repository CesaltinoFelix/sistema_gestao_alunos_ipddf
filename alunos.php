<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard IPDDF</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>

	<?php include "header.php"; ?>
	<?php include "sidebar.php"; ?>

	<div class="main">


		<div class="card">
			<div class="card-title">Cadastro de Alunos</div>
			<form class="register-form" action="cadastrar_aluno.php" enctype="multipart/form-data" method="post">
				<input type="text" placeholder="Nome" name="nome">
				<input type="text" placeholder="BI" name="bi">
				<select name="turma" id="">
					<option>TI12A</option>
					<option>TI12B</option>
					<option>TI12C</option>
				</select>
				<input type="file" require name="arquivo" placeholder="Doc de Identificacao">
				<div id="actions">
					<button type="submit">Cadastrar</button>
					<button type="button">Limpar</button>
				</div>
			</form>
		</div>



		<div class="card">
			<div class="card-title">Lista de Alunos</div>
			<table width="100%" style="border-collapse:collapse">
				<tr style="background:#ecf0f1">
					<th>Nome</th>
					<th>Turma</th>
					<th>Data de Cadastro</th>
				</tr>
				<tr>
					<td>João Silva</td>
					<td>Turma A</td>
					<td>20/02/2026</td>
				</tr>
				<tr>
					<td>Maria Souza</td>
					<td>Turma B</td>
					<td>19/02/2026</td>
				</tr>
				<tr>
					<td>Carlos Lima</td>
					<td>Turma C</td>
					<td>18/02/2026</td>
				</tr>
			</table>
		</div>
	</div>
</body>

</html>