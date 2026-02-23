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
	<div class="navbar">
		<div class="logo">IPDDF - Gestão de Alunos</div>
		<div class="user">Bem-vindo, Administrador</div>
	</div>
	<div class="sidebar">
		<a href="#">Dashboard</a>
		<a href="#">Alunos</a>
		<a href="#">Turmas</a>
		<a href="#">Professores</a>
		<a href="#">Relatórios</a>
		<a href="#">Configurações</a>
		<a href="#">Sair</a>
	</div>
	<div class="main">
		<div class="card">
			<div class="card-title">Visão Geral</div>
			<div class="stats">
				<div class="stat">
					Alunos<br>
					<strong>120</strong>
				</div>
				<div class="stat">
					Turmas<br>
					<strong>8</strong>
				</div>
				<div class="stat">
					Professores<br>
					<strong>15</strong>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-title">Últimos Alunos Cadastrados</div>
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
