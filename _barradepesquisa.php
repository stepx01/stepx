<h1>Pesquisa</h1>

<input 
  type="text" 
  id="campoBusca" 
  class="form-control" 
  placeholder="Digite o nome do produto..." 
  autocomplete="off" 
  style="max-width: 400px;"
>

<div class="resultados mt-3" id="resultadosBusca"></div>

<script>
  const campoBusca = document.getElementById('campoBusca');
  const resultados = document.getElementById('resultadosBusca');

  campoBusca.addEventListener('input', function () {
    const termo = campoBusca.value.trim();

    if (termo.length === 0) {
      resultados.innerHTML = '';
      return;
    }

    fetch('busca.php?term=' + encodeURIComponent(termo))
      .then(res => res.text())
      .then(html => resultados.innerHTML = html)
      .catch(() => resultados.innerHTML = '<p>Erro ao buscar resultados.</p>');
  });
</script>
