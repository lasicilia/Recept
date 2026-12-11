<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Responsable extends Authenticatable
{
    



    use HasFactory, Notifiable;

    /**
     * Table name
     */
    protected $table = 'responsables';

    /**
     * Primary key
     */
    protected $primaryKey = 'id';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_id',
        'phone',
        'status',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Enable timestamps
     */
    public $timestamps = true;

    /**
     * Password field for Auth
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Automatically hash password
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    /* =======================
       Eloquent Relationships
    ======================= */

    /**
     * Relation avec le compte utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation avec les réservations.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'responsable_id');
    }

    /**
     * Relation avec les salles gérées.
     */
    public function salles()
    {
        return $this->hasMany(Salle::class, 'responsable_id');
    }
}


