<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key', 'value', 'type', 'group', 'label', 'description', 
        'validation', 'options', 'is_public', 'sort_order'
    ];

    protected $casts = [
        'options' => 'array',
        'is_public' => 'boolean',
        'sort_order' => 'integer',
    ];

    public $timestamps = true;

    /**
     * Get a setting value by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if (!$setting) return $default;
        
        return $setting->getFormattedValue();
    }

    /**
     * Set a setting value by key
     */
    public static function setValue($key, $value, $type = 'string', $options = [])
    {
        $data = [
            'value' => self::formatValueForStorage($value, $type),
            'type' => $type
        ];
        
        if (!empty($options)) {
            $data = array_merge($data, $options);
        }
        
        return static::updateOrCreate(['key' => $key], $data);
    }

    /**
     * Get settings by group
     */
    public static function getByGroup($group)
    {
        return static::where('group', $group)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get all groups
     */
    public static function getGroups()
    {
        return static::select('group')
            ->distinct()
            ->orderBy('group')
            ->pluck('group');
    }

    /**
     * Get formatted value based on type
     */
    public function getFormattedValue()
    {
        switch ($this->type) {
            case 'json':
                return json_decode($this->value, true);
            case 'boolean':
                return (bool) $this->value;
            case 'integer':
                return (int) $this->value;
            case 'float':
                return (float) $this->value;
            case 'array':
                return explode(',', $this->value);
            default:
                return $this->value;
        }
    }

    /**
     * Format value for storage
     */
    public static function formatValueForStorage($value, $type)
    {
        switch ($type) {
            case 'json':
                return json_encode($value, JSON_UNESCAPED_UNICODE);
            case 'boolean':
                return $value ? '1' : '0';
            case 'array':
                return is_array($value) ? implode(',', $value) : $value;
            default:
                return $value;
        }
    }

    /**
     * Get validation rules
     */
    public function getValidationRules()
    {
        if (!$this->validation) return [];
        
        $rules = [];
        $validationArray = explode('|', $this->validation);
        
        foreach ($validationArray as $rule) {
            $rules[] = trim($rule);
        }
        
        return $rules;
    }

    /**
     * Scope for public settings
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }
} 