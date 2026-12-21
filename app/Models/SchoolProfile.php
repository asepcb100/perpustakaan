<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'npsn',
        'level',
        'address',
        'phone',
        'email',
        'website',
        'maps_url',
        'logo_path',
        'library_photo_path',
        'principal_name',
        'principal_nip',
        'head_librarian_name',
        'head_librarian_nip',
        'kiosk_pin',
    ];
}
