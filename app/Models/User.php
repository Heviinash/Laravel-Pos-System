<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract; // Alias the Auditable contract
use OwenIt\Auditing\Auditable as AuditableTrait;  // Alias the Auditable trait

class User extends Authenticatable implements AuditableContract  // Implement the Auditable contract with the alias
{   
    use HasFactory, Notifiable, HasRoles, AuditableTrait;  // Use the aliased Auditable trait

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Optional: Customize the audit behavior
     *
     * @return array
     */
    public function audit()
    {
        return [
            'only' => ['name', 'email'],  // Only track changes on these fields
            'exclude' => ['password'],     // Exclude password field from auditing
        ];
    }
}
