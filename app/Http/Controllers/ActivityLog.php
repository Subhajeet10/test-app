<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'user_name', 'action', 'module',
        'record_id', 'description', 'ip_address',
    ];

    // Becomes true once a real data change has been logged in this request
    public static bool $changed = false;

    // Log a change made to a model (product, customer, user...)
    public static function record(string $action, Model $model, array $fields = []): void
    {
        $name = class_basename($model);
        $text = ucfirst($action).' '.$name.' #'.$model->getKey();

        if ($fields) {
            $text .= ' (changed: '.implode(', ', $fields).')';
        }

        static::$changed = true;
        static::write($action, $name, $model->getKey(), $text);
    }

    // Log something that is not a model change (login, logout, page visits)
    public static function note(string $action, string $description, string $module = 'Auth'): void
    {
        static::write($action, $module, null, $description);
    }

    private static function write(string $action, string $module, $recordId, string $text): void
    {
        $user = Auth::user();

        static::create([
            'user_id'     => $user?->id,
            'user_name'   => $user?->name,
            'action'      => $action,
            'module'      => $module,
            'record_id'   => $recordId,
            'description' => $text,
            'ip_address'  => request()->ip(),
        ]);
    }
}