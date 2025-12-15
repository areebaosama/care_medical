<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;
    protected $fillable = ["user_id","city_id","specialization",'phone','address'];
    public function user()
    {
        return $this->belongsTo(user::class);

    }
    public function city(){
    return $this->belongsTo(city::class);
    }
    public function appoinment(){
    return $this->belongsTo(appoinment::class);
    }
    public function availabilities(){
        return $this ->belongsTo(availabilities::class);
    }
}
