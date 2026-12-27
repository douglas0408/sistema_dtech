(function(){
	function nomeCat(p){
		if(!p) return '';
		if(p.categoria && p.categoria.nome) return String(p.categoria.nome);
		if(p.delivery && p.delivery.categoria && p.delivery.categoria.nome) return String(p.delivery.categoria.nome);
		return '';
	}
	function ehPizzaDeVerdade(p){
		try{
			if(!p) return false;
			return /pizza/i.test(nomeCat(p));
		}catch(e){
			return false;
		}
	}
	window.pdvPizzaEhCategoria = function(p){
		return ehPizzaDeVerdade(p);
	};
	var _tentar = window.pdvPizzaTentar;
	window.pdvPizzaTentar = function(p){
		if(!ehPizzaDeVerdade(p)) return false;
		if(typeof _tentar === 'function') return _tentar(p);
		return false;
	};
})();