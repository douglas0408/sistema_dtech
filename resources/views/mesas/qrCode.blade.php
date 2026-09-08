@extends('default.layout')
@section('content')
<div class="alert alert-info m-5">
	A geração de QR Code foi unificada na tela de <a href="/mesas"><strong>Mesas</strong></a>.
</div>
<script>location.replace('/mesas');</script>
@endsection
