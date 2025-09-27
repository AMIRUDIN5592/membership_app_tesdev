<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'max_articles',
        'max_videos',
        'price',
        'description'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function userMemberships()
    {
        return $this->hasMany(UserMembership::class);
    }

    public function hasUnlimitedAccess()
    {
        return $this->max_articles === -1 || $this->max_videos === -1;
    }
}
