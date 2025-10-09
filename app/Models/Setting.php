<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model {
  public $timestamps = true;
  protected $fillable = ['key','value'];
  public static function get($key, $default = null) {
    $s = static::where('key', $key)->first();
    return $s ? $s->value : $default;
  }
}
