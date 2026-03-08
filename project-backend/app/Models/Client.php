<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients';

    protected $fillable = [
        'name' ,
        'email',
        'phone',
    ];

    protected $casts = [
        'name'  => 'string' ,
        'email' => 'string' ,
        'phone' => 'integer',
    ];

    public function providers(): BelongsToMany {
        return $this
            ->belongsToMany(Provider::class, 'client_provider')
            ->withPivot('startDate', 'isActive')
            ->withTimestamps()
        ;
    }
}
