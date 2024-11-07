<?php

namespace App\Http\Filters;

class UserFilter extends BaseFilters
{
    protected $filters = [
        'id',
        'name',
        'email',
        'phone',
    ];

    protected function id($value)
    {
        if ($value) {
            return $this->builder->find($value);
        }

        return $this->builder;
    }

    protected function name($value)
    {
        if ($value) {
            return $this->builder->where('name', 'like', "%$value%");
        }

        return $this->builder;
    }

    protected function email($value)
    {
        if ($value) {
            return $this->builder->where('email', 'like', "%$value%");
        }

        return $this->builder;
    }

    protected function phone($value)
    {
        if ($value) {
            return $this->builder
                ->when(
                    $this->request->filled('phone'),
                    function ($query) use ($value) {
                        $query->where('phone', 'like', '%'.$value.'%');
                    }
                );
        }

        return $this->builder;
    }
}
