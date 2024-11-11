<?php

namespace App\Http\Filters;

use App\Helpers\MainHelper;

class UserFilter extends BaseFilters
{
    protected $filters = [
        'name',
        'priceMin',
        'priceMax',
        'categories',
        'gender',
        'ageFrom',
        'ageTo',
        'country',
        'city'

    ];

    protected function name($value)
    {
        if (!empty($value)) {

            return $this->builder->where('name', 'like', "%$value%");
        }

        return $this->builder;
    }

    protected function gender($value)
    {
        if (!empty($value)) {

            return $this->builder->whereIn('gender', $value);
        }
        return $this->builder;

    }

    protected function country($value)
    {
        if (!empty($value)) {
            return $this->builder->where('country_id', $value);
        }
        return $this->builder;
    }

    protected function city($value)
    {
        if (!empty($value)) {
            return $this->builder->where('city_id', $value);

        }
        return $this->builder;
    }
    protected function categories($value)
    {
        if (!empty($value)) {
            return $this->builder->whereHas('creator', function ($query) use ($value) {
                if (!in_array('all', $value)) {
                    $query->whereJsonContains('categories', $value);
                }
            });
        }

        return $this->builder;
    }


    protected function priceMin($value)
    {

        if (!empty($value)) {  // Check if $value is not empty
            return $this->builder->wherehas('creator',function ($query) use ($value){
                $query->where('price', '>=', $value);
            });
        }

        return $this->builder;
    }
    protected function priceMax($value)
    {

        if (!empty($value)) {  // Check if $value is not empty
            return $this->builder->wherehas('creator', function ($query) use ($value) {
                $query->where('price', '<=', $value);
            });
        }
        return $this->builder;
    }

    protected function ageFrom($value)
    {

        if (!empty($value)) {  // Check if $value is not empty
            return $this->builder->where('birth_of_date','<=', MainHelper::convertageToBirthDate($value));
        }

        return $this->builder;
    }

    protected function ageTo($value)
    {

        if (!empty($value)) {  // Check if $value is not empty
            return $this->builder->where('birth_of_date', '>=',MainHelper::convertageToBirthDate($value));
        }

        return $this->builder;
    }

}
