<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'version',
        'description',
        'author',
        'author_email',
        'author_url',
        'status',
        'dependencies',
        'module_path',
        'settings',
        'has_migrations',
        'has_seeds',
        'installed_at',
    ];

    protected $casts = [
        'dependencies' => 'array',
        'settings' => 'array',
        'has_migrations' => 'boolean',
        'has_seeds' => 'boolean',
        'installed_at' => 'datetime',
    ];

    /**
     * Scope for active modules
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Check if module is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if module has dependencies
     */
    public function hasDependencies(): bool
    {
        return !empty($this->dependencies);
    }

    /**
     * Get module directory path
     */
    public function getModulePath(): string
    {
        return base_path('modules/' . $this->name);
    }

    /**
     * Check if module directory exists
     */
    public function exists(): bool
    {
        return file_exists($this->getModulePath());
    }
}
