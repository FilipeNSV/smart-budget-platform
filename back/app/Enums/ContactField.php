<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum ContactField: string
{
    use EnumHelper;

    case PHONE = 'phone';
    case EMAIL = 'email';
    case WHATSAPP = 'whatsapp';
    case TELEGRAM = 'telegram';
    case INSTAGRAM = 'instagram';
    case FACEBOOK = 'facebook';
    case WEBSITE = 'website';
    case LINKEDIN = 'linkedin';

    /**
     * Retorna o label traduzido do enum
     */
    public function getLabel(): string
    {
        if (app()->getLocale() === 'en') {
            return ucfirst($this->value);
        }

        return __('contact_fields.'.$this->value) ?? $this->value;
    }
}
