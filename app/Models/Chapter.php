<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model {
  use HasFactory;
  protected $fillable = ['novel_id','title','number','content','type','published'];
  public function novel() { return $this->belongsTo(Novel::class); }
  public function pages() { return $this->hasMany(MangaPage::class)->orderBy('position'); }
}
