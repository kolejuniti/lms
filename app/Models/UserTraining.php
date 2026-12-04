<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTraining extends Model
{
    use HasFactory;

    protected $table = 'tbluser_training';

    public $timestamps = false;

    protected $fillable = [
        'user_ic',
        'training_name',
        'organizer',
        'training_type',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'year',
        'cpd_point',
    ];

    public function survey()
    {
        return $this->hasOne(TrainingSurvey::class, 'tbluser_training_id', 'id');
    }
}
