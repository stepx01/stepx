$(document).ready(function(){
  $('#inputBusca').on('input', function(){
    const query = $(this).val().trim();
    if (!query) {
      $('#resultados').hide();
      return;
    }
    $.getJSON('busca_produto.php', { term: query }, function(data){
      const ul = $('#resultados').empty();
      if (data.length > 0) {
        data.forEach(item => {
          const li = $('<li>')
            .addClass('list-group-item')
            .text(`${item.nome_produto} — R$${parseFloat(item.preco_produto).toFixed(2)}`)
            .on('click', function() {
              $('#inputBusca').val(item.nome_produto);
              ul.hide();
            });
          ul.append(li);
        });
        ul.show();
      } else {
        ul.hide();
      }
    });
  });

  $(document).click(function(e){
    if (!$(e.target).closest('#formBusca').length) {
      $('#resultados').hide();
    }
  });
});
