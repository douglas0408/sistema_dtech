(function () {
	function parseReais(v) {
		v = String(v || '').trim().replace(/R\$\s?/gi, '').replace(/\s/g, '');
		if (!v) return 0;
		if (v.indexOf(',') >= 0) {
			v = v.replace(/\./g, '').replace(',', '.');
		} else if (v.indexOf('.') >= 0 && v.split('.')[1] && v.split('.')[1].length === 2) {
			v = v.replace(/[^\d.]/g, '');
		}
		var n = parseFloat(v);
		return isNaN(n) ? 0 : n;
	}
	function fmt(n) {
		try {
			return Number(n).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
		} catch (e) {
			return 'R$ ' + Number(n).toFixed(2).replace('.', ',');
		}
	}
	function enhanceModal() {
		var modal = document.getElementById('modal1');
		if (!modal || modal.getAttribute('data-abv') === '1') return;
		var title = modal.querySelector('.modal-title');
		if (title) title.textContent = 'Abrir caixa';
		var body = modal.querySelector('.modal-body');
		var input = modal.querySelector('#valor');
		if (!body || !input) return;
		try {
			if (window.jQuery && jQuery(input).unmask) jQuery(input).unmask();
			if (window.jQuery && jQuery(input).maskMoney) jQuery(input).maskMoney('destroy');
		} catch (e) {}
		input.classList.remove('money');
		input.setAttribute('inputmode', 'decimal');
		input.setAttribute('placeholder', '100');
		var lab = body.querySelector('label');
		if (lab) {
			lab.className = 'abv-lab';
			lab.textContent = 'Valor de abertura';
		}
		if (!body.querySelector('.abv-preview')) {
			var prev = document.createElement('div');
			prev.className = 'abv-preview';
			prev.innerHTML = '<span>Valor que entra no caixa</span><strong id="abv-preview-val">R$ 0,00</strong>';
			body.appendChild(prev);
			var help = document.createElement('div');
			help.className = 'abv-help';
			help.textContent = 'Digite 100 para R$ 100,00. Use vírgula só se precisar de centavos, ex: 100,50.';
			body.appendChild(help);
		}
		function refresh() {
			var el = document.getElementById('abv-preview-val');
			if (el) el.textContent = fmt(parseReais(input.value));
		}
		input.addEventListener('input', refresh);
		input.addEventListener('keyup', refresh);
		input.addEventListener('blur', function () {
			var n = parseReais(input.value);
			if (input.value !== '') input.value = n.toFixed(2).replace('.', ',');
			refresh();
		});
		refresh();
		modal.setAttribute('data-abv', '1');
	}
	function wrapAbrir() {
		if (typeof window.abrirCaixa !== 'function' || window.abrirCaixa._reaisOk) return;
		var orig = window.abrirCaixa;
		window.abrirCaixa = function () {
			var el = document.getElementById('valor');
			if (el) el.value = parseReais(el.value).toFixed(2).replace('.', ',');
			return orig.apply(this, arguments);
		};
		window.abrirCaixa._reaisOk = true;
	}
	function init() {
		enhanceModal();
		wrapAbrir();
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
	setTimeout(init, 400);
	setTimeout(init, 1200);
	if (window.jQuery) {
		jQuery(document).on('shown.bs.modal', '#modal1', init);
	}
})();
