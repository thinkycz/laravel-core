<?php

declare(strict_types=1);

namespace Thinkycz\LaravelCore\Http;

class ApiFormRequest extends SecureFormRequest
{
    /**
     * @inheritDoc
     */
    public function validateResolved(): void {}
}
