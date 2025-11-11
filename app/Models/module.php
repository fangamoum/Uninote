<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['professor_id','module_name', 'coef_ct', 'coef_ex', 'module_code'];

    public function notes()
    {
        return $this->hasMany(Note::class, 'module_id');
    }

     public function professeur() {
        return $this->belongsTo(Professeur::class, 'professor_id');
    }

    // Générer ou récupérer le code du module selon le nom
    public static function generateModuleCode($moduleName)
    {
        $firstLetter = strtoupper(substr($moduleName, 0, 1));

        // Chercher un module avec ce nom
        $existingModule = self::where('module_name', $moduleName)->first();

        if ($existingModule) {
            return $existingModule->module_code;
        }

        // Générer un code unique, ex: M + 3 chiffres aléatoires
        do {
            $code = $firstLetter . rand(100, 999);
        } while (self::where('module_code', $code)->exists());

        return $code;
    }
}
