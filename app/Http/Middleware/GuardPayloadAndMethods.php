<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuardPayloadAndMethods
{
    private const MAX_CONTENT_BYTES = 65536;

    public function handle(Request $request, Closure $next): Response
    {
        $method = strtoupper($request->getMethod());
        if (in_array($method, ['TRACE', 'TRACK', 'CONNECT'], true)) {
            abort(405, 'Method Not Allowed');
        }

        // Defense-in-depth against oversized or deeply nested JSON payload DoS.
        $contentLength = (int) $request->header('Content-Length', 0);
        if ($contentLength > self::MAX_CONTENT_BYTES) {
            abort(413, 'Payload Too Large');
        }

        if ($request->isJson()) {
            $raw = $request->getContent();
            if (strlen($raw) > self::MAX_CONTENT_BYTES) {
                abort(413, 'Payload Too Large');
            }
            if ($raw !== '') {
                json_decode($raw, false, 16);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    abort(400, 'Malformed JSON payload');
                }
            }
        }

        return $next($request);
    }
}
