<?php

declare(strict_types=1);

namespace Tuupola\Middleware\HttpBasicAuthentication;

use Psr\Http\Message\ServerRequestInterface;

/**
 * @phpstan-type Options array{
 *     path?: list<string>,
 *     ignore?: list<string>
 * }
 */
final class RequestPathRule implements RuleInterface
{
    /**
     * Stores all the options passed to the rule.
     *
     * @var array{
     *      path: list<string>,
     *      ignore: list<string>
     *  }
     */
    private array $options = [
        'path' => ['/'],
        'ignore' => [],
    ];

    /**
     * @param Options $options
     */
    public function __construct(array $options = [])
    {
        $this->options = array_merge($this->options, $options);
    }

    public function __invoke(ServerRequestInterface $request): bool
    {
        $uri = rawurldecode('/' . $request->getUri()->getPath());
        $uri = (string) preg_replace('#/+#', '/', $uri);
        $canIgnore = preg_match('#/\.{1,2}(/|$)#', $uri) !== 1;
        $ignoreList = $canIgnore ? (array) $this->options['ignore'] : [];

        // If request path is matches ignore should not authenticate.
        foreach ($ignoreList as $ignore) {
            $ignore = rtrim($ignore, '/');
            if ((bool) preg_match("@^{$ignore}(/.*)?$@", $uri)) {
                return false;
            }
        }

        // Otherwise check if path matches and we should authenticate.
        foreach ((array) $this->options['path'] as $path) {
            $path = rtrim($path, '/');
            if ((bool) preg_match("@^{$path}(/.*)?$@", $uri)) {
                return true;
            }
        }

        return false;
    }
}
