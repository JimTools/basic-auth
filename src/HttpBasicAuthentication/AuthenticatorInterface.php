<?php

declare(strict_types=1);

namespace Tuupola\Middleware\HttpBasicAuthentication;

/**
 * @phpstan-type User array<string,string>
 */
interface AuthenticatorInterface
{
    /**
     * @param array{user:null|string, password:null|string} $arguments
     */
    public function __invoke(array $arguments): bool;
}
