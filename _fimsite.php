<?php
// _fimsite.php - Rodapé padrão com fundo preto e texto claro com modais para políticas
?>

<footer style="background-color: #000; padding: 20px 15px; font-family: Arial, sans-serif; font-size: 14px; color: #ddd; border-top: 1px solid #222; margin-top: 40px;">
  <div style="max-width: 1000px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 20px;">
    
    <div style="flex: 1 1 200px; min-width: 200px;">
      <h4 style="margin-bottom: 10px; color: #fff;">Políticas do Site</h4>
      <ul style="list-style: none; padding-left: 0; line-height: 1.6;">
        <li><a href="#" data-bs-toggle="modal" data-bs-target="#modalPrivacidade" style="color: #66ccff; text-decoration: none; cursor:pointer;">Política de Privacidade</a></li>
        <li><a href="#" data-bs-toggle="modal" data-bs-target="#modalTermos" style="color: #66ccff; text-decoration: none; cursor:pointer;">Termos de Uso</a></li>
        <li><a href="#" data-bs-toggle="modal" data-bs-target="#modalCookies" style="color: #66ccff; text-decoration: none; cursor:pointer;">Política de Cookies</a></li>
      </ul>
    </div>

    <div style="flex: 1 1 200px; min-width: 200px;">
      <h4 style="margin-bottom: 10px; color: #fff;">Contato</h4>
      <address style="font-style: normal; line-height: 1.6; color: #ccc;">
        STEPX<br>
        Rua dos Administradores, 99<br>
        São Paulo - SP<br>
        CEP: 01234-567<br><br>
        Email: <a href="mailto:contato@loja-tenis.com" style="color: #66ccff; text-decoration: none;">stepx@gmail.com</a><br>
        Telefone: <a href="tel:+5511999999999" style="color: #66ccff; text-decoration: none;">(11) 1234-6789</a>
      </address>
    </div>

    <div style="flex: 1 1 200px; min-width: 200px;">
      <h4 style="margin-bottom: 10px; color: #fff;">Redes Sociais</h4>
      <ul style="list-style: none; padding-left: 0; display: flex; gap: 10px;">
        <li><a href="https://www.facebook.com/people/Stepx-Guilherme-e-Kaua/pfbid0XLScSUsW2YLZchxgvhFFSM3whTEHmE3HSZqAQQDu2gXQh4aHffSsobdKaPSxyX5Wl/" target="_blank" rel="noopener noreferrer" style="color: #3b5998; font-weight: bold; text-decoration: none;">Facebook</a></li>
        <li><a href="https://www.instagram.com/stepxgk" target="_blank" rel="noopener noreferrer" style="color: #E4405F; font-weight: bold; text-decoration: none;">Instagram</a></li>
      
      </ul>
    </div>
    
  </div>

  <div style="text-align: center; margin-top: 15px; font-size: 13px; color: #555;">
    &copy; <?= date('Y') ?> STEPX. Todos os direitos reservados.
  </div>
</footer>

<!-- Modal Política de Privacidade -->
<div class="modal fade" id="modalPrivacidade" tabindex="-1" aria-labelledby="modalPrivacidadeLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="background-color: #121212; color: #ddd;">
      <div class="modal-header">
        <h5 class="modal-title" id="modalPrivacidadeLabel">Política de Privacidade - STEPX</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <p>A STEPX valoriza a sua privacidade e está comprometida em proteger seus dados pessoais. Esta política explica como coletamos, usamos, armazenamos e protegemos suas informações pessoais ao utilizar nosso site e serviços.</p>

        <h5>1. Informações que coletamos</h5>
        <p>Coletamos informações para fornecer e melhorar nossos serviços, incluindo:</p>
        <ul>
          <li><strong>Dados fornecidos por você:</strong> como nome completo, e-mail, telefone, endereço para entrega e informações de pagamento.</li>
          <li><strong>Dados de navegação:</strong> informações sobre como você interage com nosso site, como páginas visitadas, produtos visualizados, tempo de permanência e cliques.</li>
          <li><strong>Dados técnicos:</strong> endereço IP, tipo de dispositivo, sistema operacional e navegador utilizados para acessar nosso site.</li>
        </ul>

        <h5>2. Uso das informações</h5>
        <p>Utilizamos seus dados para:</p>
        <ul>
          <li>Processar e gerenciar seus pedidos e entregas com eficiência.</li>
          <li>Comunicar atualizações sobre seus pedidos, promoções e novidades.</li>
          <li>Personalizar sua experiência no site, recomendando produtos e conteúdos relevantes.</li>
          <li>Garantir a segurança e prevenir fraudes em nosso sistema.</li>
          <li>Analisar dados para melhorar nossos serviços e desenvolver novos produtos.</li>
        </ul>

        <h5>3. Compartilhamento e divulgação de dados</h5>
        <p>Seus dados pessoais são mantidos em sigilo e não são vendidos ou compartilhados com terceiros para fins comerciais sem seu consentimento explícito.</p>
        <p>Podemos compartilhar informações com parceiros confiáveis para processamento de pagamentos, entregas e serviços essenciais para o funcionamento do site, sempre sob contratos que garantem a proteção dos seus dados.</p>

        <h5>4. Segurança das informações</h5>
        <p>Implementamos medidas técnicas e administrativas para proteger seus dados contra acessos não autorizados, perda, alteração ou divulgação indevida.</p>
        <p>Usamos criptografia durante o processo de pagamento e protocolos seguros para transmissão dos seus dados.</p>

        <h5>5. Retenção dos dados</h5>
        <p>Seus dados serão armazenados enquanto necessários para cumprir os propósitos desta política ou conforme exigido por lei.</p>

        <h5>6. Seus direitos</h5>
        <p>Você tem direito a acessar, corrigir, atualizar ou solicitar a exclusão dos seus dados pessoais. Também pode retirar seu consentimento para o uso dos dados a qualquer momento, desde que isso não impeça o uso dos serviços contratados.</p>
        <p>Para exercer esses direitos, entre em contato pelo e-mail <a href="mailto:contato@loja-tenis.com" style="color:#66ccff;">contato@loja-tenis.com</a>.</p>

        <h5>7. Cookies e tecnologias similares</h5>
        <p>Utilizamos cookies para melhorar a navegação e personalizar sua experiência, conforme detalhado em nossa Política de Cookies.</p>

        <h5>8. Alterações nesta política</h5>
        <p>Esta Política de Privacidade pode ser atualizada periodicamente. Recomendamos que revise este documento regularmente para estar ciente de quaisquer mudanças.</p>

        <p>Ao continuar usando nosso site, você concorda com os termos desta Política de Privacidade.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Termos de Uso -->
