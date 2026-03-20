<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogDocumentAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Vérifier si nous sommes dans une route de document et l'utilisateur est authentifié
        if ($request->user() && $request->route('document') !== null) {
            $document = $request->route('document');
            $action = $this->determineAction($request);

            if ($action) {
                $document->logAccess(
                    $request->user(),
                    $action,
                    $request->ip(),
                    $request->userAgent()
                );
            }
        }

        return $response;
    }

    /**
     * Déterminer l'action effectuée sur le document
     */
    private function determineAction(Request $request): ?string
    {
        $routeName = $request->route()?->getName();

        return match ($routeName) {
            'documents.show' => 'view',
            'documents.download' => 'download',
            'documents.preview' => 'preview',
            default => null,
        };
    }
}
