const initModeloGrafico = 'line';
const colors = ['#ff8a65', '#b9f6ca', '#26c6da', '#03a9f4', '#40c4ff', '#64ffda', '#84ffff', '#4caf50',
'#69f0ae', '#76ff03', '#cddc39', '#c6ff00', '#ffb74d', '#e65100', '#ff8a65', '#b9f6ca', '#26c6da', '#03a9f4',
'#40c4ff', '#64ffda', '#84ffff', '#4caf50', '#69f0ae', '#76ff03', '#cddc39', '#c6ff00', '#ffb74d', '#e65100',
'#ff8a65', '#b9f6ca'];

var DADOSFATURAMENTO = [];
var MODELO = initModeloGrafico;
var chartInstance = null;

$(function () {
	faturamentoDosUltimosSeteDias();
	$(window).on('resize', function () {
		if (chartInstance && DADOSFATURAMENTO && DADOSFATURAMENTO.length) {
			// redesenha mantendo modelo e dados atuais
			montaGraficoFaturamento(MODELO, DADOSFATURAMENTO);
		}
	});
});

function montaGraficoFaturamento(modelo, dados){
	if (chartInstance) {
		try { chartInstance.destroy(); } catch (e) {}
		chartInstance = null;
	}

	var $box = $('#novo-faturamento');
	if (!$box.length) {
		console.warn('Container #novo-faturamento nao encontrado');
		return;
	}
	$box.html('<canvas id="grafico-faturamento"></canvas>');
	var ctx = document.getElementById('grafico-faturamento');
	if (!ctx) return;

	chartInstance = new Chart(ctx, {
		type: modelo || initModeloGrafico,
		data: {
			labels: constroiLabel(dados),
			datasets: [{
				label: 'Valor',
				backgroundColor: constroiColor(dados),
				borderColor: '#565',
				data: constroiData(dados),
			}]
		},
		options: {
			responsive: true,
			maintainAspectRatio: false,
			legend: {
				display: (modelo === 'pie'),
				position: 'bottom'
			},
			layout: {
				padding: { top: 8, right: 8, bottom: 4, left: 4 }
			},
			scales: modelo === 'pie' ? {} : {
				yAxes: [{
					ticks: {
						beginAtZero: true,
						fontSize: 12,
						fontStyle: 'bold',
						fontColor: '#333',
						padding: 8
					},
					gridLines: {
						color: 'rgba(0,0,0,0.06)'
					}
				}],
				xAxes: [{
					ticks: {
						fontSize: 11,
						fontColor: '#555',
						maxRotation: 45,
						minRotation: 0,
						autoSkip: true,
						maxTicksLimit: 12
					},
					gridLines: {
						display: false
					}
				}]
			}
		}
	});
}

function constroiLabel(dados){
	let temp = [];
	(dados || []).map((v) => {
		temp.push(v.data);
	})
	return temp;
}

function constroiData(dados){
	let temp = [];
	(dados || []).map((v) => {
		temp.push(v.total);
	})
	return temp;
}

function constroiColor(dados){
	let temp = [];
	let cont = 0;
	(dados || []).map((v) => {
		temp.push(colors[cont % colors.length]);
		cont++;
	})
	return temp;
}

function alteraModeloGrafico(modelo){
	if (!modelo) {
		modelo = $('input[name="tipo_grafico"]:checked').val() || initModeloGrafico;
	}
	MODELO = modelo;
	montaGraficoFaturamento(modelo, DADOSFATURAMENTO);
}

function faturamentoDosUltimosSeteDias(){
	$.get(path + 'graficos/faturamentoDosUltimosSeteDias')
	.done((success) => {
		DADOSFATURAMENTO = success;
		montaGraficoFaturamento(initModeloGrafico, success);
	})
	.fail((err) => {
		console.log(err)
		alert('Erro ao buscar dados de faturamento')
	})
}

function filtrar(){
	let data_inicial = $('#data_inicial').val();
	let data_final = $('#data_final').val();
	let js = {
		data_inicial: data_inicial,
		data_final: data_final
	}
	$.get(path + 'graficos/faturamentoFiltrado', js)
	.done((success) => {
		DADOSFATURAMENTO = success;
		montaGraficoFaturamento(MODELO, success);
	})
	.fail((err) => {
		console.log(err)
		alert('Erro ao buscar dados de faturamento')
	})
}
