<?php

namespace App\Http\Filters;

class UserFilter extends BaseFilters
{
    protected $filters = [
        'name',
        'price',
        'categories',
        'gender',
        'age',
        'country',
        'city'

    ];

    protected function name($value)
    {
        if ($value && !is_null($value)) {

            return $this->builder->when($this->request->filled('country_id'), function ($query) use ($value) {
                $query->where('name', 'like', "%$value%");
            });
        }

        return $this->builder;
    }

    protected function gender($value)
    {
        if ($value && !is_null($value)) {

            return $this->builder->
            when($this->request->filled('gender'),
                function ($query) use ($value) {
                    $query->whereIn('gender', $value);
                });
        }
        return $this->builder;

    }

    protected function country($value)
    {
        if ($value && !is_null($value)) {
            return $this->builder->when($this->request->filled('country_id'), function ($query) use ($value) {
              $query->where('country_id', $value);
            });
        }
        return $this->builder;
    }

    protected function city($value)
    {
        if ($value && !is_null($value)) {
            return $this->builder->when($this->request->filled('city_id'), function ($query) use ($value) {
                 $query->where('city_id', $value);
            });

        }
        return $this->builder;
    }
     protected function categories($value)
    {
        if ($value && !is_null($value)) {
            return $this->builder->
            when($this->request->filled('categories'), function ($query) use ($value) {
            if (!in_array('all', $value)) {
                $query->whereHas('creator', function ($subQuery) use ($value) {
                    $subQuery->whereJsonContains('categories', $value);
                });
            }
        });

        }
        return $this->builder;
    }


    protected function price($value)
    {
        if ($value && !is_null($value)) {
            return $this->builder->
            when($this->request->filled('price_min') && $this->request->filled('price_max'),
                function ($query) {
                    $query->whereBetween('price', [
                        $this->request->price_min,
                        $this->request->price_max
                    ]);
                });
        }
        return $this->builder;
    }

    protected function age($value)
    {
        if ($value && !is_null($value)) {
            return $this->builder->
            when($this->request->filled('age_from') || $this->request->filled('age_to'),
                function ($query)  {
                    $query->whereBetween('birth_of_date', [
                        $this->request->age_from,
                        $this->request->age_to]);
                });
        }
        return $this->builder;
    }

}
