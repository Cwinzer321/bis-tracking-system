<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatBot extends Model
{
    use HasFactory;

    protected $table = 'chatbots';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'type',
        'template',
        'variables',
        'is_active',
        'priority',
        'trigger_event',
        'conditions',
        'description',
    ];

    protected $casts = [
        'variables' => 'array',
        'conditions' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Scope a query to only include active chatbots.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include chatbots by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include high priority chatbots.
     */
    public function scopeHighPriority($query)
    {
        return $query->whereIn('priority', ['high', 'urgent']);
    }

    /**
     * Process the template with variables.
     */
    public function processTemplate(array $data = [])
    {
        $template = $this->template;

        // Replace variables in template
        foreach ($data as $key => $value) {
            $template = str_replace('{{' . $key . '}}', $value, $template);
        }

        return $template;
    }

    /**
     * Check if chatbot should be triggered by event.
     */
    public function shouldTrigger($event, array $data = [])
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->trigger_event && $this->trigger_event !== $event) {
            return false;
        }

        // Check conditions if any
        if ($this->conditions) {
            foreach ($this->conditions as $condition) {
                if (!$this->evaluateCondition($condition, $data)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Evaluate a condition against data.
     */
    private function evaluateCondition($condition, array $data)
    {
        $field = $condition['field'] ?? null;
        $operator = $condition['operator'] ?? '=';
        $value = $condition['value'] ?? null;

        if (!$field || !isset($data[$field])) {
            return false;
        }

        $fieldValue = $data[$field];

        switch ($operator) {
            case '=':
                return $fieldValue == $value;
            case '!=':
                return $fieldValue != $value;
            case '>':
                return $fieldValue > $value;
            case '<':
                return $fieldValue < $value;
            case '>=':
                return $fieldValue >= $value;
            case '<=':
                return $fieldValue <= $value;
            case 'in':
                return in_array($fieldValue, (array) $value);
            case 'not_in':
                return !in_array($fieldValue, (array) $value);
            default:
                return false;
        }
    }

    /**
     * Get available variable names from template.
     */
    public function getAvailableVariables()
    {
        preg_match_all('/\{\{([^}]+)\}\}/', $this->template, $matches);
        return array_unique($matches[1] ?? []);
    }
}
