<?php

namespace Laramin\Utility;

use Closure;

class Utility
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);


        return $response;
    }
}