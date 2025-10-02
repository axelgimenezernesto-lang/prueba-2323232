<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>DNI Escáner - ZXing + MRZ</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-ENjdO4Dr2bkBIFxQpeoA6VKHr8zWv1pGp1rC2e6pG9lF5D5v5l5Q5F5F5F5F5F5F" crossorigin="anonymous">
  <style>
    video { width: 100%; max-width: 480px; border: 1px solid #ccc; }
    pre { background: #f8f9fa; padding: 10px; margin-top: 10px; }
  </style>
</head>

<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h2 class="card-title text-center mb-4">📸 Escanear Código del DNI</h2>
          <div class="mb-3 text-center">
            <video id="video" class="rounded border" autoplay muted playsinline></video>
          </div>
          <div class="d-grid gap-2 mb-3">
            <button id="btn-start-scan" class="btn btn-primary">Iniciar Escaneo de Código</button>
          </div>
          <pre id="code-result" class="mb-3">Esperando escaneo...</pre>
          <div id="dni-data" class="mt-3"></div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>

<script type="module">
  import { BrowserMultiFormatReader } from "https://cdn.jsdelivr.net/npm/@zxing/browser@0.0.10/+esm";

  const videoElement = document.getElementById('video');
  const resultElement = document.getElementById('code-result');
  const startButton = document.getElementById('btn-start-scan');

  const codeReader = new BrowserMultiFormatReader();

  startButton.addEventListener('click', async () => {
    try {
      resultElement.textContent = "⏳ Escaneando...";
      document.getElementById('dni-data').innerHTML = "";
      await codeReader.decodeFromVideoDevice(null, videoElement, (result, error) => {
        if (result) {
          const codeText = result.getText();
          resultElement.textContent = "✅ Resultado: " + codeText;
          codeReader.reset(); // detener escaneo después del primer resultado

          // Intentar extraer datos del DNI
          const dniData = parseDNI(codeText);
          if (dniData) {
            document.getElementById('dni-data').innerHTML = `
              <b>Datos extraídos del DNI:</b><br>
              <ul>
                <li><b>Número:</b> ${dniData.numero || '-'} </li>
                <li><b>Nombre:</b> ${dniData.nombre || '-'} </li>
                <li><b>Fecha de nacimiento:</b> ${dniData.nacimiento || '-'} </li>
              </ul>
            `;
          } else {
            document.getElementById('dni-data').innerHTML = '<i>No se pudo extraer datos del DNI.</i>';
          }
        } else if (error) {
          console.warn("Escaneo fallido (esperando código válido)");
        }
      });
    } catch (e) {
      console.error("Error al iniciar escaneo:", e);
      resultElement.textContent = "❌ Error: " + e.message;
    }
  });

  // Función para intentar extraer datos del DNI (MRZ o PDF417)
  function parseDNI(text) {
    // Ejemplo para MRZ (líneas con formato ICAO)
    // Línea 1: IDESP[NUMERO][<<][NOMBRE]
    // Línea 2: [NACIMIENTO][SEXO][FECHA VALIDEZ][NACIONALIDAD]
    const mrz = text.split('\n').map(l => l.trim()).filter(l => l.length > 0);
    if (mrz.length >= 2 && mrz[0].startsWith('ID')) {
      // MRZ español
      const numero = mrz[0].substring(5, 14).replace(/</g, '');
      const nombreRaw = mrz[0].substring(15).replace(/</g, ' ').trim();
      const nacimientoRaw = mrz[1].substring(0,6);
      // Formatear fecha nacimiento
      let nacimiento = nacimientoRaw;
      if (/^\d{6}$/.test(nacimientoRaw)) {
        nacimiento = nacimientoRaw.replace(/(\d{2})(\d{2})(\d{2})/, '20$1-$2-$3');
      }
      return {
        numero,
        nombre: nombreRaw,
        nacimiento
      };
    }
    // Ejemplo para PDF417 (DNI electrónico, formato largo)
    // Buscar patrones comunes
    const pdf417Match = text.match(/([A-Z]+)\s+([A-Z]+)\s+(\d{8})\s+(\d{8})/);
    if (pdf417Match) {
      return {
        nombre: pdf417Match[1] + ' ' + pdf417Match[2],
        numero: pdf417Match[3],
        nacimiento: pdf417Match[4]
      };
    }
    return null;
  }
</script>

</body>
</html>
