<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'priority', 'status', 'due_date', 'project', 'tags'])]
class Todo extends Model
{
    /** @use HasFactory<\Database\Factories\TodoFactory> */
    use HasFactory;

    /**
     * The name of the "created at" column.
     */
    const CREATED_AT = 'created_date';

    /**
     * The name of the "updated at" column.
     */
    const UPDATED_AT = 'modified_date';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
            'created_date' => 'datetime',
            'modified_date' => 'datetime',
            'tags' => 'array',
        ];
    }
}
