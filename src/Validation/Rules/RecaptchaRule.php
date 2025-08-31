<?php

declare(strict_types=1);

namespace Thinkycz\LaravelCore\Validation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Thinkycz\LaravelCore\Support\Config;
use Thinkycz\LaravelCore\Support\Resolver;
use Thinkycz\LaravelCore\Support\Trans;

class RecaptchaRule implements ValidationRule
{
    /**
     * Create a new rule instance.
     */
    public function __construct(protected string $secret, protected string $message = 'validation.invalid') {}

    /**
     * @inheritDoc
     */
    public function validate(mixed $attribute, mixed $value, Closure $fail): void
    {
        if (Config::inject()->appEnvIs(['local', 'testing'])) {
            return;
        }

        /**
         * @phpstan-ignore-next-line
         */
        $response = Resolver::resolveHttpClientFactory()
            ->accept('application/json')
            ->asForm()
            ->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $this->secret,
                'response' => $value,
            ]);

        if ($response->successful() && $response->json('success') === true) {
            return;
        }

        $fail(Trans::inject()->assertString($this->message));
    }
}
