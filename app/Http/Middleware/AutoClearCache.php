<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class AutoClearCache
{
    /**
     * Auto Clear Cache Middleware for cPanel without SSH
     * 
     * এই middleware deployment এর পরে প্রথম request এ 
     * automatically cache clear করবে
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if we need to clear cache
        $cacheFlag = storage_path('framework/cache/.cache_cleared');
        $envFile = base_path('.env');
        
        // If .env file was modified after cache was cleared, clear again
        $shouldClear = false;
        
        if (!file_exists($cacheFlag)) {
            $shouldClear = true;
        } elseif (file_exists($envFile)) {
            $envModTime = filemtime($envFile);
            $flagModTime = filemtime($cacheFlag);
            
            if ($envModTime > $flagModTime) {
                $shouldClear = true;
            }
        }
        
        if ($shouldClear) {
            $this->clearAllCache();
            
            // Create/update flag file
            $cacheDir = dirname($cacheFlag);
            if (!is_dir($cacheDir)) {
                mkdir($cacheDir, 0755, true);
            }
            file_put_contents($cacheFlag, date('Y-m-d H:i:s'));
        }
        
        return $next($request);
    }
    
    /**
     * Clear all Laravel caches
     */
    protected function clearAllCache()
    {
        try {
            // Clear config cache
            Artisan::call('config:clear');
            
            // Clear route cache
            Artisan::call('route:clear');
            
            // Clear view cache
            Artisan::call('view:clear');
            
            // Clear application cache
            Artisan::call('cache:clear');
            
            // Clear compiled classes
            if (file_exists(base_path('bootstrap/cache/compiled.php'))) {
                @unlink(base_path('bootstrap/cache/compiled.php'));
            }
            
            // Log the cache clear
            \Log::info('Auto cache clear executed on first request after deployment');
            
        } catch (\Exception $e) {
            \Log::error('Auto cache clear failed: ' . $e->getMessage());
        }
    }
}
