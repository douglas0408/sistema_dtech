<?php

namespace App\Http\Controllers;

/**
 * Expõe config Firebase a partir do .env (sem hardcode no Git).
 */
class FirebaseConfigController extends Controller
{
	protected function configArray()
	{
		return [
			'apiKey' => env('FIREBASE_API_KEY', getenv('FIREBASE_API_KEY') ?: ''),
			'authDomain' => env('FIREBASE_AUTH_DOMAIN', getenv('FIREBASE_AUTH_DOMAIN') ?: ''),
			'databaseURL' => env('FIREBASE_DATABASE_URL', getenv('FIREBASE_DATABASE_URL') ?: ''),
			'projectId' => env('FIREBASE_PROJECT_ID', getenv('FIREBASE_PROJECT_ID') ?: ''),
			'storageBucket' => env('FIREBASE_STORAGE_BUCKET', getenv('FIREBASE_STORAGE_BUCKET') ?: ''),
			'messagingSenderId' => env('FIREBASE_MESSAGING_SENDER_ID', getenv('FIREBASE_MESSAGING_SENDER_ID') ?: ''),
			'appId' => env('FIREBASE_APP_ID', getenv('FIREBASE_APP_ID') ?: ''),
			'measurementId' => env('FIREBASE_MEASUREMENT_ID', getenv('FIREBASE_MEASUREMENT_ID') ?: ''),
		];
	}

	/** JS: window.FIREBASE_CONFIG = {...} */
	public function configJs()
	{
		$json = json_encode($this->configArray(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		$body = "window.FIREBASE_CONFIG = {$json};\n";
		return response($body, 200)->header('Content-Type', 'application/javascript; charset=UTF-8')
			->header('Cache-Control', 'no-store, no-cache, must-revalidate');
	}

	/** Service worker dinâmico com config do .env */
	public function serviceWorker()
	{
		$json = json_encode($this->configArray(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		$js = <<<JS
importScripts('https://www.gstatic.com/firebasejs/6.3.4/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/6.3.4/firebase-messaging.js');
var firebaseConfig = {$json};
if (firebaseConfig && firebaseConfig.apiKey) {
  firebase.initializeApp(firebaseConfig);
  var messaging = firebase.messaging();
  messaging.setBackgroundMessageHandler(function(payload) {
    var title = (payload && payload.notification && payload.notification.title) ? payload.notification.title : 'Notificacao';
    var body = (payload && payload.notification && payload.notification.body) ? payload.notification.body : '';
    return self.registration.showNotification(title, { body: body, icon: '/firebase-logo.png' });
  });
}
JS;
		return response($js, 200)->header('Content-Type', 'application/javascript; charset=UTF-8')
			->header('Service-Worker-Allowed', '/')
			->header('Cache-Control', 'no-store, no-cache, must-revalidate');
	}
}
