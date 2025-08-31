<?php

declare(strict_types=1);

namespace Thinkycz\LaravelCore\Http\JsonApi;

use Closure;
use Illuminate\Support\Collection;
use Thinkycz\LaravelCore\Models\BaseModel;
use Thinkycz\LaravelCore\Models\BaseUser;
use Thinkycz\LaravelCore\Models\Pivot;

class ModelRelationship extends JsonApiRelationship
{
    /**
     * Constructor.
     *
     * @template T of BaseModel|BaseUser|Pivot
     *
     * @param Collection<array-key, T>|T|null $resource
     * @param ?Closure(): array<string, mixed> $closureMeta
     */
    public function __construct(mixed $resource, Closure|null $closureMeta = null)
    {
        parent::__construct($resource, static fn(BaseModel|BaseUser|Pivot $model): JsonApiResource => $model->embedResource(), $closureMeta);
    }
}
