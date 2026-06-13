<?php

namespace App\Models\Traits;

use Vinkla\Hashids\Facades\Hashids;

trait HasHashid
{
    /**
     * Get the value of the model's route key.
     *
     * @return mixed
     */
    public function getRouteKey()
    {
        return Hashids::encode($this->getKey());
    }

    /**
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if (empty($field) || $field === $this->getKeyName()) {
            $decoded = Hashids::decode($value);
            $id = $decoded[0] ?? null;

            return $this->where($this->getKeyName(), $id)->first();
        }

        return parent::resolveRouteBinding($value, $field);
    }
}
