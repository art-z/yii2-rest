<?php
namespace app\components;

use Firebase\JWT\JWT as FirebaseJwt;
use Firebase\JWT\Key;

final class JwtHelper {
    public static function encode(array $payload, string $secret, string $alg='HS256'): string {
        return FirebaseJwt::encode($payload, $secret, $alg);
    }
    public static function decode(string $token, string $secret, string $alg='HS256'): object {
        return FirebaseJwt::decode($token, new Key($secret, $alg));
    }
}
