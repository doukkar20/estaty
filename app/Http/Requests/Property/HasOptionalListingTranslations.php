<?php

namespace App\Http\Requests\Property;

use App\Models\Language;

trait HasOptionalListingTranslations
{
    protected function prepareForValidation()
    {
        $values = [];
        foreach (Language::all() as $language) {
            foreach (['title', 'address', 'description'] as $field) {
                $key = $language->code . '_' . $field;
                $value = $this->input($key);
                // Summernote submits empty paragraphs even when no text was entered.
                if (is_string($value) && trim(str_replace("\xc2\xa0", ' ', html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'))) === '') {
                    $values[$key] = null;
                }
            }
        }
        $this->merge($values);
    }

    protected function passedValidation()
    {
        $values = [];
        foreach (Language::all() as $language) {
            if ($language->code === 'fr') continue;
            foreach (['title', 'address', 'description'] as $field) {
                $key = $language->code . '_' . $field;
                if (!$this->filled($key)) {
                    $values[$key] = $this->input('fr_' . $field);
                }
            }
        }
        $this->merge($values);
    }
}
