<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        $master = TeamMember::query()->where('is_master', true)->firstOrFail();
        $members = TeamMember::query()
            ->orderByDesc('is_master')
            ->orderBy('id')
            ->get();

        return view('welcome', compact('master', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nim' => ['nullable', 'string', 'max:30', 'unique:team_members,nim'],
            'description' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photo = $validated['photo'] ?? null;
        unset($validated['photo']);

        if ($photo instanceof UploadedFile) {
            $photoPath = $photo->store('team-members', 'public');

            if ($photoPath === false) {
                return redirect()->route('home')
                    ->withErrors(['photo' => 'Foto gagal disimpan. Silakan coba lagi.'])
                    ->withInput();
            }

            $validated['photo_path'] = $photoPath;
        }

        TeamMember::query()->create($validated);

        return redirect()->route('home')->with('status', 'Anggota berhasil ditambahkan.');
    }

    public function update(Request $request, TeamMember $member): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nim' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('team_members', 'nim')->ignore($member),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photo = $validated['photo'] ?? null;
        unset($validated['photo']);

        $previousPhotoPath = $member->photo_path;

        if ($photo instanceof UploadedFile) {
            $photoPath = $photo->store('team-members', 'public');

            if ($photoPath === false) {
                return redirect()->route('home')
                    ->withErrors(['photo' => 'Foto gagal disimpan. Silakan coba lagi.'])
                    ->withInput();
            }

            $validated['photo_path'] = $photoPath;
        }

        $member->update($validated);

        if ($photo instanceof UploadedFile && ! $this->deleteStoredPhoto($previousPhotoPath)) {
            return redirect()->route('home')
                ->with('status', 'Profil berhasil diperbarui, tetapi foto lama gagal dihapus.');
        }

        return redirect()->route('home')->with('status', 'Data anggota berhasil diperbarui.');
    }

    public function updateMaster(Request $request): RedirectResponse
    {
        $master = TeamMember::query()->where('is_master', true)->firstOrFail();

        $validated = $request->validate([
            'master_name' => ['required', 'string', 'max:100'],
            'master_nim' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('team_members', 'nim')->ignore($master->id),
            ],
        ]);

        $master->update([
            'name' => $validated['master_name'],
            'nim' => $validated['master_nim'] ?? null,
        ]);

        return redirect()->route('home')->with('status', 'Profil master berhasil diperbarui.');
    }

    public function destroy(TeamMember $member): RedirectResponse
    {
        $replacement = null;

        if ($member->is_master) {
            $replacement = TeamMember::query()
                ->where('id', '!=', $member->id)
                ->orderBy('id')
                ->first();

            if (! $replacement) {
                return redirect()->route('home')
                    ->withErrors(['member' => 'Anggota terakhir tidak dapat dihapus karena merupakan master.']);
            }
        }

        $photoPath = $member->photo_path;

        DB::transaction(function () use ($member, $replacement): void {
            if ($replacement) {
                $replacement->update(['is_master' => true]);
            }

            $member->delete();
        });

        if (! $this->deleteStoredPhoto($photoPath)) {
            return redirect()->route('home')
                ->with('status', 'Anggota berhasil dihapus, tetapi file fotonya gagal dihapus.');
        }

        return redirect()->route('home')->with('status', 'Anggota berhasil dihapus.');
    }

    private function deleteStoredPhoto(?string $path): bool
    {
        if (! $path || ! str_starts_with($path, 'team-members/')) {
            return true;
        }

        return Storage::disk('public')->delete($path);
    }
}
