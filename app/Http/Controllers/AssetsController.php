<?php

namespace App\Http\Controllers;

class AssetsController extends Controller
{
    private array $allowed = ['svg', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'pdf', 'css', 'js'];

    public function file(string $path)
    {
        $safe = str_replace(['..', '\\'], ['/', '/'], $path);
        $publicFull = public_path('assets/'.$safe);
        $full = file_exists($publicFull) && is_file($publicFull) ? $publicFull : base_path('assets/'.$safe);
        $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        if (! in_array($ext, $this->allowed, true)) {
            abort(403);
        }
        if (! file_exists($full) || ! is_file($full)) {
            if ($safe === 'cert-placeholder.svg') {
                $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800" viewBox="0 0 1200 800"><rect x="0" y="0" width="1200" height="800" fill="#f8fafc"/><rect x="40" y="40" width="1120" height="720" rx="24" fill="#fff" stroke="#cbd5e1" stroke-width="4"/><text x="600" y="400" text-anchor="middle" font-size="36" font-family="Segoe UI, Roboto" fill="#0f172a">Certificate</text><text x="600" y="460" text-anchor="middle" font-size="18" font-family="Segoe UI, Roboto" fill="#64748b">Image unavailable • preview placeholder</text></svg>';

                return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
            }
            abort(404);
        }
        $mime = match ($ext) {
            'css' => 'text/css','js' => 'application/javascript','svg' => 'image/svg+xml','png' => 'image/png','jpg','jpeg' => 'image/jpeg','webp' => 'image/webp','gif' => 'image/gif','pdf' => 'application/pdf', default => 'application/octet-stream'
        };

        return response()->file($full, ['Content-Type' => $mime]);
    }

    public function profile(\Illuminate\Http\Request $request)
    {
        $path = public_path('assets/profile/default.jpg');
        if ($request->method() === 'HEAD') {
            return response('', 200, ['Content-Type' => 'image/jpeg']);
        }
        if (file_exists($path)) {
            return response()->file($path, ['Content-Type' => 'image/jpeg']);
        }

        return response('<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600"><rect width="100%" height="100%" fill="#f1f5f9"/><text x="50%" y="50%" text-anchor="middle" font-family="Segoe UI, Roboto" font-size="24" fill="#64748b">No Profile Image</text></svg>', 200, ['Content-Type' => 'image/svg+xml']);
    }
}
