<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function volunteers()
    {
        return $this->belongsToMany(User::class, 'campaign_volunteers');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
