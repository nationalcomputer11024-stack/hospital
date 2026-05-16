<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password'];

    public const ROLE_ADMIN = 'Admin';
    public const ROLE_DOCTOR = 'Doctor';
    public const ROLE_RECEPTIONIST = 'Receptionist';
    public const ROLE_PHARMACIST = 'Pharmacist';
}
