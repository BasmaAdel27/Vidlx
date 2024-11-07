<?php

namespace App\Http\Filters;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

abstract class BaseFilters
{
    protected $request;

    protected $builder;
    protected $filters = [];
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function apply($builder)
    {
        $this->builder = $builder;
        foreach ($this->getFilters() as $filter) {
            $value = $this->request->query($filter);
            if ($this->request->has($filter)) {
                $methodName = Str::camel($filter);
            } else {
                $methodName = 'default' . Str::studly($filter);
            }

            if (method_exists($this, $methodName)) {
                $this->$methodName($value);
            }
        }

        return $this->builder;
    }

    public function getFilters()
    {
        return property_exists($this, 'filters')
        && is_array($this->filters) ? $this->filters : [];
    }
}
