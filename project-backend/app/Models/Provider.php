<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Provider extends Model
{

    protected $table = 'providers';

    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    protected $casts = [
        'name'  => 'string' ,
        'email' => 'string' ,
        'phone' => 'integer',
    ];

    public function clients(): BelongsToMany {
        return $this
            ->belongsToMany(Client::class, 'client_provider')
            ->withPivot('startDate', 'isActive')
            ->withTimestamps()
        ;
    }

}
