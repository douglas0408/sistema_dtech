<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TokenWeb;
use App\Support\OneSignalToken;

/**
 * Token OneSignal: validacao + persistencia + rotacao.
 * Rota (grupo autenticar):
 *   Route::match(['get','post'], '/saveTokenWeb', 'PushTokenController@saveTokenWeb');
 */
class PushTokenController extends Controller
{
	public function save(Request $request)
	{
		return $this->saveTokenWeb($request);
	}

	public function saveTokenWeb(Request $request)
	{
		$token = trim((string) $request->input('token', $request->query('token')));
		$userId = (int) $request->input('user', $request->query('user'));
		$rotate = $request->input('rotate', $request->query('rotate'));
		$rotate = ($rotate === null || $rotate === '' || $rotate === '1' || $rotate === 1 || $rotate === true);

		$token = preg_replace('/\s+/', '', $token);

		if ($token === '') {
			return response()->json(['status' => 'ignored', 'reason' => 'token vazio', 'valid' => false], 422);
		}

		if (!OneSignalToken::isValidFormat($token)) {
			return response()->json([
				'status' => 'ignored',
				'reason' => 'token com formato invalido',
				'valid' => false,
			], 422);
		}

		try {
			$tk = TokenWeb::where('token', $token)->first();

			if (!$tk) {
				$tk = new TokenWeb();
				$tk->token = $token;
				$tk->cliente_id = $userId > 0 ? $userId : null;
				$tk->save();
				$status = 'insert';
			} else {
				$status = 'update';
				if ($userId > 0) {
					$tk->cliente_id = $userId;
				}
				$tk->save();
			}

			$removed = 0;
			if ($rotate && $userId > 0) {
				$removed = (int) TokenWeb::where('cliente_id', $userId)
					->where('token', '!=', $token)
					->delete();
			}

			return response()->json([
				'status' => $status,
				'cliente_id' => $tk->cliente_id,
				'valid' => true,
				'rotated' => (bool) $rotate,
				'removed_old' => $removed,
				'persisted' => true,
			]);
		} catch (\Throwable $e) {
			\Log::error('PushToken saveTokenWeb: '.$e->getMessage());
			return response()->json(['status' => 'error', 'message' => $e->getMessage(), 'valid' => false], 500);
		}
	}
}
