<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Lauki, kurus var masveidā pievienot ar create() vai update()
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',      // lietotāja vārds
        'email',     // lietotāja e-pasts
        'password',  // parole 
        'role',      // loma: user vai admin
        'numurs'     // telefona numurs
    ];

    /**
     * Lauki, kuri netiks atklāti serializējot (piemēram JSON)
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Automātiskās konvertācijas / cast
     * 
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // email pārbaudes laiks kā DateTime
            'password' => 'hashed',            // parole automātiski hashota
        ];
    }

    /**
     * Attiecība uz pieteikumiem
     * Vienam lietotājam var būt vairāki Application ieraksti
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}