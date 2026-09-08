@extends('auto_atendimento.default')
@section('content')
@php
	$autoConfig = $autoConfig ?? null;
	$banners = $autoConfig ? $autoConfig->listaBanners() : [];
	$intervalo = $autoConfig ? $autoConfig->intervalo() : 5;
@endphp
<div class="aa-hero" style="align-items:flex-end;padding:24px 20px 12vh;">
	<div class="aa-hero-bg" id="aa-bg">
		@if(count($banners))
			@foreach($banners as $i => $b)
				<div class="slide {{ $i===0 ? 'active' : '' }}" style="background-image:url('{{ asset($b) }}')"></div>
			@endforeach
		@else
			<div class="slide active" style="background:linear-gradient(135deg,#0f172a,#1e3a5f 50%,#0f766e)"></div>
		@endif
		<div class="overlay"></div>
	</div>

	<div class="aa-hero-card" style="background:transparent;box-shadow:none;max-width:420px;padding:0;margin-bottom:0;width:100%">
		@if(session()->has('message_erro'))
			<div class="aa-alert err" style="margin-bottom:16px">{{ session('message_erro') }}</div>
		@endif
		<form method="post" action="/atendimento/iniciar" style="margin:0">
			@csrf
			<button type="submit" class="aa-btn aa-btn-xl aa-btn-primary" style="box-shadow:0 12px 40px rgba(0,0,0,.4);font-size:1.5rem;padding:28px 32px">
				Iniciar atendimento <i class="fa fa-play"></i>
			</button>
		</form>
	</div>
</div>
@endsection

@section('scripts')
<script>
(function(){
	var slides = document.querySelectorAll('#aa-bg .slide');
	if(slides.length < 2) return;
	var i = 0;
	var sec = {{ (int)$intervalo }} * 1000;
	setInterval(function(){
		slides[i].classList.remove('active');
		i = (i + 1) % slides.length;
		slides[i].classList.add('active');
	}, sec);
})();
</script>
@endsection
