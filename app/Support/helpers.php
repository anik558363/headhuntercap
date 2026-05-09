<?php

if (!function_exists('public_asset')) {
    /**
     * Generate asset URL with /public prefix for cPanel deployment
     * where domain root is not pointing to public folder
     */
    function public_asset($path)
    {
        if (!$path) {
            return '';
        }

        // If already a full URL, return as-is
        if (preg_match('#^https?://#i', $path) || strpos($path, '//') === 0) {
            return $path;
        }

        // Remove any existing public/ prefix first
        $normalized = preg_replace('#^public/#i', '', $path);
        $normalized = ltrim($normalized, '/');

        // For production/cPanel: force /public prefix
        // Check if we need to add public prefix (when domain doesn't point to public folder)
        if (config('app.env') === 'production' || env('FORCE_PUBLIC_PATH', false)) {
            return url('public/' . $normalized);
        }

        return asset($normalized);
    }
}

if (!function_exists('cpanel_asset')) {
    /**
     * Asset helper for cPanel deployment
     * Automatically adds /public prefix when needed
     * Use this instead of asset() in blade templates
     */
    function cpanel_asset($path)
    {
        if (!$path) {
            return '';
        }

        // If already a full URL, return as-is
        if (preg_match('#^https?://#i', $path) || strpos($path, '//') === 0) {
            return $path;
        }

        // Remove any existing public/ prefix first
        $normalized = preg_replace('#^public/#i', '', $path);
        $normalized = ltrim($normalized, '/');

        // For production/cPanel: force /public prefix
        if (config('app.env') === 'production' || env('FORCE_PUBLIC_PATH', false)) {
            return url('public/' . $normalized);
        }

        // For local: use normal asset()
        return asset($normalized);
    }
}

if (!function_exists('force_asset')) {
    /**
     * Always generate asset URL with /public prefix
     * Use this when you always need /public in the path
     */
    function force_asset($path)
    {
        if (!$path) {
            return '';
        }

        // If already a full URL, return as-is
        if (preg_match('#^https?://#i', $path) || strpos($path, '//') === 0) {
            return $path;
        }

        // Remove any existing public/ prefix first
        $normalized = preg_replace('#^public/#i', '', $path);
        $normalized = ltrim($normalized, '/');

        // Always add public prefix
        return url('public/' . $normalized);
    }
}
