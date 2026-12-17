<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Training extends Model
{
    protected $fillable = ['title','training_type','training_date','duration_minutes','sets','repetitions','notes'];
    protected function casts(): array { return ['training_date' => 'date']; }
}
