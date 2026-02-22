<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Provider extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    public function clients(): BelongsToMany {
        return $this
            ->belongsToMany(Client::class, 'client-provider')
            ->withPivot('startDate', 'isActive')
            ->withTimestamps()
        ;
    }

}
