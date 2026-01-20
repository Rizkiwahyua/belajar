<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class saham extends Model
{
    use HasFactory;
    protected $table = 'saham'; 
    protected $fillable = ['nama', 'perusahaan', 'tentang'];
}
