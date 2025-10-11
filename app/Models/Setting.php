<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use CodeIgniter\Model;

class Setting extends Model
{
    // // use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['key', 'value', 'type', 'options', 'group', 'context', 'class'];
    protected $allowedFields = ['key', 'value', 'type', 'options', 'group', 'context', 'class'];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'settings';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    protected $returnType = 'object'; // <— ini kuncinya

    public static function firstOrCreate(array $conditions, array $data = [])
    {
        $model = new self();
        $record = ($model->where($conditions)->first());

        if ($record) {
            return $record;
        }

        $model->insert(array_merge($conditions, $data));

        return ($model->where($conditions)->first());
    }

    public static function all()
    {
        $model = new self();
        return $model->findAll();
    }
}
