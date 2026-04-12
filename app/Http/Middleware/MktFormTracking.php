<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class MktFormTracking
{
    public function handle(Request $request, Closure $next)
    {
        // Chỉ log các method thay đổi trạng thái (tuỳ bạn)
        if (in_array($request->method(), ['POST','PUT','PATCH','DELETE'], true)) {

            // Lấy source ưu tiên: hidden _mkt_source → query source → cookie (nếu bạn có)
            $source = $request->input('_mkt_source')
                ?? $request->query('source')
                ?? null;
            
            $tiktok_url = $request->input('tiktok_url') ?? null;

            // Lấy UA: ưu tiên header server (đáng tin cậy hơn)
            $uaHeader = $request->userAgent();
            $uaClient = $request->input('_mkt_ua'); // client gửi kèm để tham khảo
            $clientHash = hash('sha256', $request->ip().$uaHeader);

            // Chỉ ghi log khi có source (nếu muốn log tất cả thì bỏ điều kiện này)
            if (!empty($source)) {
                Log::channel('mkt')->info('FORM_SUBMITTED', [
                    'hash'     => $clientHash,
                    'source'   => (string) $source,
                    'ip'       => $request->ip(),
                    'method'   => $request->method(),
                    'path'     => $request->path(),
                    'ua'       => $uaHeader,
                    'ua_client'=> $uaClient, // tham khảo
                    'ref'      => $request->headers->get('referer'),
                    'tiktok_url' => $tiktok_url
                ]);
            } else {
                Log::channel('mkt')->info('FORM_SUBMITTED', [
                    'hash'     => $clientHash,
                    'source'   => 'organic',
                    'ip'       => $request->ip(),
                    'method'   => $request->method(),
                    'path'     => $request->path(),
                    'ua'       => $uaHeader,
                    'ua_client'=> $uaClient, // tham khảo
                    'ref'      => $request->headers->get('referer'),
                    'tiktok_url' => $tiktok_url
                ]);
            }

            // Skip Request & WARNING LOGS (20 request / 1h) - khi đạt ngưỡng phải tạm ngưng 1h
            $count = Cache::get($clientHash, 0);
            if ($count >= 20) {
                Log::channel('mkt')->warning('SKIP_FORM_SUBMITTED', [
                    'hash'     => $clientHash,
                    'source'   => 'organic',
                    'ip'       => $request->ip(),
                    'method'   => $request->method(),
                    'path'     => $request->path(),
                    'ua'       => $uaHeader,
                    'ua_client'=> $uaClient, // tham khảo
                    'ref'      => $request->headers->get('referer'),
                    'tiktok_url' => $tiktok_url,
                    'count' => $count
                ]);
                return response()->json([
                    'message' => 'Oops! Bạn đã dùng hết tài nguyên miễn phí. Hãy nghỉ ngơi chút xíu và quay lại sau 69 phút nhé!'
                ], 429); // Too Many Requests
            }
            // Tăng count và đặt TTL = 1 h
            Cache::put($clientHash, $count + 1, now()->addSeconds(3600));
        }

        return $next($request);
    }
}