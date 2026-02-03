<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // لا تضع أي شيء هنا للإنتاج
    ];
    
    /**
     * Determine if the request should be excluded from CSRF verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function inExceptArray($request)
    {
        // فقط للتنمية، يمكن إضافة استثناءات
        if (app()->environment('local')) {
            $this->except[] = 'tests/store';
        }
        
        return parent::inExceptArray($request);
    }
}