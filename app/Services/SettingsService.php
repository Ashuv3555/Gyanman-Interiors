<?php

namespace App\Services;

use App\Models\SiteSetting;

class SettingsService
{
    /**
     * Default brand palette (Bright Editorial).
     */
    public const DEFAULT_COLORS = [
        'canvas' => '#FFFFFF',
        'alt' => '#F8FAFC',
        'border' => '#E2E8F0',
        'primary' => '#1D4ED8',
        'primary_dark' => '#1E40AF',
        'cta' => '#9E1B32',
        'cta_hover' => '#B81D48',
        'terracotta' => '#E85D3F',
        'mustard' => '#FACC15',
        'mustard_text' => '#111827',
        'ink' => '#111827',
        'ink_secondary' => '#4B5563',
        'whatsapp' => '#25D366',
        'whatsapp_hover' => '#1EBE5D',
    ];

    public const DEFAULT_FONT = [
        'display' => 'Playfair Display',
        'body' => 'Plus Jakarta Sans',
    ];

    /**
     * Get all colors (with defaults fallback).
     */
    public function colors(): array
    {
        return array_merge(self::DEFAULT_COLORS, (array) SiteSetting::get('colors', 'palette', []));
    }

    /**
     * Map theme color keys to the legacy CSS variable names used by style.css,
     * so admin theme edits apply site-wide without rewriting the stylesheet.
     */
    public const COLOR_VAR_MAP = [
        'canvas' => '--white',
        'alt' => '--alt',
        'border' => '--border',
        'primary' => '--blue',
        'primary_dark' => '--blue-dark',
        'cta' => '--burgundy',
        'cta_hover' => '--wine',
        'terracotta' => '--terracotta',
        'mustard' => '--mustard',
        'mustard_text' => '--mustard-text',
        'ink' => '--ink',
        'ink_secondary' => '--ink-2',
        'whatsapp' => '--whatsapp',
        'whatsapp_hover' => '--whatsapp-hover',
    ];

    /**
     * Get CSS custom properties string for inline <style>.
     * Outputs both --color-* and legacy variable names for full coverage.
     */
    public function cssVariables(): string
    {
        $colors = $this->colors();
        $vars = [];
        foreach ($colors as $key => $value) {
            $vars[] = '--color-' . str_replace('_', '-', $key) . ': ' . $value . ';';
            if (isset(self::COLOR_VAR_MAP[$key])) {
                $vars[] = self::COLOR_VAR_MAP[$key] . ': ' . $value . ';';
            }
        }
        $fonts = $this->fonts();
        $vars[] = '--font-display: "' . $fonts['display'] . '", serif;';
        $vars[] = '--font-body: "' . $fonts['body'] . '", sans-serif;';
        // Map to font variables used in style.css
        $vars[] = '--font-playfair: "' . $fonts['display'] . '", serif;';
        $vars[] = '--font-jakarta: "' . $fonts['body'] . '", sans-serif;';

        // Menu design variables
        $menuDesign = $this->menuDesign();
        foreach ($menuDesign as $key => $value) {
            if (!empty($value)) {
                $vars[] = '--menu-' . str_replace('_', '-', $key) . ': ' . $value . ';';
            }
        }

        return implode("\n", $vars);
    }

    public function fonts(): array
    {
        return array_merge(self::DEFAULT_FONT, (array) SiteSetting::get('typography', 'fonts', []));
    }

    public function brand(): array
    {
        return [
            'name' => SiteSetting::get('brand', 'name', 'Gyanman Interiors'),
            'tagline' => SiteSetting::get('brand', 'tagline', 'Key to your Heaven Place'),
            'copyright' => SiteSetting::get('brand', 'copyright', '© 2026 Gyanman Interiors. All rights reserved.'),
        ];
    }

    public function footer(): array
    {
        return [
            'bio' => SiteSetting::get('footer', 'bio', 'Key to your Heaven Place. We design residential, commercial, and turnkey interiors with 3D visualization, modular execution, and a 45-day delivery promise.'),
            'show_back_to_top' => (bool) SiteSetting::get('footer', 'show_back_to_top', true),
            'credit_line' => SiteSetting::get('footer', 'credit_line', ''),
        ];
    }

    public function instagram(): string
    {
        return SiteSetting::get('brand', 'instagram_url', 'https://www.instagram.com/gyanman_interiors/');
    }

    public function instagramHandle(): string
    {
        return SiteSetting::get('brand', 'instagram_handle', '@gyanman_interiors');
    }

    /**
     * Resolve the active Design Studio selections (homepage / header / footer).
     * Falls back to design #1 when a stored id no longer exists.
     */
    public function design(): array
    {
        $out = [];
        foreach (['home', 'header', 'footer'] as $type) {
            $id = (int) SiteSetting::get('design', $type, 1);
            $definitions = config("designs.{$type}", []);
            if (!isset($definitions[$id])) {
                $id = 1;
            }
            $out["{$type}_id"] = $id;
            $out[$type] = $definitions[$id];
        }
        return $out;
    }

    /**
     * Menu Design Settings.
     */
    public function menuDesign(): array
    {
        return [
            'header_menu_style' => SiteSetting::get('menu', 'header_style', 'default'),
            'footer_menu_style' => SiteSetting::get('menu', 'footer_style', 'default'),
            'menu_font_family' => SiteSetting::get('menu', 'font_family', 'Plus Jakarta Sans'),
            'menu_font_size' => SiteSetting::get('menu', 'font_size', '0.875rem'),
            'menu_font_weight' => SiteSetting::get('menu', 'font_weight', '500'),
            'menu_text_color' => SiteSetting::get('menu', 'text_color', '#111827'),
            'menu_hover_color' => SiteSetting::get('menu', 'hover_color', '#1D4ED8'),
            'menu_bg_color' => SiteSetting::get('menu', 'bg_color', 'transparent'),
            'menu_active_color' => SiteSetting::get('menu', 'active_color', '#1D4ED8'),
        ];
    }
}