<div class="modal fade" id="modalTermos" tabindex="-1" aria-labelledby="modalTermosLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="background-color: #121212; color: #ddd;">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTermosLabel">Termos de Uso - STEPX</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <p>Ao acessar e utilizar o site STEPX, você concorda em cumprir os seguintes termos e condições, que regem o uso dos nossos serviços e conteúdo.</p>

        <h5>1. Uso permitido</h5>
        <p>Você concorda em usar o site apenas para fins legais e de acordo com todas as leis aplicáveis. É proibido usar o site para qualquer atividade fraudulenta, ilegal ou que viole direitos de terceiros.</p>

        <h5>2. Cadastro e segurança da conta</h5>
        <p>Para realizar compras, é necessário criar uma conta com informações verdadeiras, completas e atualizadas. Você é responsável por manter a confidencialidade da sua senha e por todas as atividades que ocorrerem em sua conta.</p>

        <h5>3. Produtos e preços</h5>
        <p>Os produtos oferecidos estão sujeitos à disponibilidade. Preços e promoções podem ser alterados sem aviso prévio. Nos reservamos o direito de corrigir erros de preços e descrições.</p>

        <h5>4. Processo de compra e pagamento</h5>
        <p>Ao efetuar uma compra, você concorda com a análise de crédito e uso de meios seguros para processamento do pagamento. O pedido será confirmado após aprovação do pagamento.</p>

        <h5>5. Entrega e devoluções</h5>
        <p>As condições de entrega e políticas de devolução estão descritas em seções específicas do site e devem ser observadas pelos usuários.</p>

        <h5>6. Propriedade intelectual</h5>
        <p>Todo conteúdo do site, incluindo textos, imagens, logos e marcas, são propriedade da STEPX ou de seus licenciadores e são protegidos por leis de direitos autorais.</p>

        <h5>7. Limitação de responsabilidade</h5>
        <p>Não nos responsabilizamos por danos indiretos ou consequenciais decorrentes do uso ou incapacidade de uso do site ou produtos adquiridos.</p>

        <h5>8. Modificações dos termos</h5>
        <p>Podemos modificar estes termos a qualquer momento, com as atualizações entrando em vigor imediatamente após publicação no site.</p>

        <h5>9. Legislação aplicável e foro</h5>
        <p>Estes termos são regidos pelas leis brasileiras. Qualquer disputa será resolvida no foro da comarca de São Paulo - SP.</p>

        <p>Se você não concordar com estes termos, por favor, não utilize nosso site.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Política de Cookies -->
<div class="modal fade" id="modalCookies" tabindex="-1" aria-labelledby="modalCookiesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="background-color: #121212; color: #ddd;">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCookiesLabel">Política de Cookies - STEPX</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <p>Nosso site utiliza cookies e tecnologias semelhantes para melhorar a experiência do usuário, analisar tráfego e fornecer conteúdo personalizado.</p>

        <h5>O que são cookies?</h5>
        <p>Cookies são pequenos arquivos de texto armazenados no seu dispositivo que ajudam o site a lembrar suas preferências, como idioma e login, e coletar informações sobre sua navegação.</p>

        <h5>Tipos de cookies que utilizamos</h5>
        <ul>
          <li><strong>Cookies essenciais:</strong> Necessários para o funcionamento básico do site, como segurança e autenticação.</li>
          <li><strong>Cookies de desempenho:</strong> Coletam informações sobre como os visitantes usam o site, para melhorar o desempenho.</li>
          <li><strong>Cookies de funcionalidade:</strong> Permitem que o site lembre escolhas feitas pelo usuário, como nome de usuário e preferências de idioma.</li>
          <li><strong>Cookies de publicidade:</strong> Utilizados para mostrar anúncios relevantes com base nos interesses do usuário.</li>
        </ul>

        <h5>Cookies de terceiros</h5>
        <p>Podemos utilizar serviços externos como Google Analytics, Facebook Pixel e outras plataformas que também usam cookies para análise de dados e publicidade.</p>

        <h5>Controle e gerenciamento</h5>
        <p>Você pode gerenciar as configurações de cookies no seu navegador, bloqueando ou excluindo cookies. Contudo, isso pode afetar algumas funcionalidades do site.</p>

        <h5>Consentimento</h5>
        <p>Ao continuar navegando no site STEPX, você concorda com o uso de cookies conforme descrito nesta política.</p>

        <h5>Atualizações da política</h5>
        <p>Podemos atualizar esta Política de Cookies a qualquer momento. Recomendamos revisá-la periodicamente.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>


<!-- Bootstrap 5 JS (necessário para os modais) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
