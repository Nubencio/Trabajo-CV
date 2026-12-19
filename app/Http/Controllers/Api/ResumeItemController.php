<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResumeItemController extends Controller
{
    private const RELATIONS = [
        'cursos' => 'courses',
        'habilidades' => 'skills',
        'experiencias' => 'experiences',
        'proyectos' => 'projects',
    ];

    private const FIELDS = [
        'cursos' => ['title', 'institution', 'completed_at'],
        'habilidades' => ['name', 'level'],
        'experiencias' => ['position', 'company', 'description', 'starts_on', 'ends_on'],
        'proyectos' => ['title', 'description', 'url', 'technologies'],
    ];

    private function relation(Request $request): HasMany
    {
        $type = $request->route('type');
        abort_unless(isset(self::RELATIONS[$type]), 404);
        $profile = $request->user('api')->profile;
        abort_unless($profile, 404, 'El usuario no tiene un perfil asociado.');
        return $profile->{self::RELATIONS[$type]}();
    }

    private function rules(string $type): array
    {
        return match ($type) {
            'cursos' => ['title' => ['required', 'string', 'max:180'], 'institution' => ['nullable', 'string', 'max:180'], 'completed_at' => ['nullable', 'date']],
            'habilidades' => ['name' => ['required', 'string', 'max:120'], 'level' => ['nullable', 'string', 'max:80']],
            'experiencias' => ['position' => ['required', 'string', 'max:180'], 'company' => ['required', 'string', 'max:180'], 'description' => ['nullable', 'string', 'max:5000'], 'starts_on' => ['nullable', 'date'], 'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on']],
            'proyectos' => ['title' => ['required', 'string', 'max:180'], 'description' => ['nullable', 'string', 'max:5000'], 'url' => ['nullable', 'url', 'max:2048'], 'technologies' => ['nullable', 'string', 'max:500']],
            default => abort(404),
        };
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->relation($request)->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $type = $request->route('type');
        $item = $this->relation($request)->create($request->validate($this->rules($type)));
        return response()->json($item, 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $type = $request->route('type');
        $item = $this->relation($request)->findOrFail($id);
        $item->update($request->validate($this->rules($type)));
        return response()->json($item->fresh());
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->relation($request)->findOrFail($id)->delete();
        return response()->json(['message' => 'Registro eliminado.']);
    }
}
