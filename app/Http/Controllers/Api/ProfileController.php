<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Profile::with(['courses', 'skills', 'experiences', 'projects'])
            ->orderBy('id')->get());
    }

    public function show(Profile $profile): JsonResponse
    {
        return response()->json($profile->load(['courses', 'skills', 'experiences', 'projects']));
    }

    public function update(Request $request): JsonResponse
    {
        $profile = $request->user('api')->profile;
        abort_unless($profile, 404, 'El usuario no tiene un perfil asociado.');

        $data = $request->validate([
            'full_name' => ['sometimes', 'required', 'string', 'max:160'],
            'headline' => ['sometimes', 'nullable', 'string', 'max:180'],
            'photo_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'education' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);

        $profile->update($data);
        return response()->json($profile->fresh()->load(['courses', 'skills', 'experiences', 'projects']));
    }
}
