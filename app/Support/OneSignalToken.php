<?php

namespace App\Support;

use App\Models\TokenWeb;
use App\Models\TokenClienteDelivery;

/**
 * Validacao e limpeza de tokens OneSignal (player / subscription IDs).
 */
class OneSignalToken
{
	/**
	 * Formato aceito: UUID OneSignal ou ID alfanumerico longo.
	 */
	public static function isValidFormat($token)
	{
		$token = trim((string) $token);
		if ($token === '' || strlen($token) < 10 || strlen($token) > 220) {
			return false;
		}
		// UUID (player_id classico)
		if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $token)) {
			return true;
		}
		// Subscription / tokens longos OneSignal
		if (preg_match('/^[0-9a-zA-Z\-_]{12,220}$/', $token)) {
			return true;
		}
		return false;
	}

	/** Filtra lista mantendo so formatos validos (unicos). */
	public static function filter(array $tokens)
	{
		$out = [];
		foreach ($tokens as $t) {
			$t = trim((string) $t);
			if (self::isValidFormat($t)) {
				$out[$t] = $t;
			}
		}
		return array_values($out);
	}

	/**
	 * Remove do banco tokens que o OneSignal reportou como invalid_player_ids
	 * (ou lista manual).
	 */
	public static function purgeInvalid(array $invalidIds)
	{
		$invalidIds = self::filter($invalidIds);
		if (count($invalidIds) === 0) {
			return 0;
		}
		$n = 0;
		try {
			$n += (int) TokenWeb::whereIn('token', $invalidIds)->delete();
		} catch (\Throwable $e) {
			\Log::warning('OneSignalToken purge TokenWeb: '.$e->getMessage());
		}
		try {
			$n += (int) TokenClienteDelivery::whereIn('token', $invalidIds)->delete();
		} catch (\Throwable $e) {
			\Log::warning('OneSignalToken purge TokenClienteDelivery: '.$e->getMessage());
		}
		try {
			// alguns registros guardam o id em user_id
			$n += (int) TokenClienteDelivery::whereIn('user_id', $invalidIds)->delete();
		} catch (\Throwable $e) {}
		return $n;
	}

	/** Extrai invalid_player_ids / invalid_subscription_ids da resposta OneSignal. */
	public static function extractInvalidFromResponse($json)
	{
		$ids = [];
		if (!is_array($json)) {
			return $ids;
		}
		foreach (['invalid_player_ids', 'invalid_subscription_ids'] as $key) {
			if (!empty($json[$key]) && is_array($json[$key])) {
				foreach ($json[$key] as $id) {
					$ids[] = $id;
				}
			}
		}
		// errors pode vir como objeto { "invalid_player_ids": [...] }
		if (!empty($json['errors']) && is_array($json['errors'])) {
			foreach ($json['errors'] as $k => $v) {
				if (is_string($k) && (strpos($k, 'invalid_') === 0) && is_array($v)) {
					foreach ($v as $id) {
						$ids[] = $id;
					}
				}
				if (is_array($v)) {
					foreach (['invalid_player_ids', 'invalid_subscription_ids'] as $key) {
						if (!empty($v[$key]) && is_array($v[$key])) {
							foreach ($v[$key] as $id) {
								$ids[] = $id;
							}
						}
					}
				}
			}
		}
		return self::filter($ids);
	}
}
