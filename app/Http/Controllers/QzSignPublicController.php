<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QzSignPublicController extends Controller
{
	public function sign(Request $request)
	{
		$toSign = $request->input('request');
		if(($toSign === null || $toSign === '') && $request->getContent()){
			$json = json_decode($request->getContent(), true);
			if(is_array($json) && isset($json['request'])) $toSign = $json['request'];
		}
		if($toSign === null || $toSign === ''){
			return response('Missing request data', 400)->header('Content-Type', 'text/plain; charset=UTF-8');
		}
		$keyPaths = [
			storage_path('app/qz/private-key.pem'),
			base_path('storage/app/qz/private-key.pem'),
		];
		$keyPem = null;
		foreach($keyPaths as $p){
			if(is_file($p) && is_readable($p)){ $keyPem = file_get_contents($p); break; }
		}
		if(!$keyPem){
			return response('Private key not found', 500)->header('Content-Type', 'text/plain; charset=UTF-8');
		}
		$privateKey = openssl_pkey_get_private($keyPem);
		if(!$privateKey){
			return response('Invalid private key', 500)->header('Content-Type', 'text/plain; charset=UTF-8');
		}
		$signature = '';
		$ok = openssl_sign($toSign, $signature, $privateKey, OPENSSL_ALGO_SHA512);
		if(!$ok) $ok = openssl_sign($toSign, $signature, $privateKey, 'sha512');
		if(!$ok || $signature === ''){
			return response('openssl_sign failed', 500)->header('Content-Type', 'text/plain; charset=UTF-8');
		}
		return response(base64_encode($signature), 200)->header('Content-Type', 'text/plain; charset=UTF-8');
	}

	public function certificate()
	{
		$paths = [
			public_path('qz/digital-certificate.txt'),
			storage_path('app/qz/digital-certificate.txt'),
		];
		foreach($paths as $p){
			if(is_file($p)){
				return response(file_get_contents($p), 200)->header('Content-Type', 'text/plain; charset=UTF-8');
			}
		}
		return response('certificate not found', 404)->header('Content-Type', 'text/plain');
	}
}
