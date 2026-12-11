<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $photos = Photo::query()
            ->with('user', 'airline', 'aircraft', 'airport')
            ->withCount(['likes', 'comments', 'reports'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.index', compact('photos'));
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $this->deleteFiles($photo);

        $photo->delete();

        return back()->with('success', 'Foto dihapus permanen.');
    }

    public function unhide(Photo $photo): RedirectResponse
    {
        $photo->update(['status' => 'visible']);

        return back()->with('success', 'Foto di-unhide dan tayang kembali.');
    }

    private function deleteFiles(Photo $photo): void
    {
        $disk = Storage::disk(photo_disk());

        if ($photo->image_path) {
            $disk->delete($photo->image_path);
        }
        if ($photo->thumbnail_path) {
            $disk->delete($photo->thumbnail_path);
        }
    }
}
