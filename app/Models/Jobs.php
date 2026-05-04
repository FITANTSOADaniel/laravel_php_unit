<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jobs extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id','company_id','title',
        'description','location','salary','status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function company() {
        return $this->belongsTo(Company::class);
    }

    public function applications() {
        return $this->hasMany(Application::class);
    }
}
