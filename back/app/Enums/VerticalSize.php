<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum VerticalSize: string
{
    use EnumHelper;

    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    /**
     * Return the translated enum label.
     */
    public function getLabel(): string
    {
        if (app()->getLocale() === 'en') {
            return ucfirst($this->value);
        }

        return __('vertical_sizes.'.$this->value) ?? $this->value;
    }
}
