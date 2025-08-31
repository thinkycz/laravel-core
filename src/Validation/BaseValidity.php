<?php

declare(strict_types=1);

namespace Thinkycz\LaravelCore\Validation;

use Thinkycz\LaravelCore\Enums\RequestModeEnum;

class BaseValidity
{
    /**
     * Make validity instance.
     */
    public function make(): Validity
    {
        return Validity::make();
    }

    /**
     * Signature validation rules.
     */
    public function signature(): Validity
    {
        return $this->make()->string(null);
    }

    /**
     * Expires validation rules.
     */
    public function expires(): Validity
    {
        return $this->make()->integer(null, null);
    }

    /**
     * Cursor validation rules.
     */
    public function cursor(): Validity
    {
        return $this->make()->string(null)->cursor();
    }

    /**
     * Page validation rules.
     */
    public function page(): Validity
    {
        return $this->make()->positive(null, null);
    }

    /**
     * Take validation rules.
     */
    public function take(int $max): Validity
    {
        return $this->make()->positive($max, null);
    }

    /**
     * Filter validation rules.
     */
    public function filter(): Validity
    {
        return $this->make()->array(null);
    }

    /**
     * Id validation rules.
     */
    public function id(): Validity
    {
        return $this->make()->positive(null, null);
    }

    /**
     * Slug validation rules.
     */
    public function slug(): Validity
    {
        return $this->make()->string(null);
    }

    /**
     * Mode validation rules.
     *
     * @param array<string> $modes
     */
    public function mode(array $modes): Validity
    {
        return $this->make()->inString($modes);
    }

    /**
     * Search validation rules.
     */
    public function search(): Validity
    {
        return $this->make()->varchar();
    }

    /**
     * Sort validation rules.
     *
     * @param array<string> $sort
     */
    public function sort(array $sort): Validity
    {
        return $this->make()->inString($sort);
    }

    /**
     * Date validation rules.
     */
    public function date(): Validity
    {
        return $this->make()->string(null)->dateFormat();
    }

    /**
     * Datetime validation rules.
     */
    public function dateTime(): Validity
    {
        return $this->make()->string(null)->dateFormat('Y-m-d\\TH:i:s.u\\Z');
    }

    /**
     * Collection validation rules.
     */
    public function collection(): Validity
    {
        return $this->make()->collection(null);
    }

    /**
     * Array validation rules.
     */
    public function array(): Validity
    {
        return $this->make()->array(null);
    }

    /**
     * Predefined rules.
     *
     * @param array<string>|bool $mode
     * @param array<string>|null $sort
     *
     * @return array<string, mixed>
     */
    public function predefined(
        bool $filter = false,
        bool $filterId = false,
        bool $filterNotId = false,
        bool $filterSlug = false,
        bool $filterNotSlug = false,
        bool $filterSearch = false,
        bool|int $take = false,
        array|bool $mode = false,
        array|null $sort = null,
        bool $page = false,
        bool $signed = false,
        bool $cursor = false,
    ): array {
        $rules = [];

        if ($filter || $filterId || $filterSlug || $filterNotId || $filterNotSlug || $filterSearch) {
            $rules = \array_replace($rules, [
                'filter' => $this->filter()->nullable()->filled(),
            ]);
        }

        if ($filterId) {
            $rules = \array_replace($rules, [
                'filter.id' => $this->collection()->nullable()->filled(),
                'filter.id.*' => $this->id()->required()->distinct(),
            ]);
        }

        if ($filterNotId) {
            $rules = \array_replace($rules, [
                'filter.not_id' => $this->collection()->nullable()->filled(),
                'filter.not_id.*' => $this->id()->required()->distinct(),
            ]);
        }

        if ($filterSlug) {
            $rules = \array_replace($rules, [
                'filter.slug' => $this->collection()->nullable()->filled(),
                'filter.slug.*' => $this->slug()->required()->distinct(),
            ]);
        }

        if ($filterNotSlug) {
            $rules = \array_replace($rules, [
                'filter.not_slug' => $this->collection()->nullable()->filled(),
                'filter.not_slug.*' => $this->slug()->required()->distinct(),
            ]);
        }

        if ($filterSearch) {
            $rules = \array_replace($rules, [
                'filter.search' => $this->search()->nullable()->filled(),
            ]);
        }

        if ($take !== false) {
            $rules = \array_replace($rules, [
                'take' => $this->take($take === true ? \PHP_INT_MAX : $take)
                    ->nullable()
                    ->filled(),
            ]);
        }

        if ($mode !== false) {
            $rules = \array_replace($rules, [
                'mode' => $this->mode($mode === true ? RequestModeEnum::values() : $mode)
                    ->nullable()
                    ->filled(),
            ]);
        }

        if ($sort !== null) {
            $rules = \array_replace($rules, [
                'sort' => $this->collection()->nullable()->filled(),
                'sort.*' => $this->sort($sort)->required()->distinct(),
            ]);
        }

        if ($page) {
            $rules = \array_replace($rules, [
                'page' => $this->page()->nullable()->filled(),
            ]);
        }

        if ($signed) {
            $rules = \array_replace($rules, [
                'signature' => $this->signature()
                    ->nullable()
                    ->filled()
                    ->requiredWith(['expires']),
                'expires' => $this->expires()->nullable()->filled(),
            ]);
        }

        if ($cursor) {
            $rules = \array_replace($rules, [
                'cursor' => $this->cursor()->nullable()->filled(),
            ]);
        }

        return $rules;
    }
}
