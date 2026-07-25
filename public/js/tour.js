/**
 * Tour desativado — primeiro acesso / walkthrough removido.
 * Mantido vazio para não quebrar includes antigos.
 */
(function(){
	try{
		// limpa flags antigas do tour
		localStorage.removeItem('tour-slym');
		localStorage.removeItem('tour_current_step');
		localStorage.removeItem('tour_end');
	}catch(e){}
	// no-op se alguém chamar
	window.getTour = function(){ return { init:function(){}, start:function(){}, end:function(){} }; };
})();
