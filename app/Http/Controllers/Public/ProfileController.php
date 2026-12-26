<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HeroSetting;
use App\Models\Profile;
use App\Models\Staff;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $staffs  = Staff::orderBy('name')->get();

        

        $histories = ($profile && !empty($profile->histories))
            ? collect($profile->histories)->map(fn($h) => (object) $h)
            : null;

        $defaultProspects = [
            'Software Engineer',
            'Game Developer',
            'UI/UX Designer',
            'Data Scientist',
            'Cybersecurity Analyst',
            'IT Consultant',
        ];

        $prospects = $defaultProspects;

        $facilities = ($profile && !empty($profile->facilities))
            ? collect($profile->facilities)->map(fn($f) => (object) $f)
            : collect();

        if ($profile && !empty($profile->prospects)) {
            $raw = $profile->prospects;

            if (is_array($raw)) {
                $prospects = $raw;
            } else {
                $decoded = json_decode($raw, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $prospects = array_values(array_filter(array_map('trim', $decoded)));
                } else {
                    $parts = preg_split("/\r\n|\r|\n|,/", $raw);
                    $prospects = array_values(array_filter(array_map('trim', $parts)));
                }
            }
        }

        return view('profile', compact('profile', 'staffs', 'prospects', 'histories', 'facilities'));
    }
}
