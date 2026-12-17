<?php

namespace App\Providers;

use App\Models\Debtor;
use App\Support\AppRole;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class TrackTallyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Save the utang limit whenever a debtor is created or updated
        if (class_exists(Debtor::class)) {
            Debtor::saving(function ($debtor) {
                $limit = request()->input('credit_limit');
                if (is_numeric($limit) && $limit >= 0) {
                    $debtor->credit_limit = $limit;
                } elseif (!$debtor->exists && $debtor->credit_limit === null) {
                    $debtor->credit_limit = 0;
                }
            });
        }

        // Add the slide panel and owner badge to every signed-in page
        Event::listen(RequestHandled::class, function (RequestHandled $e) {
            $res = $e->response;
            if (!$res instanceof Response || !$e->request->isMethod('GET') || !auth()->check()) {
                return;
            }

            $html = (string) $res->getContent();
            $pos  = strripos($html, '</body>');
            if ($pos === false) {
                return;
            }

            $limit = null;
            $p = $e->request->route('debtor');
            if ($p && class_exists(Debtor::class)) {
                $limit = is_object($p) ? $p->credit_limit : Debtor::find($p)?->credit_limit;
            }

            $cfg = json_encode([
                'name'  => auth()->user()->name ?? auth()->user()->email ?? 'Account',
                'role'  => AppRole::label(auth()->user()),
                'limit' => $limit,
            ], JSON_HEX_TAG | JSON_HEX_AMP);

            $snippet = str_replace('__CFG__', $cfg, file_get_contents(resource_path('panel/panel.html')));
            $res->setContent(substr_replace($html, $snippet, $pos, 0));
        });
    }
}