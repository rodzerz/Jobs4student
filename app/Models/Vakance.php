<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Application;

class Vakance extends Model
{
        protected $table = 'vakances'; 

    protected $fillable = [
        'nosaukums',
        'apraksts',
        'nozare',
        'alga',
        'user_id',
    ];

    /**
     * lietotajs kas izveido vakanci
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
{
    return $this->hasMany(Application::class, 'vacancy_id');
}

}
