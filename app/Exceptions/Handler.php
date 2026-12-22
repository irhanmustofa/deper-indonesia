<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Ukuran file yang diunggah terlalu besar. Silakan unggah file dengan ukuran lebih kecil.'
                ], 413);
            }

            // Redirect back with a query parameter to bypass early request session/cookie encryption limits
            $previousUrl = url()->previous();
            $urlParts = parse_url($previousUrl);
            $queryParams = [];
            if (isset($urlParts['query'])) {
                parse_str($urlParts['query'], $queryParams);
            }
            $queryParams['error'] = 'post_too_large';
            
            $queryString = http_build_query($queryParams);
            $scheme = isset($urlParts['scheme']) ? $urlParts['scheme'] . '://' : '';
            $host = isset($urlParts['host']) ? $urlParts['host'] : '';
            $port = isset($urlParts['port']) ? ':' . $urlParts['port'] : '';
            $path = isset($urlParts['path']) ? $urlParts['path'] : '';
            $redirectUrl = $scheme . $host . $port . $path . '?' . $queryString;

            return redirect()->to($redirectUrl);
        });
    }
}
