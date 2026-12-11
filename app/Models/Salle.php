<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Responsable;
use App\Models\Reservation;
use Illuminate\Support\Facades\Storage;

class Salle extends Model
{
    use HasFactory;

    // Nom de la table associée au modèle
    protected $table = 'salles';

    // Clé primaire de la table
    protected $primaryKey = 'id';

    // Champs autorisés lors de l'enregistrement d'une salle
    protected $fillable = [
        'name',
        'description',
        'capacity',
        'price',
        'address',
        'city',
        'image',
        'availability',
        'categorie_id',
        'responsable_id',
        'requires_caution',
        'caution_amount',
        'gamme',
        'status',
        'images',
        'installment_count',
    ];

    // Conversion automatique des types de données
    protected $casts = [
        'requires_caution' => 'boolean',
        'caution_amount' => 'decimal:2',
        'price' => 'decimal:2',
        'images' => 'array',
        'installment_count' => 'integer',
    ];

    // Activation de la gestion automatique des dates
    public $timestamps = true;

    /* Relations entre les modèles */

    // Une salle peut avoir plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'salle_id');
    }

    public function getBookedUntilAttribute()
    {
        return $this->reservations()
            ->where('status', 'success')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->max('end_date');
    }

    // Une salle appartient à une catégorie
    public function categorie()
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }

    // Une salle appartient à un responsable
    public function responsable()
    {
        return $this->belongsTo(Responsable::class, 'responsable_id');
    }

    public function getImageUrlsAttribute(): array
    {
        $paths = $this->images ?: ($this->image ? [$this->image] : []);

        return array_map(function (string $path): string {
            if (
                str_starts_with($path, 'http://')
                || str_starts_with($path, 'https://')
                || str_starts_with($path, '/')
            ) {
                return $path;
            }

            return Storage::disk('public')->url($path);
        }, $paths);
    }
}