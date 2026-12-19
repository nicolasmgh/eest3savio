<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Contraseñas con Argon2id. Los hashes viejos (bcrypt del seed o de cuentas
 * anteriores) siguen funcionando y se re-hashean solos al iniciar sesión.
 */
final class Password
{
    private const string ALGO = PASSWORD_ARGON2ID;

    /** Hash para comparar cuando la cuenta no existe (mismo tiempo de respuesta). */
    private const string DUMMY = '$argon2id$v=19$m=65536,t=4,p=1$SmV3OFpPbms3bTJES2J3dw$MnK2Djl2KtV6Qqdqy+1Kn/kyNShyzsWgTuDm57ujS4A';

    public static function hash(string $plain): string
    {
        return password_hash($plain, self::ALGO);
    }

    public static function verify(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }

    public static function needsRehash(string $hash): bool
    {
        return password_needs_rehash($hash, self::ALGO);
    }

    public static function dummyVerify(string $plain): void
    {
        password_verify($plain, self::DUMMY);
    }
}
