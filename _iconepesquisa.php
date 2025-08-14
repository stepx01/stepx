
<style>
  
  #pesquisaContainer {
    position: fixed;
    top: 60px; 
    right: -100%;
    width: 300px;
    max-width: 90%;
    background-color: #fff;
    border: 1px solid #ccc;
    padding: 15px;
    box-shadow: -2px 0 8px rgba(0, 0, 0, 0.2);
    transition: right 0.3s ease-in-out;
    z-index: 9999;
  }

  #pesquisaContainer.mostrar {
    right: 10px;
  }

  #botaoPesquisa {
    cursor: pointer;
    font-size: 1.5rem;
    color: #fff;
  }

 
  #botaoPesquisa {
    position: relative;
  }


  #fecharPesquisa {
    position: absolute;
    top: 5px;
    right: 10px;
    font-size: 1.2rem;
    color: #666;
    cursor: pointer;
  }
</style>


<span id="botaoPesquisa">
  <i class="bi bi-search"></i>
</span>


<div id="pesquisaContainer">
  <span id="fecharPesquisa">&times;</span>
  <?php include('_barradepesquisa.php'); ?>
</div>

<script>
  const botaoPesquisa = document.getElementById('botaoPesquisa');
  const container = document.getElementById('pesquisaContainer');
  const fecharBtn = document.getElementById('fecharPesquisa');


  botaoPesquisa.addEventListener('click', () => {
    container.classList.add('mostrar');
  });

  fecharBtn.addEventListener('click', () => {
    container.classList.remove('mostrar');
  });

  document.addEventListener('click', function(e) {
    if (!container.contains(e.target) && !botaoPesquisa.contains(e.target)) {
      container.classList.remove('mostrar');
    }
  });
</script>
