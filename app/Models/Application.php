<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Vakance;

class Application extends Model
{
    /**
     * Masīvs, kurus laukus var masveidā pievienot ar create() vai update()
     */
    protected $fillable = [
        'user_id',       // lietotāja ID, kas pieteicies
        'vacancy_id',    // vakances ID
        'status',        // pieteikuma statuss: gaida, pieņemts, noraidīts
        'cover_letter',  // motivācijas vēstule
    ];

    /**
     * Attiecība uz lietotāju (pieteicēju)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Attiecība uz vakanci
     * 
     * Kolonnas nosaukums DB ir `vacancy_id`, bet metodē lietosim `vakance`
     */
    public function vakance()
    {
        return $this->belongsTo(Vakance::class, 'vacancy_id');
    }
}