<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MoveInvitationMediaRequest;
use App\Http\Requests\StoreInvitationMediaRequest;
use App\Http\Requests\UpdateInvitationMediaRequest;
use App\Models\Invitation;
use App\Models\InvitationMedia;
use App\Support\InvitationMediaStorage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class InvitationMediaController extends Controller
{
    public function index(Invitation $invitation): View
    {
        return view('admin.invitations.media.index', [
            'invitation' => $invitation,
            'media' => $invitation->media,
            'imageLimit' => (int) config('invitation-media.max_images_per_invitation', 20),
        ]);
    }

    public function store(
        StoreInvitationMediaRequest $request,
        Invitation $invitation,
        InvitationMediaStorage $mediaStorage,
    ): RedirectResponse {
        $imageLimit = (int) config('invitation-media.max_images_per_invitation', 20);

        if ($invitation->media()->count() >= $imageLimit) {
            return back()->withErrors([
                'image' => "Setiap undangan dapat memiliki maksimal {$imageLimit} foto.",
            ]);
        }

        $validated = $request->validated();
        $upload = $validated['image'] ?? null;

        if (! $upload instanceof UploadedFile) {
            return back()->withErrors(['image' => 'Pilih foto yang akan diunggah.']);
        }

        $storedMedia = $mediaStorage->store($invitation, $upload);

        try {
            $invitation->media()->create([
                ...$storedMedia,
                'alt_text' => $validated['alt_text'],
                'sort_order' => ((int) $invitation->media()->max('sort_order')) + 1,
            ]);
        } catch (Throwable $exception) {
            $mediaStorage->deletePaths($invitation->getKey(), [
                $storedMedia['path'],
                ...array_column($storedMedia['responsive_variants'], 'path'),
            ]);

            throw $exception;
        }

        return redirect()
            ->route('admin.invitations.media.index', $invitation)
            ->with('status', 'Foto berhasil diunggah.');
    }

    public function update(
        UpdateInvitationMediaRequest $request,
        Invitation $invitation,
        InvitationMedia $media,
        InvitationMediaStorage $mediaStorage,
    ): RedirectResponse {
        $validated = $request->validated();
        $upload = $validated['image'] ?? null;
        $storedMedia = $upload instanceof UploadedFile
            ? $mediaStorage->store($invitation, $upload)
            : null;
        $previousPaths = $media->storagePaths();

        try {
            $media->fill([
                'alt_text' => $validated['alt_text'],
                ...($storedMedia ?? []),
            ])->save();
        } catch (Throwable $exception) {
            if ($storedMedia !== null) {
                $mediaStorage->deletePaths($invitation->getKey(), [
                    $storedMedia['path'],
                    ...array_column($storedMedia['responsive_variants'], 'path'),
                ]);
            }

            throw $exception;
        }

        if ($storedMedia !== null) {
            $mediaStorage->deletePaths($invitation->getKey(), $previousPaths);
        }

        return redirect()
            ->route('admin.invitations.media.index', $invitation)
            ->with('status', $storedMedia === null ? 'Deskripsi foto berhasil diperbarui.' : 'Foto berhasil diganti.');
    }

    public function move(
        MoveInvitationMediaRequest $request,
        Invitation $invitation,
        InvitationMedia $media,
    ): RedirectResponse {
        $direction = $request->validated('direction');

        DB::transaction(function () use ($direction, $invitation, $media): void {
            /** @var Collection<int, InvitationMedia> $orderedMedia */
            $orderedMedia = $invitation->media()
                ->lockForUpdate()
                ->get();
            $currentIndex = $orderedMedia->search(static fn (InvitationMedia $item): bool => $item->is($media));

            if ($currentIndex === false) {
                return;
            }

            $targetIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;

            if (! $orderedMedia->has($targetIndex)) {
                return;
            }

            $items = $orderedMedia->all();
            [$items[$currentIndex], $items[$targetIndex]] = [$items[$targetIndex], $items[$currentIndex]];

            foreach (array_values($items) as $index => $item) {
                $item->forceFill(['sort_order' => $index + 1])->save();
            }
        });

        return redirect()
            ->route('admin.invitations.media.index', $invitation)
            ->with('status', 'Urutan foto berhasil diperbarui.');
    }

    public function destroy(
        Invitation $invitation,
        InvitationMedia $media,
        InvitationMediaStorage $mediaStorage,
    ): RedirectResponse {
        $media->delete();
        $mediaStorage->delete($media);

        return redirect()
            ->route('admin.invitations.media.index', $invitation)
            ->with('status', 'Foto berhasil dihapus.');
    }
}
