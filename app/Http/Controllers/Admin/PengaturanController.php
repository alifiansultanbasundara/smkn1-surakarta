<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePengaturanRequest;
use App\Models\Pengaturan;
use App\Support\Helpers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function edit(): View
    {
        $pengaturan = Pengaturan::semuaPeta();

        return view('admin.pengaturan.edit', compact('pengaturan'));
    }

    public function update(UpdatePengaturanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['video_profil_youtube_id'] = ! empty($data['video_profil_youtube_id'])
            ? Helpers::ekstrakYoutubeId($data['video_profil_youtube_id'])
            : null;

        DB::transaction(function () use ($data): void {
            foreach ($data as $kunci => $nilai) {
                Pengaturan::query()->updateOrCreate(
                    ['kunci' => $kunci],
                    ['nilai' => $nilai !== null ? (string) $nilai : null]
                );
            }
        });

        return redirect()->route('admin.pengaturan.edit')
            ->with('success', 'Pengaturan situs dan akademik berhasil disimpan.');
    }
}
