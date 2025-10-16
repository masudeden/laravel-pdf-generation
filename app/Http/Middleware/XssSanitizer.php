<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class XssSanitizer
{
    public function handle(Request $request, Closure $next)
    {

        $allowedTags =  ['p', 'a', 'i', 'img', 'b', 'ul', 'li', 'ol', 'div', 'span', 'h1',
        'h2','h3','h4','h5','h6', 'style', 'link', 'table', 'th', 'tr', 'td', 'thead', 'tbody',
        'font'];

        $input = $request->all();
        array_walk_recursive($input, function (&$input) use($allowedTags) {
            $input = strip_tags($input, $allowedTags);
        });
        $request->merge($input);
        return $next($request);
    }
}
