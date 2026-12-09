<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\PlaceBlock;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlaceController extends Controller
{
    public function catalog(): JsonResponse
    {
        $places = Place::query()->latest()->get();
        $blocked = PlaceBlock::query()->latest()->get();

        return response()->json([
            'places' => $places->map(fn (Place $place): array => $this->serialize($place))->values(),
            'blocked' => $blocked->map(fn (PlaceBlock $block): array => [
                'id' => $block->id,
                'place_key' => $block->place_key,
                'place_name' => $block->place_name,
            ])->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['created_by'] = $request->user()->id;

        $place = Place::create($data);

        return response()->json([
            'message' => 'Lugar agregado correctamente.',
            'place' => $this->serialize($place),
        ], 201);
    }

    public function destroy(Place $place): JsonResponse
    {
        $place->delete();

        return response()->json([
            'message' => 'Lugar eliminado.',
            'id' => $place->id,
        ]);
    }

    public function blockBase(Request $request): JsonResponse
    {
        $data = $request->validate([
            'place_key' => ['required', 'string', 'max:191'],
            'place_name' => ['required', 'string', 'max:255'],
        ]);

        $key = Str::of($data['place_key'])->lower()->trim()->toString();
        PlaceBlock::updateOrCreate(
            ['place_key' => $key],
            ['place_name' => $data['place_name'], 'created_by' => $request->user()->id],
        );

        return response()->json([
            'message' => 'Lugar ocultado del mapa.',
            'place_key' => $key,
            'place_name' => $data['place_name'],
        ]);
    }

    public function unblockBase(Request $request): JsonResponse
    {
        $data = $request->validate([
            'place_key' => ['required', 'string', 'max:191'],
        ]);
        $key = Str::of($data['place_key'])->lower()->trim()->toString();
        PlaceBlock::query()->where('place_key', $key)->delete();

        return response()->json([
            'message' => 'Lugar restaurado.',
            'place_key' => $key,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'in:música,bares,comida,arte,eventos,naturaleza'],
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'type' => ['required', 'string', 'in:pink,orange,dark'],
            'icon' => ['required', 'string', 'in:music,martini,utensils-crossed,palette,calendar-days,leaf'],
            'description' => ['required', 'string', 'max:500'],
            'hours' => ['required', 'string', 'max:255'],
            'entry' => ['required', 'string', 'in:gratis,pago,variable,consultar'],
            'mio' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:2048'],
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base !== '' ? $base : 'lugar';
        $i = 2;
        while (Place::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    /**
     * @return array<string, mixed>
     */
    private function serialize(Place $place): array
    {
        return [
            'id' => $place->id,
            'name' => $place->name,
            'slug' => $place->slug,
            'category' => $place->category,
            'lat' => (float) $place->lat,
            'lng' => (float) $place->lng,
            'type' => $place->type,
            'icon' => $place->icon,
            'description' => $place->description,
            'hours' => $place->hours,
            'entry' => $place->entry,
            'mio' => $place->mio,
            'image_url' => $place->image_url,
        ];
    }
}
