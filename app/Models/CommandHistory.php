<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use CodeIgniter\Model;

class CommandHistory extends Model
{
    // use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'command',
        'output',
    ];
}
