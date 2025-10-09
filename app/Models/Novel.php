<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Novel extends Model {
  use HasFactory;
  protected $fillable = ['title','slug','summary','cover','type','genre','author_id','published'];
  public function chapters() { return $this->hasMany(Chapter::class)->orderBy('number'); }
}
