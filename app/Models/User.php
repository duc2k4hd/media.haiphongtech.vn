<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

final class User extends Model
{
    protected const TABLE = 'users';
    protected const ORDER = 'role, full_name';
    protected const FILLABLE = ['full_name', 'email', 'password_hash', 'role', 'avatar', 'is_active', 'must_change_password'];
}
