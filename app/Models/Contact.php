<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'workspace_id',
    'first_name',
    'last_name',
    'email',
    'phone',
    'company',
    'job_title',
    'notes',
    'created_by',
])]
class Contact extends Model
{
    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
