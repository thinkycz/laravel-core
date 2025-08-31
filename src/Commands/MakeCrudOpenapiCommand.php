<?php

declare(strict_types=1);

namespace Thinkycz\LaravelCore\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Support\Str;
use Thinkycz\LaravelCore\Support\Typer;
use Symfony\Component\Console\Input\InputOption;

class MakeCrudOpenapiCommand extends GeneratorCommand
{
    /**
     * @inheritDoc
     */
    protected $name = 'make:crud-openapi';

    /**
     * @inheritDoc
     */
    protected $description = 'Create CRUD openapi for a given model';

    /**
     * @inheritDoc
     */
    protected $type = 'Model';

    /**
     * @inheritDoc
     */
    public function handle(): bool
    {
        $path = $this->laravel->basePath('public/docs/openapi_v1.json');

        if ($this->files->exists($path) === false) {
            $this->components->error('Openapi file [public/docs/openapi_v1.json] does not exist.');

            return false;
        }

        $namespaceModel = $this->option('model') !== null
            ? $this->qualifyModel(Typer::parseString($this->option('model')))
            : $this->qualifyModel(Typer::parseString($this->guessModelName($this->getNameInput())));

        $model = \class_basename($namespaceModel);

        $table = Str::of($model)->plural()->lower()->toString();

        $openApi = $this->files->get($path);

        $json = Typer::assertArray(\json_decode($openApi, true));

        $json['tags'] = \array_merge(Typer::assertArray($json['tags']), [
            [
                'name' => $table,
                'description' => $model,
            ],
        ]);

        $json['paths']["/{$table}/index"] = [
            'get' => [
                'tags' => [$table],
                'summary' => "Index {$table}",
                'description' => "Index {$table}\n\nUser must be authenticated",
                'operationId' => "get_{$table}_index",
                'parameters' => [
                    [
                        'description' => 'sort',
                        'in' => 'query',
                        'name' => 'sort[]',
                        'schema' => [
                            'description' => 'sort',
                            'type' => 'array',
                            'items' => [
                                'description' => 'sort',
                                'type' => 'string',
                                'enum' => ['-id', 'id', '-created_at', 'created_at', '-updated_at', 'updated_at', '-title', 'title'],
                            ],
                        ],
                    ],
                    [
                        '$ref' => '#/components/parameters/filterId',
                    ],
                    [
                        '$ref' => '#/components/parameters/filterNotId',
                    ],
                    [
                        '$ref' => '#/components/parameters/filterSlug',
                    ],
                    [
                        '$ref' => '#/components/parameters/filterNotSlug',
                    ],
                    [
                        '$ref' => '#/components/parameters/filterSearch',
                    ],
                    [
                        '$ref' => '#/components/parameters/take',
                    ],
                    [
                        '$ref' => '#/components/parameters/mode',
                    ],
                ],
                'responses' => [
                    '200' => [
                        'description' => 'Successful operation',
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'description' => 'response data',
                                    'type' => 'object',
                                    'required' => ['data'],
                                    'properties' => [
                                        'data' => [
                                            'oneOf' => [
                                                [
                                                    'description' => 'data',
                                                    'type' => 'array',
                                                    'items' => [
                                                        '$ref' => "#/components/schemas/{$model}",
                                                    ],
                                                ],
                                                [
                                                    '$ref' => '#/components/schemas/unsignedBigInt',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    '401' => [
                        '$ref' => '#/components/responses/401',
                    ],
                    '422' => [
                        '$ref' => '#/components/responses/422',
                    ],
                ],
            ],
        ];

        $json['paths']["/{$table}/show"] = [
            'get' => [
                'tags' => [$table],
                'summary' => "Show {$table}",
                'description' => "Show {$table}\n\nUser must be authenticated",
                'operationId' => "get_{$table}_show",
                'parameters' => [
                    [
                        '$ref' => '#/components/parameters/id',
                    ],
                ],
                'responses' => [
                    '200' => [
                        'description' => 'Successful operation',
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'description' => 'response data',
                                    'type' => 'object',
                                    'required' => ['data'],
                                    'properties' => [
                                        'data' => [
                                            '$ref' => "#/components/schemas/{$model}",
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    '401' => [
                        '$ref' => '#/components/responses/401',
                    ],
                    '422' => [
                        '$ref' => '#/components/responses/422',
                    ],
                ],
            ],
        ];

        $json['paths']["/{$table}/store"] = [
            'post' => [
                'tags' => [$table],
                'summary' => "Store {$table}",
                'description' => "Store {$table}\n\nUser must be authenticated",
                'operationId' => "post_{$table}_store",
                'requestBody' => [
                    'required' => true,
                    'content' => [
                        'multipart/form-data' => [
                            'schema' => [
                                'description' => 'request data',
                                'type' => 'object',
                                'required' => ['title'],
                                'properties' => [
                                    'title' => [
                                        '$ref' => '#/components/schemas/varchar',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'responses' => [
                    '200' => [
                        '$ref' => '#/components/responses/Resources',
                    ],
                    '401' => [
                        '$ref' => '#/components/responses/401',
                    ],
                    '422' => [
                        '$ref' => '#/components/responses/422',
                    ],
                ],
            ],
        ];

        $json['paths']["/{$table}/update"] = [
            'post' => [
                'tags' => [$table],
                'summary' => "Update {$table}",
                'description' => "Update {$table}\n\nUser must be authenticated",
                'operationId' => "post_{$table}_update",
                'requestBody' => [
                    'required' => true,
                    'content' => [
                        'multipart/form-data' => [
                            'schema' => [
                                'description' => 'request data',
                                'type' => 'object',
                                'required' => ['id'],
                                'properties' => [
                                    'id' => [
                                        '$ref' => '#/components/schemas/id',
                                    ],
                                    'title' => [
                                        '$ref' => '#/components/schemas/varchar',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'responses' => [
                    '204' => [
                        '$ref' => '#/components/responses/204',
                    ],
                    '401' => [
                        '$ref' => '#/components/responses/401',
                    ],
                    '422' => [
                        '$ref' => '#/components/responses/422',
                    ],
                ],
            ],
        ];

        $json['paths']["/{$table}/destroy"] = [
            'post' => [
                'tags' => [$table],
                'summary' => "Destroy {$table}",
                'description' => "Destroy {$table}\n\nUser must be authenticated",
                'operationId' => "post_{$table}_destroy",
                'requestBody' => [
                    'required' => true,
                    'content' => [
                        'multipart/form-data' => [
                            'schema' => [
                                'description' => 'request data',
                                'type' => 'object',
                                'required' => ['id'],
                                'properties' => [
                                    'id' => [
                                        '$ref' => '#/components/schemas/id',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'responses' => [
                    '204' => [
                        '$ref' => '#/components/responses/204',
                    ],
                    '401' => [
                        '$ref' => '#/components/responses/401',
                    ],
                    '422' => [
                        '$ref' => '#/components/responses/422',
                    ],
                ],
            ],
        ];

        $json['components']['schemas']["{$model}"] = [
            'allOf' => [
                [
                    '$ref' => '#/components/schemas/Resource',
                ],
                [
                    'description' => "{$model} schema",
                    'type' => 'object',
                    'required' => ['attributes'],
                    'properties' => [
                        'type' => [
                            'enum' => [$table],
                        ],
                        'attributes' => [
                            'description' => 'attributes',
                            'type' => 'object',
                            'required' => ['title'],
                            'properties' => [
                                'title' => [
                                    '$ref' => '#/components/schemas/string',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        if (!isset($json['components']['parameters']['filterId'])) {
            $json['components']['parameters']['filterId'] = [
                'description' => 'id filter',
                'in' => 'query',
                'name' => 'filter[id][]',
                'schema' => [
                    'description' => 'id',
                    'type' => 'array',
                    'items' => [
                        '$ref' => '#/components/schemas/id',
                    ],
                ],
            ];
        }

        if (!isset($json['components']['parameters']['filterNotId'])) {
            $json['components']['parameters']['filterNotId'] = [
                'description' => 'not id filter',
                'in' => 'query',
                'name' => 'filter[not_id][]',
                'schema' => [
                    'description' => 'not id',
                    'type' => 'array',
                    'items' => [
                        '$ref' => '#/components/schemas/id',
                    ],
                ],
            ];
        }

        if (!isset($json['components']['parameters']['filterSlug'])) {
            $json['components']['parameters']['filterSlug'] = [
                'description' => 'slug filter',
                'in' => 'query',
                'name' => 'filter[slug][]',
                'schema' => [
                    'description' => 'slug',
                    'type' => 'array',
                    'items' => [
                        '$ref' => '#/components/schemas/slug',
                    ],
                ],
            ];
        }

        if (!isset($json['components']['parameters']['filterNotSlug'])) {
            $json['components']['parameters']['filterNotSlug'] = [
                'description' => 'not slug filter',
                'in' => 'query',
                'name' => 'filter[not_slug][]',
                'schema' => [
                    'description' => 'not slug',
                    'type' => 'array',
                    'items' => [
                        '$ref' => '#/components/schemas/slug',
                    ],
                ],
            ];
        }

        if (!isset($json['components']['parameters']['mode'])) {
            $json['components']['parameters']['mode'] = [
                'description' => 'mode',
                'in' => 'query',
                'name' => 'mode',
                'schema' => [
                    'description' => '0 = default, 1 = select, 2 = count',
                    'type' => 'integer',
                    'enum' => [0, 1, 2],
                ],
            ];
        }

        $json = Typer::assertString(\json_encode($json, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE));

        $this->files->put($path, $json);

        $this->components->info('Openapi file [public/docs/openapi_v1.json] modified successfully.');

        return true;
    }

    /**
     * @inheritDoc
     */
    protected function getStub(): string
    {
        return '';
    }

    /**
     * Guess model name.
     */
    protected function guessModelName(string $name): string
    {
        $modelName = $this->qualifyModel(Str::after($name, $this->rootNamespace()));

        if (\class_exists($modelName)) {
            return $modelName;
        }

        if (\is_dir(\app_path('Models/'))) {
            return $this->rootNamespace() . 'Models\\Model';
        }

        return $this->rootNamespace() . 'Model';
    }

    /**
     * @inheritDoc
     *
     * @return array<array-key, mixed>
     */
    protected function getOptions(): array
    {
        return [
            ['model', 'm', InputOption::VALUE_OPTIONAL, 'The name of the model'],
        ];
    }
}
