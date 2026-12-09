<?php

declare(strict_types=1);

namespace Tuupola\Middleware\HttpBasicAuthentication;

/**
 * @phpstan-import-type User from AuthenticatorInterface
 *
 * @phpstan-type Options array{users?: User}
 */
final class ArrayAuthenticator implements AuthenticatorInterface
{
    /**
     * Stores all the options passed to the authenticator.
     *
     * @var Options
     */
    private array $options;

    /**
     * @param Options $options
     */
    public function __construct(array $options = [])
    {
        // Default options.
        $this->options = [
            'users' => [],
        ];

        if ($options) {
            $this->options = array_merge($this->options, $options);
        }
    }

    public function __invoke(array $arguments): bool
    {
        $user = $arguments['user'] ?? '';
        $password = $arguments['password'] ?? '';

        // Unknown user.
        if (!isset($this->options['users'][$user])) {
            return false;
        }

        if (self::isHash($this->options['users'][$user])) {
            // Hashed password.
            return password_verify($password, $this->options['users'][$user]);
        }

        // Cleartext password.
        return $this->options['users'][$user] === $password;
    }

    private static function isHash(string $password): bool
    {
        return preg_match('/^\$(2|2a|2y)\$\d{2}\$.*/', $password) && (strlen($password) >= 60);
    }
}
