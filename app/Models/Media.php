<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;
    protected $table = 'media';
    protected $fillable = ['title', 'type', 'genre', 'description', 'rating', 'file_path'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }
}
