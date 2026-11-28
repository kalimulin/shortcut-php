<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\Response;

final class DocsController
{
    public function ui(): never
    {
        $html = '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Shortcut API — Swagger UI</title>';
        $html .= '<style>body{margin:0}swagger-ui .topbar{display:none}</style>';
        $html .= '<link rel="stylesheet" href="https://unpkg.com/swagger-ui@5.18.0/dist/swagger-ui.css">';
        $html .= '</head><body><div id="swagger-ui"></div>';
        $html .= '<script src="https://unpkg.com/swagger-ui@5.18.0/dist/swagger-ui-bundle.js"></script>';
        $html .= '<script>SwaggerUIBundle({url:"/docs/openapi.yaml",dom_id:"#swagger-ui",deepLinking:true,presets:[SwaggerUIBundle.presets.apis],layout:"BaseLayout"});</script>';
        $html .= '</body></html>';

        Response::raw($html, 'text/html; charset=utf-8', 200, ['Cache-Control' => 'no-store']);
    }

    public function spec(): never
    {
        $file = dirname(__DIR__, 2) . '/docs/openapi.yaml';
        if (!is_file($file)) {
            Response::raw('openapi.yaml not found', 'text/plain; charset=utf-8', 500);
        }

        Response::raw((string) file_get_contents($file), 'application/x-yaml; charset=utf-8', 200, [
            'Cache-Control' => 'public, max-age=3600',
            'Content-Disposition' => 'inline; filename="openapi.yaml"',
        ]);
    }
}