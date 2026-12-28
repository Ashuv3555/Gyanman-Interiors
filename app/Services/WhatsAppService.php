<?php

namespace App\Services;

use App\Models\SiteSetting;

class WhatsAppService
{
    /**
     * Build a wa.me URL with an encoded message.
     */
    public function url(array $replacements = [], ?string $template = null): string
    {
        $number = SiteSetting::get('whatsapp', 'number', '919670309308');
        $number = preg_replace('/\D+/', '', $number);

        if ($template === null) {
            $template = SiteSetting::get('whatsapp', 'default_template',
                'Hi Gyanman Interiors, I would like to book a consultation.');
        }

        $message = $this->render($template, $replacements);

        return 'https://wa.me/' . $number . '?text=' . urlencode($message);
    }

    /**
     * Replace {variable} placeholders in a template.
     */
    public function render(string $template, array $replacements = []): string
    {
        $message = $template;
        foreach ($replacements as $key => $value) {
            $message = str_replace('{' . $key . '}', (string) $value, $message);
        }
        // Remove any unused placeholders
        $message = preg_replace('/\{[a-z_]+\}/i', '', $message);
        return trim($message);
    }

    /**
     * Build the consultation form message (multi-line).
     */
    public function consultationMessage(array $data): string
    {
        $template = SiteSetting::get('whatsapp', 'consultation_template',
            "Hello {brand},\nI would like to book a free interior design consultation.\n\n*Name:* {name}\n*Phone:* {phone}\n*City:* {city}\n*Property Type:* {property_type}\n*Approx. Budget:* {budget}\n*Preferred Timeline:* {timeline}\n{notes}\n\nSource: {source_page}");

        $replacements = [
            'brand' => SiteSetting::get('brand', 'name', 'Gyanman Interiors'),
            'name' => $data['full_name'] ?? '',
            'phone' => $data['phone'] ?? '',
            'city' => $data['city'] ?? '',
            'property_type' => $data['property_type'] ?? '',
            'budget' => $data['budget_range'] ?? '',
            'timeline' => $data['timeline'] ?? '',
            'notes' => !empty($data['notes']) ? '*Project Notes:* ' . $data['notes'] : '',
            'source_page' => $data['source_page'] ?? 'Website Contact Form',
        ];

        return $this->render($template, $replacements);
    }

    /**
     * Get the display phone number.
     */
    public function displayNumber(): string
    {
        return SiteSetting::get('whatsapp', 'display_number', '+91 96703 09308');
    }

    /**
     * Check if floating WhatsApp button is enabled.
     */
    public function floatingEnabled(): bool
    {
        return (bool) SiteSetting::get('whatsapp', 'floating_enabled', true);
    }

    /**
     * Get floating button position.
     */
    public function floatingPosition(): string
    {
        return SiteSetting::get('whatsapp', 'floating_position', 'bottom-right');
    }
}
