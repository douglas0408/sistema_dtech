<script>
(function(){
  var PATH = (location.pathname || '').replace(/\/+$/,'');
  if(PATH !== '/pedidos') return;

  var URL = '/pedidos/abertasLive';
  var lastSig = null;
  var timer = null;
  var started = false;

  function modalAberto(){
    try {
      if(document.querySelector('.modal.show, .modal.in, .swal2-container, .sweet-alert.visible')) return true;
      if(window.jQuery && jQuery('.modal:visible').length) return true;
    } catch(e){}
    return false;
  }

  function tick(){
    if(document.hidden) return;
    if(modalAberto()) return;
    fetch(URL, {credentials:'same-origin', headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}})
      .then(function(r){ return r.json(); })
      .then(function(j){
        if(!j || !j.ok) return;
        if(lastSig === null){ lastSig = j.sig; return; }
        if(j.sig && j.sig !== lastSig){
          lastSig = j.sig;
          location.reload();
        }
      })
      .catch(function(){});
  }

  function start(){
    if(started) return;
    started = true;
    tick();
    timer = setInterval(tick, 5000);
  }

  if(document.readyState === 'complete' || document.readyState === 'interactive'){
    setTimeout(start, 400);
  } else {
    document.addEventListener('DOMContentLoaded', function(){ setTimeout(start, 400); });
  }
})();
</script>
