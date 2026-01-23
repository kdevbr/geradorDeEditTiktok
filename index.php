<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Edit TikTok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark d-flex flex-column min-vh-100 justify-content-center align-items-center" data-bs-theme="dark">
    <div class="container text-center border border-2 border-light rounded p-3">
        <h1>Gerador de Edit TikTok</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="row m-1">
                <div class="col">
                    <input type="text" class="form-control" placeholder="URL youtube" aria-label="URL youtube">
                </div>
            </div>
            <div class="row m-1">
                <div class="col">
                    <label class="form-label d-flex">Foto:</label>
                    <input class="form-control" type="file" name="imagem" accept="image/*" required>
                </div>
                <div class="col">
                    <label class="form-label d-flex">Musica:</label>
                    <input class="form-control" type="file" name="audio" accept="audio/*" required>
                </div>
                <div class="col">
                    <label class="form-label d-flex">Legenda:</label>
                    <input class="form-control" type="file" name="legenda">
                </div>
            </div>
            <div class="row m-1 my-3">
                <div class="col">
                    <input type="number" class="form-control" name="duracao" placeholder="Duração (segundos)" required>
                </div>
                <div class="col">
                    <input type="number" class="form-control" name="comeca" placeholder="Começa (segundos)" required>
                </div>
            </div>
            <div class="row m-1">
                <div class="col">
                    <button type="submit" class="btn btn-secondary w-100">Gerar Edit</button>
                </div>
        </form>
        <div class="progress my-3">
  <div id="bar" class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%"></div>
</div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const form = document.querySelector('form');
const legendasInput = form.querySelector('input[name="legenda"]');
const comecaInput = form.querySelector('input[name="comeca"]');
const duracaoInput = form.querySelector('input[name="duracao"]');

legendasInput.addEventListener('change', async () => {
const arquivo = legendasInput.files[0];
if(!arquivo) return;
const tempo = await tempoPrimeiraLegenda(arquivo);
const duracao = await tempoUltimaLegenda(arquivo) - await tempoPrimeiraLegenda(arquivo);
comecaInput.value = Math.floor(tempo ? Math.max(0, tempo - 2) : 0);
duracaoInput.value = duracao ? Math.ceil(duracao + 4) : 30;
});

async function tempoPrimeiraLegenda(file) {
  const texto = await file.text();

  let linhas = texto.split('\n').find(line => line.trim().startsWith('Dialogue:'));
  if (!linhas) return null;

  let virguas = linhas.split(',')[1];

  // Formato: H:MM:SS.CS para segundos
    let partes = virguas.split(':');
    let horas = parseInt(partes[0]);
    let minutos = parseInt(partes[1]);
    let segundos = parseFloat(partes[2]);
    return horas * 3600 + minutos * 60 + segundos;
}
async function tempoUltimaLegenda(file) {
  const texto = await file.text();

let todas = texto.split('\n').filter(l => l.trim().startsWith('Dialogue:'));
let linhas = todas[todas.length - 1];

  if (!linhas) return null;

  let virguas = linhas.split(',')[1];

  // Formato: H:MM:SS.CS para segundos
    let partes = virguas.split(':');
    let horas = parseInt(partes[0]);
    let minutos = parseInt(partes[1]);
    let segundos = parseFloat(partes[2]);
    return horas * 3600 + minutos * 60 + segundos;
}
form.addEventListener('submit', async e => {
  e.preventDefault();

  const bar = document.getElementById('bar');
  bar.style.width = '0%';
  bar.innerText = '0%';

  const data = new FormData(form);
  const res  = await fetch('gerar.php', { method: 'POST', body: data });
  const json = await res.json();

  const ev = new EventSource('progress.php?cmd=' + encodeURIComponent(json.cmd));

  ev.onmessage = e => {
    if (e.data.startsWith('out_time_ms=')) {
      const ms  = parseInt(e.data.replace('out_time_ms=', ''));
      const pct = Math.min(100, (ms / (json.total * 1000000)) * 100);
      bar.style.width = pct.toFixed(1) + '%';
      bar.innerText  = pct.toFixed(1) + '%';
    }

    if (e.data === 'progress=end') {
      bar.style.width = '100%';
      bar.innerText  = '100%';
      ev.close();
      window.location = json.out;
    }
  };
});
</script>

</body>

</html>