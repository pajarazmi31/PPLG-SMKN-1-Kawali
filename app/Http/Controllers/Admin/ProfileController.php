<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $staffs  = Staff::orderBy('name')->get();

        return view('admin.profile.index', compact('profile', 'staffs'));
    }

    public function edit()
    {
        $profile = Profile::first();
        $staffs  = Staff::orderBy('name')->get();

        $defaultStaff = [
            ['name' => 'Yanto Supriyanto S.Kom', 'position' => 'Kepala Jurusan'],
            ['name' => 'Yanto Supriyanto S.Kom', 'position' => 'Kepala Jurusan'],
            ['name' => 'Yanto Supriyanto S.Kom', 'position' => 'Kepala Jurusan'],
        ];

        return view('admin.profile.edit', compact('profile', 'staffs', 'defaultStaff'));
    }

public function update(Request $request)
    {
        $request->validate([
            'hero_image'                  => 'nullable|image|max:2048',
            'vision'                      => 'nullable|string',
            'mission'                     => 'nullable|string',
            'head_name'                   => 'nullable|string|max:255',
            'head_title'                  => 'nullable|string|max:255',
            'head_photo'                  => 'nullable|image|max:2048',
            'head_message'                => 'nullable|string',
            'staff_title'                 => 'nullable|string|max:255',
            'staff_subtitle'              => 'nullable|string|max:255',
            'facility_title'              => 'nullable|string|max:255',
            'facility_subtitle'           => 'nullable|string|max:255',
            'histories'                   => 'nullable|array',
            'histories.*.year'            => 'nullable|string|max:20',
            'histories.*.offset'          => 'nullable|in:top,bottom',
            'histories.*.points'          => 'nullable|string',
            'histories.*.image'           => 'nullable|image|max:2048',
            'histories.*.existing_image'  => 'nullable|string',
            'facilities'                  => 'nullable|array',
            'facilities.*.title'          => 'nullable|string|max:255',
            'facilities.*.description'    => 'nullable|string',
            'facilities.*.image'          => 'nullable|image|max:2048',
            'facilities.*.existing_image' => 'nullable|string',
        ]);

        $profile = Profile::first() ?? new Profile();

        $profile->vision            = $request->input('vision');
        $profile->mission           = $request->input('mission');
        $profile->head_name         = $request->input('head_name');
        $profile->head_title        = $request->input('head_title');
        $profile->head_message      = $request->input('head_message');
        $profile->staff_title       = $request->input('staff_title');
        $profile->staff_subtitle    = $request->input('staff_subtitle');
        $profile->facility_title    = $request->input('facility_title');
        $profile->facility_subtitle = $request->input('facility_subtitle');

        // Upload Hero Image
        if ($request->hasFile('hero_image')) {
            if ($profile->hero_image && Storage::disk('public')->exists($profile->hero_image)) {
                Storage::disk('public')->delete($profile->hero_image);
            }
            $profile->hero_image = $request->file('hero_image')->store('profile', 'public');
        }

        // Upload Foto Kepala Program Keahlian
        if ($request->hasFile('head_photo')) {
            if ($profile->head_photo && Storage::disk('public')->exists($profile->head_photo)) {
                Storage::disk('public')->delete($profile->head_photo);
            }
            $profile->head_photo = $request->file('head_photo')->store('profile', 'public');
        }

        // Proses Kelola Sejarah (JSON)
        $historiesData = [];
        $rawHistories = $request->input('histories', []);

        foreach ($rawHistories as $idx => $item) {
            $year = trim($item['year'] ?? '');
            if ($year === '') {
                continue;
            }

            $imagePath = $item['existing_image'] ?? null;

            if ($request->hasFile("histories.{$idx}.image")) {
                if ($imagePath && !str_starts_with($imagePath, 'http') && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $request->file("histories.{$idx}.image")->store('profile/histories', 'public');
            }

            $pointsRaw = $item['points'] ?? '';
            $points = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $pointsRaw))));

            $historiesData[] = [
                'year'   => $year,
                'image'  => $imagePath,
                'offset' => ($item['offset'] ?? 'top') === 'bottom' ? 'bottom' : 'top',
                'points' => $points,
            ];
        }

        // Proses Kelola Fasilitas (JSON)
        $facilitiesData = [];
        $rawFacilities = $request->input('facilities', []);

        foreach ($rawFacilities as $idx => $item) {
            $title = trim($item['title'] ?? '');
            if ($title === '') {
                continue; // lewati baris kosong
            }

            $imagePath = $item['existing_image'] ?? null;

            if ($request->hasFile("facilities.{$idx}.image")) {
                if ($imagePath && !str_starts_with($imagePath, 'http') && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $request->file("facilities.{$idx}.image")->store('profile/facilities', 'public');
            }

            $facilitiesData[] = [
                'title'       => $title,
                'description' => trim($item['description'] ?? ''),
                'image'       => $imagePath,
            ];
        }

        $profile->histories  = $historiesData;
        $profile->facilities = $facilitiesData;
        $profile->save();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profil jurusan berhasil diperbarui.');
    }
}
