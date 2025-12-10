<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class CertificatesController extends Controller
{
    private const ALLOWED_EXT = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'pdf'];

    public function index(Request $request): View
    {
        $items = $this->listItems();
        Log::info('Certificates listed', ['count' => count($items)]);

        return view('certificates', ['items' => $items]);
    }

    public function listItems(): array
    {
        return Cache::remember('certificates.index', 30, function () {
            $list = [];
            $disk = Storage::disk('public');
            $baseDir = 'certificates';

            if ($disk->exists($baseDir)) {
                foreach ($disk->files($baseDir) as $path) {
                    $name = basename($path);
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    if (! in_array($ext, self::ALLOWED_EXT, true)) {
                        continue;
                    }
                    $basename = pathinfo($name, PATHINFO_FILENAME);
                    if (trim((string) $basename) === '') {
                        continue;
                    }
                    $size = (int) $disk->size($path);
                    $mtime = (int) $disk->lastModified($path);
                    if ($size <= 0) {
                        continue;
                    }
                    $isImage = in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true);
                    $n = strtolower($basename);
                    $category = 'Other';
                    if (str_contains($n, 'cisco') || str_contains($n, 'cyber')) {
                        $category = 'Cisco';
                    }
                    if (str_contains($n, 'tesda')) {
                        $category = 'TESDA';
                    }
                    if (str_contains($n, 'dict') || str_contains($n, 'workspace') || str_contains($n, 'presentation')) {
                        $category = 'DICT';
                    }
                    $abs = $disk->path($path);
                    $hash = @sha1_file($abs) ?: null;
                    $list[] = [
                        'name' => $basename,
                        'ext' => $ext,
                        'url' => url('/certificates/'.$name),
                        'thumb' => url('/certificates/thumb/'.$name),
                        'size' => $size,
                        'mtime' => $mtime,
                        'isImage' => $isImage,
                        'category' => $category,
                        'hash' => $hash,
                    ];
                }
            }

            $legacyDir = public_path('certificates');
            if (is_dir($legacyDir)) {
                foreach (scandir($legacyDir) as $name) {
                    if ($name === '.' || $name === '..') {
                        continue;
                    }
                    $full = $legacyDir.DIRECTORY_SEPARATOR.$name;
                    if (! is_file($full)) {
                        continue;
                    }
                    $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                    if (! in_array($ext, self::ALLOWED_EXT, true)) {
                        continue;
                    }
                    $basename = pathinfo($full, PATHINFO_FILENAME);
                    if (trim((string) $basename) === '') {
                        continue;
                    }
                    $mtime = filemtime($full) ?: time();
                    $size = filesize($full) ?: 0;
                    $isImage = in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true);
                    $n = strtolower($basename);
                    $category = 'Other';
                    if (str_contains($n, 'cisco') || str_contains($n, 'cyber')) {
                        $category = 'Cisco';
                    }
                    if (str_contains($n, 'tesda')) {
                        $category = 'TESDA';
                    }
                    if (str_contains($n, 'dict') || str_contains($n, 'workspace') || str_contains($n, 'presentation')) {
                        $category = 'DICT';
                    }
                    if ($size <= 0) {
                        continue;
                    }
                    $hash = @sha1_file($full) ?: null;
                    $list[] = [
                        'name' => $basename,
                        'ext' => $ext,
                        'url' => url('/certificates/'.$name),
                        'thumb' => url('/certificates/thumb/'.$name),
                        'size' => $size,
                        'mtime' => $mtime,
                        'isImage' => $isImage,
                        'category' => $category,
                        'hash' => $hash,
                    ];
                }
            }

            $imagesDir = public_path('images/certificates');
            if (is_dir($imagesDir)) {
                foreach (scandir($imagesDir) as $name) {
                    if ($name === '.' || $name === '..') {
                        continue;
                    }
                    $full = $imagesDir.DIRECTORY_SEPARATOR.$name;
                    if (! is_file($full)) {
                        continue;
                    }
                    $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                    if (! in_array($ext, self::ALLOWED_EXT, true)) {
                        continue;
                    }
                    $basename = pathinfo($full, PATHINFO_FILENAME);
                    if (trim((string) $basename) === '') {
                        continue;
                    }
                    $mtime = filemtime($full) ?: time();
                    $size = filesize($full) ?: 0;
                    $isImage = in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true);
                    $n = strtolower($basename);
                    $category = 'Other';
                    if (str_contains($n, 'cisco') || str_contains($n, 'cyber')) {
                        $category = 'Cisco';
                    }
                    if (str_contains($n, 'tesda')) {
                        $category = 'TESDA';
                    }
                    if (str_contains($n, 'dict') || str_contains($n, 'workspace') || str_contains($n, 'presentation')) {
                        $category = 'DICT';
                    }
                    if ($size <= 0) {
                        continue;
                    }
                    $hash = @sha1_file($full) ?: null;
                    $list[] = [
                        'name' => $basename,
                        'ext' => $ext,
                        'url' => asset('images/certificates/'.$name),
                        'thumb' => null,
                        'size' => $size,
                        'mtime' => $mtime,
                        'isImage' => $isImage,
                        'category' => $category,
                        'hash' => $hash,
                    ];
                }
            }

            $publicAssets = public_path('assets/certificates');
            if (is_dir($publicAssets)) {
                foreach (scandir($publicAssets) as $name) {
                    if ($name === '.' || $name === '..') {
                        continue;
                    }
                    $full = $publicAssets.DIRECTORY_SEPARATOR.$name;
                    if (! is_file($full)) {
                        continue;
                    }
                    $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                    if (! in_array($ext, self::ALLOWED_EXT, true)) {
                        continue;
                    }
                    $basename = pathinfo($full, PATHINFO_FILENAME);
                    if (trim((string) $basename) === '') {
                        continue;
                    }
                    $mtime = filemtime($full) ?: time();
                    $size = filesize($full) ?: 0;
                    $isImage = in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true);
                    $n = strtolower($basename);
                    $category = 'Other';
                    if (str_contains($n, 'cisco') || str_contains($n, 'cyber')) {
                        $category = 'Cisco';
                    }
                    if (str_contains($n, 'tesda')) {
                        $category = 'TESDA';
                    }
                    if (str_contains($n, 'dict') || str_contains($n, 'workspace') || str_contains($n, 'presentation')) {
                        $category = 'DICT';
                    }
                    if ($size <= 0) {
                        continue;
                    }
                    $hash = @sha1_file($full) ?: null;
                    $list[] = [
                        'name' => $basename,
                        'ext' => $ext,
                        'url' => asset('assets/certificates/'.$name),
                        'thumb' => null,
                        'size' => $size,
                        'mtime' => $mtime,
                        'isImage' => $isImage,
                        'category' => $category,
                        'hash' => $hash,
                    ];
                }
            }

            $baseAssets = base_path('assets/certificates');
            if (is_dir($baseAssets)) {
                foreach (scandir($baseAssets) as $name) {
                    if ($name === '.' || $name === '..') {
                        continue;
                    }
                    $full = $baseAssets.DIRECTORY_SEPARATOR.$name;
                    if (! is_file($full)) {
                        continue;
                    }
                    $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                    if (! in_array($ext, self::ALLOWED_EXT, true)) {
                        continue;
                    }
                    $basename = pathinfo($full, PATHINFO_FILENAME);
                    if (trim((string) $basename) === '') {
                        continue;
                    }
                    $mtime = filemtime($full) ?: time();
                    $size = filesize($full) ?: 0;
                    $isImage = in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true);
                    $n = strtolower($basename);
                    $category = 'Other';
                    if (str_contains($n, 'cisco') || str_contains($n, 'cyber')) {
                        $category = 'Cisco';
                    }
                    if (str_contains($n, 'tesda')) {
                        $category = 'TESDA';
                    }
                    if (str_contains($n, 'dict') || str_contains($n, 'workspace') || str_contains($n, 'presentation')) {
                        $category = 'DICT';
                    }
                    if ($size <= 0) {
                        continue;
                    }
                    $hash = @sha1_file($full) ?: null;
                    $list[] = [
                        'name' => $basename,
                        'ext' => $ext,
                        'url' => asset('assets/certificates/'.$name),
                        'thumb' => null,
                        'size' => $size,
                        'mtime' => $mtime,
                        'isImage' => $isImage,
                        'category' => $category,
                        'hash' => $hash,
                    ];
                }
            } else {
                Log::warning('Base assets certificates directory missing', ['path' => $baseAssets]);
            }

            $seen = [];
            $dedup = [];
            foreach ($list as $it) {
                $key = $it['hash'] ?? strtolower(($it['name'] ?? '').'.'.($it['ext'] ?? ''));
                if (! isset($seen[$key]) || (($it['mtime'] ?? 0) > ($seen[$key]['mtime'] ?? 0))) {
                    $seen[$key] = $it;
                }
            }
            foreach ($seen as $it) {
                $dedup[] = $it;
            }
            $list = $dedup;
            usort($list, fn ($a, $b) => $b['mtime'] <=> $a['mtime']);

            return $list;
        });
    }

    public function show(string $file): SymfonyResponse
    {
        $file = str_replace('..', '', $file);
        $disk = Storage::disk('public');
        $path = 'certificates/'.$file;
        if ($disk->exists($path)) {
            $abs = $disk->path($path);

            return Response::file($abs, ['Content-Type' => $this->mimeByExt(pathinfo($abs, PATHINFO_EXTENSION))]);
        }
        $legacy = public_path('certificates/'.$file);
        if (is_file($legacy)) {
            return Response::file($legacy, ['Content-Type' => $this->mimeByExt(pathinfo($legacy, PATHINFO_EXTENSION))]);
        }
        $baseAsset = base_path('assets/certificates/'.$file);
        if (is_file($baseAsset)) {
            return Response::file($baseAsset, ['Content-Type' => $this->mimeByExt(pathinfo($baseAsset, PATHINFO_EXTENSION))]);
        }
        $slug = Str::slug(Str::of($file)->beforeLast('.'), '-');
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $pubDir = public_path('assets/certificates');
        if (is_dir($pubDir)) {
            foreach (scandir($pubDir) as $name) {
                if ($name === '.' || $name === '..') {
                    continue;
                }
                $full = $pubDir.DIRECTORY_SEPARATOR.$name;
                if (! is_file($full)) {
                    continue;
                }
                $e = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                if ($e !== $ext) {
                    continue;
                }
                $s = Str::slug(pathinfo($full, PATHINFO_FILENAME), '-');
                if ($s === $slug) {
                    return Response::file($full, ['Content-Type' => $this->mimeByExt($e)]);
                }
            }
        }
        $baseDir = base_path('assets/certificates');
        if (is_dir($baseDir)) {
            foreach (scandir($baseDir) as $name) {
                if ($name === '.' || $name === '..') {
                    continue;
                }
                $full = $baseDir.DIRECTORY_SEPARATOR.$name;
                if (! is_file($full)) {
                    continue;
                }
                $e = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                if ($e !== $ext) {
                    continue;
                }
                $s = Str::slug(pathinfo($full, PATHINFO_FILENAME), '-');
                if ($s === $slug) {
                    return Response::file($full, ['Content-Type' => $this->mimeByExt($e)]);
                }
            }
        }
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif', 'pdf'], true)) {
            Log::warning('Certificate file not found, returning placeholder', ['file' => $file]);
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600"><rect width="100%" height="100%" fill="#f1f5f9"/><text x="50%" y="50%" text-anchor="middle" font-size="24" font-family="Segoe UI, Roboto" fill="#64748b">Image unavailable</text></svg>';

            return response($svg, 200)->header('Content-Type', 'image/svg+xml');
        }
        abort(404);
    }

    public function thumbnail(string $file)
    {
        $file = str_replace('..', '', $file);
        $disk = Storage::disk('public');
        $src = 'certificates/'.$file;
        $thumbDir = 'certificates/_thumbs';
        $disk->makeDirectory($thumbDir);
        $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
        $thumbName = pathinfo($file, PATHINFO_FILENAME).'.jpg';
        $thumbPath = $thumbDir.'/'.$thumbName;

        if ($disk->exists($thumbPath)) {
            return Response::file($disk->path($thumbPath), ['Content-Type' => 'image/jpeg']);
        }

        if ($disk->exists($src) && in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
            $ok = $this->generateThumbnail($disk->path($src), $disk->path($thumbPath));
            if ($ok) {
                return Response::file($disk->path($thumbPath), ['Content-Type' => 'image/jpeg']);
            }
        }

        $legacy = public_path('certificates/'.$file);
        if (is_file($legacy) && in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
            $ok = $this->generateThumbnail($legacy, $disk->path($thumbPath));
            if ($ok) {
                return Response::file($disk->path($thumbPath), ['Content-Type' => 'image/jpeg']);
            }
        }

        $baseAsset = base_path('assets/certificates/'.$file);
        if (is_file($baseAsset) && in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
            $ok = $this->generateThumbnail($baseAsset, $disk->path($thumbPath));
            if ($ok) {
                return Response::file($disk->path($thumbPath), ['Content-Type' => 'image/jpeg']);
            }
        }
        $slug = Str::slug(Str::of($file)->beforeLast('.'), '-');
        $pubDir = public_path('assets/certificates');
        if (is_dir($pubDir) && in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
            foreach (scandir($pubDir) as $name) {
                if ($name === '.' || $name === '..') {
                    continue;
                }
                $full = $pubDir.DIRECTORY_SEPARATOR.$name;
                if (! is_file($full)) {
                    continue;
                }
                $e = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                if ($e !== $ext) {
                    continue;
                }
                $s = Str::slug(pathinfo($full, PATHINFO_FILENAME), '-');
                if ($s === $slug) {
                    $ok = $this->generateThumbnail($full, $disk->path($thumbPath));
                    if ($ok) {
                        return Response::file($disk->path($thumbPath), ['Content-Type' => 'image/jpeg']);
                    }
                }
            }
        }
        $baseDir = base_path('assets/certificates');
        if (is_dir($baseDir) && in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
            foreach (scandir($baseDir) as $name) {
                if ($name === '.' || $name === '..') {
                    continue;
                }
                $full = $baseDir.DIRECTORY_SEPARATOR.$name;
                if (! is_file($full)) {
                    continue;
                }
                $e = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                if ($e !== $ext) {
                    continue;
                }
                $s = Str::slug(pathinfo($full, PATHINFO_FILENAME), '-');
                if ($s === $slug) {
                    $ok = $this->generateThumbnail($full, $disk->path($thumbPath));
                    if ($ok) {
                        return Response::file($disk->path($thumbPath), ['Content-Type' => 'image/jpeg']);
                    }
                }
            }
        }

        Log::warning('Thumbnail not generated, returning placeholder', ['file' => $file, 'ext' => $ext]);
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600"><rect width="100%" height="100%" fill="#f1f5f9"/><text x="50%" y="50%" text-anchor="middle" font-size="24" font-family="Segoe UI, Roboto" fill="#64748b">'.strtoupper($ext).' file</text></svg>';

        return response($svg, 200)->header('Content-Type', 'image/svg+xml');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cert_file' => ['required', 'file', 'mimetypes:image/png,image/jpeg,image/webp,image/gif,application/pdf', 'max:8192'],
            'name' => ['nullable', 'string', 'max:200'],
        ]);

        /** @var UploadedFile $file */
        $file = $request->file('cert_file');
        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, self::ALLOWED_EXT, true)) {
            return response()->json(['ok' => false, 'error' => 'Unsupported file type'], 422);
        }

        $basename = $request->string('name')->trim() ?: Str::of($file->getClientOriginalName())->beforeLast('.');
        $safeBase = Str::slug((string) $basename, '-');
        $filename = $safeBase.'.'.$ext;
        $disk = Storage::disk('public');
        $path = $disk->putFileAs('certificates', $file, $filename, 'public');
        $size = (int) $disk->size($path);
        $mtime = (int) $disk->lastModified($path);

        if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
            $disk->makeDirectory('certificates/_thumbs');
            $this->generateThumbnail($disk->path($path), $disk->path('certificates/_thumbs/'.Str::of($filename)->beforeLast('.').'.jpg'));
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('certifications')) {
            $category = 'Other';
            $n = strtolower((string) $basename);
            if (str_contains($n, 'cisco') || str_contains($n, 'cyber')) {
                $category = 'Cisco';
            }
            if (str_contains($n, 'tesda')) {
                $category = 'TESDA';
            }
            if (str_contains($n, 'dict') || str_contains($n, 'workspace') || str_contains($n, 'presentation')) {
                $category = 'DICT';
            }
            \App\Models\Certification::updateOrCreate(
                ['original_filename' => $file->getClientOriginalName()],
                [
                    'name' => (string) $basename,
                    'path' => 'certificates/'.$filename,
                    'thumbnail_path' => 'certificates/_thumbs/'.Str::of($filename)->beforeLast('.').'.jpg',
                    'ext' => $ext,
                    'size' => $size,
                    'mtime' => $mtime,
                    'category' => $category,
                    'user_id' => \Illuminate\Support\Facades\Auth::id(),
                ]
            );
        }

        $assetsDir = public_path('assets/certificates');
        @mkdir($assetsDir, 0775, true);
        @copy($disk->path($path), $assetsDir.DIRECTORY_SEPARATOR.$filename);
        if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif'], true)) {
            $thumbDir = $assetsDir.DIRECTORY_SEPARATOR.'_thumbs';
            @mkdir($thumbDir, 0775, true);
            $thumbName = Str::of($filename)->beforeLast('.').'.jpg';
            @copy($disk->path('certificates/_thumbs/'.$thumbName), $thumbDir.DIRECTORY_SEPARATOR.$thumbName);
        }
        Log::info('Certificate uploaded', ['file' => $filename, 'size' => $size]);

        return response()->json([
            'ok' => true,
            'item' => [
                'name' => (string) $basename,
                'ext' => $ext,
                'url' => url('/certificates/'.$filename),
                'thumb' => url('/certificates/thumb/'.$filename),
                'size' => $size,
                'mtime' => $mtime,
            ],
        ]);
    }

    private function generateThumbnail(string $srcPath, string $destPath, int $maxW = 400, int $maxH = 300): bool
    {
        if (! function_exists('imagecreatetruecolor')) {
            return false;
        }
        $ext = strtolower(pathinfo($srcPath, PATHINFO_EXTENSION));
        $img = null;
        if ($ext === 'jpg' || $ext === 'jpeg') {
            $img = @imagecreatefromjpeg($srcPath);
        } elseif ($ext === 'png') {
            $img = @imagecreatefrompng($srcPath);
        } elseif ($ext === 'webp') {
            $img = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($srcPath) : null;
        } elseif ($ext === 'gif') {
            $img = @imagecreatefromgif($srcPath);
        }
        if (! $img) {
            return false;
        }
        $w = imagesx($img);
        $h = imagesy($img);
        $ratio = min($maxW / $w, $maxH / $h);
        $tw = (int) max(1, floor($w * $ratio));
        $th = (int) max(1, floor($h * $ratio));
        $thumb = imagecreatetruecolor($tw, $th);
        imagecopyresampled($thumb, $img, 0, 0, 0, 0, $tw, $th, $w, $h);
        $ok = imagejpeg($thumb, $destPath, 85);
        imagedestroy($img);
        imagedestroy($thumb);

        return (bool) $ok;
    }

    private function mimeByExt(string $ext): string
    {
        $ext = strtolower($ext);

        return match ($ext) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
