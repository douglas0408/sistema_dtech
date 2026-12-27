
function removeItem(id){
	$.get(path+'carrinho/removeItem/'+id, 
		function(data) {
			location.reload();
		})
}

function refresh(id){
	let qtd = $('#qtd_item_'+id).val()

	$.get(path+'carrinho/refreshItem/'+id+'/'+qtd, 
		function(data) {
				//console.log(data)
				location.reload();
			})
}

(function(){
	function atualizaFloat(){
		var totalEl = document.getElementById('wa-float-total');
		var badge = document.getElementById('wa-float-badge');
		var fab = document.getElementById('wa-float-cart');
		if(!totalEl && !badge) return;
		var base = (typeof path !== 'undefined' && path) ? path : '/';
		fetch(base + 'carrinho/resumo', { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
		.then(function(r){ return r.json(); })
		.then(function(d){
			if(!d) return;
			if(totalEl){
				totalEl.textContent = d.total_fmt || ('R$ ' + Number(d.total||0).toFixed(2).replace('.', ','));
			}
			if(badge && typeof d.count !== 'undefined'){
				badge.textContent = String(parseInt(d.count,10)||0);
			}
			if(fab && typeof d.count !== 'undefined'){
				fab.setAttribute('data-count', String(parseInt(d.count,10)||0));
				if(d.count > 0) fab.classList.add('has-items');
				else fab.classList.remove('has-items');
			}
			if(typeof window.waCartBump === 'function' && typeof d.total === 'number'){
				window.waCartBump({ count: Number(d.count||0), total: Number(d.total||0) });
			}
		})
		.catch(function(){});
	}
	if(document.readyState === 'loading'){
		document.addEventListener('DOMContentLoaded', atualizaFloat);
	} else {
		atualizaFloat();
	}
	window.waAtualizaCarrinhoFloat = atualizaFloat;
})();
