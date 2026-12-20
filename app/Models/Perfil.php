<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perfil extends Model
{
    protected $table = 'perfiles';
    protected $fillable = ['nombre', 'foto', 'descripcion', 'formacion'];
    protected $hidden = ['user_id'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cursos(): HasMany
    {
        return $this->hasMany(Curso::class, 'perfil_id');
    }

    public function habilidades(): HasMany
    {
        return $this->hasMany(Habilidad::class, 'perfil_id');
    }

    public function experiencias(): HasMany
    {
        return $this->hasMany(Experiencia::class, 'perfil_id');
    }

    public function proyectos(): HasMany
    {
        return $this->hasMany(Proyecto::class, 'perfil_id');
    }
}
