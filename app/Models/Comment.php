<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table='comment';
    protected $fillable = [
        'id_blog',
        'id_user',
        'comment',
        'avatar',
        'name',
        'level',
        
    ];
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user'); //	Model Comment "thuộc về" model User, dùng id_user làm khóa ngoại
    }

}
