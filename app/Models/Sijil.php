<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sijil extends Model
{
    protected $table = 'sijils';
    //protected $primaryKey = 'custom_id';  // Ajoute cette ligne si tu utilises custom_id comme clé primaire
    //public $incrementing = false;  // Ajoute ceci si ta clé primaire n'est pas auto-incrémentée
    protected $fillable = [
        'custom_id', 'datemessage', 'daterecieve', 'messagenumber',
        'sendrName', 'subjectin', 'datesent', 'receiverName',
        'subjectout', 'subjectresult', 'notes', 'status', 'user_id'
    ];
    public function getNumeroAttribute()
{
    return $this->messagenumber;
}


}