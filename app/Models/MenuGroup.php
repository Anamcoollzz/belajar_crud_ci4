<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use CodeIgniter\Model;
use Tatter\Relations\Traits\ModelTrait;

class MenuGroup extends Model
{
    // // use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'group_name'
    ];

    /**
     * Default with relationship
     *
     * @var array
     */
    protected $with = [
        'menus'
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'menu_groups';

    public function menus()
    {
        return $this->hasMany(Menu::class, 'menu_group_id')->whereNull('parent_menu_id');
    }

    public static function query()
    {
        return new self();
    }
}
