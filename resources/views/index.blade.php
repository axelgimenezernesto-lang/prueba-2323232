<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Bienvenido - Certificado de Residencia</title>
	<style>
		body { font-family: Arial, sans-serif; background: #f8fafc; margin: 0; padding: 0; }
		.container { max-width: 500px; margin: 60px auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #0001; padding: 32px; text-align: center; }
		h1 { color: #2d6a4f; }
		p { color: #333; margin-bottom: 24px; }
		.btn { background: #2d6a4f; color: #fff; border: none; padding: 12px 28px; border-radius: 4px; font-size: 1rem; cursor: pointer; text-decoration: none; }
		.btn:hover { background: #40916c; }
	</style>
</head>
<body>
	<div class="container">
		<h1>Bienvenido</h1>
		<p>Este sistema le permite generar su <b>Certificado de Residencia</b> de manera rápida y sencilla.<br><br>
		Por favor, siga los pasos indicados para completar el proceso.</p>
		<a href="{{ url('escaner') }}" class="btn">Crear Certificado</a>
	</div>
</body>
</html>
