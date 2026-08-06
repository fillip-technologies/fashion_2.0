<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LandingCMSController extends Controller
{
    private function getJsonPath()
    {
        return storage_path('app/landing_settings.json');
    }

    private function getDefaultSettings()
    {
        return [
            'hero_video'       => 'assets/videos/hero.mp4',
            'collection_title' => 'Collection Name',
            'season'           => 'Fall / Winter - 2026',
            'description'      => 'The Holiday 2025 Collection blends creativity with breathtaking nature and timeless elegance in the heart of the Swiss Alps.'
        ];
    }

    public function index()
    {
        $jsonPath = $this->getJsonPath();
        $defaultSettings = $this->getDefaultSettings();

        if (file_exists($jsonPath)) {
            $saved = json_decode(file_get_contents($jsonPath), true) ?? [];
            $settings = array_merge($defaultSettings, $saved);
        } else {
            $settings = $defaultSettings;
        }

        return view('admin.cms.landing', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'collection_title' => 'required|string|max:255',
            'season'           => 'required|string|max:255',
            'description'      => 'required|string',
            'hero_video_file'  => 'nullable|file|mimes:mp4,webm,mov,ogg|max:51200'
        ]);

        $jsonPath = $this->getJsonPath();
        $currentSettings = file_exists($jsonPath)
            ? (json_decode(file_get_contents($jsonPath), true) ?? $this->getDefaultSettings())
            : $this->getDefaultSettings();

        // Update Text Fields
        $currentSettings['collection_title'] = trim($request->collection_title);
        $currentSettings['season']           = trim($request->season);
        $currentSettings['description']      = trim($request->description);

        // Handle Video Upload if provided
        if ($request->hasFile('hero_video_file')) {
            $file = $request->file('hero_video_file');
            $fileName = 'hero_video_' . time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/landing');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);
            $currentSettings['hero_video'] = 'uploads/landing/' . $fileName;
        }

        // Save JSON File
        file_put_contents($jsonPath, json_encode($currentSettings, JSON_PRETTY_PRINT));

        return redirect()->back()->with('success', 'Landing Page CMS updated successfully!');
    }
}
