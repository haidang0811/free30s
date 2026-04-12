<?php

// app/Http/Middleware/StoreSourceParam.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class StoreSourceParam
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('source')) {
            $source = (string) $request->query('source');
            // Chia sẻ ra view với tên 'source'
            view()->share('source', $source);

            // Đọc cookie 'sources' (mảng JSON)
            $cookieVal = Cookie::get('sources', '[]');
            $current = json_decode($cookieVal, true);
            if (!is_array($current)) {
                $current = [];
            }

            // Nếu là source MỚI, log + cập nhật cookie
            if (!in_array($source, $current, true)) {
                $current[] = $source;

                Log::channel('mkt')->info('NEW_SOURCE_CAPTURED', [
                    'source' => $source,
                    'ip'     => $request->ip(),
                    'path'   => $request->path(),
                    'ua'     => $request->userAgent(),
                ]);

                // Lưu lại cookie 1 năm (phút)
                Cookie::queue(
                    Cookie::make('sources', json_encode(array_values(array_unique($current))), 60 * 24 * 365, null, null, false, false)
                );
            }
        }

        return $next($request);
    }
}