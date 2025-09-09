<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * PILOT ATTRIBUTES
 * $this->attributes['id']          - int    - primary key
 * $this->attributes['name']        - string - pilot name
 * $this->attributes['city']        - string - city of origin (LA or Tokio)
 * $this->attributes['nitro_level'] - int    - nitro level
 */
class Pilot extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'city', 'nitro_level'];

    public function getId(): int
    {
        return $this->attributes['id'];
    }

    public function setId(int $id): void
    {
        $this->attributes['id'] = $id;
    }

    public function getName(): string
    {
        return $this->attributes['name'];
    }

    public function setName(string $name): void
    {
        $this->attributes['name'] = $name;
    }

    public function getCity(): string
    {
        return $this->attributes['city'];
    }

    public function setCity(string $city): void
    {
        $this->attributes['city'] = $city;
    }

    public function getNitroLevel(): int
    {
        return $this->attributes['nitro_level'];
    }

    public function setNitroLevel(int $nitroLevel): void
    {
        $this->attributes['nitro_level'] = $nitroLevel;
    }
}
