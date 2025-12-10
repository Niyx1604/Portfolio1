<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Certification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        $items = Schema::hasTable('certifications')
            ? Certification::where('user_id', $user->id)->orderByDesc('mtime')->get()
            : collect();

        return view('profile.show', [
            'user' => $user,
            'items' => $items,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'file', 'mimetypes:image/jpeg,image/png', 'max:4096'],
        ]);
        $user = $request->user();
        $file = $request->file('photo');
        $ext = strtolower($file->getClientOriginalExtension());
        $targetDir = public_path('assets/profile');
        @mkdir($targetDir, 0775, true);
        $dest = $targetDir.DIRECTORY_SEPARATOR.$user->id.'.jpg';
        $ok = $this->resizeToSquare($file->getPathname(), $dest, 300);
        if (! $ok) {
            @copy($file->getPathname(), $dest);
        }
        $user->profile_image_path = 'assets/profile/'.$user->id.'.jpg';
        $user->profile_image_mime = 'image/jpeg';
        $user->profile_image_size = file_exists($dest) ? filesize($dest) : 0;
        $user->save();

        return response()->json(['ok' => true, 'path' => asset($user->profile_image_path)]);
    }

    public function photo(Request $request)
    {
        $user = $request->user();
        $path = public_path('assets/profile/'.$user->id.'.jpg');
        if (file_exists($path)) {
            return Response::file($path, ['Content-Type' => 'image/jpeg']);
        }

        return Response::file(public_path('assets/profile/default.jpg'), ['Content-Type' => 'image/jpeg']);
    }

    private function resizeToSquare(string $srcPath, string $destPath, int $size): bool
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
        $side = min($w, $h);
        $sx = (int) max(0, floor(($w - $side) / 2));
        $sy = (int) max(0, floor(($h - $side) / 2));
        $square = imagecreatetruecolor($size, $size);
        imagecopyresampled($square, $img, 0, 0, $sx, $sy, $size, $size, $side, $side);
        $ok = imagejpeg($square, $destPath, 90);
        imagedestroy($img);
        imagedestroy($square);

        return (bool) $ok;
    }
}
