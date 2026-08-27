<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'animal_id',
        'title',
        'issue_date',
        'file_path',
        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }
}
