<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

class ChatController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:30'],
            'messages.*.role' => ['required', 'string', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:2000'],
        ]);

        $messages = array_merge([
            [
                'role' => 'system',
                'content' => 'Eres Orbitito, el asistente virtual de Órbita, una app para descubrir Cali, Colombia. Hablas SIEMPRE con jerga caleña natural (usa palabras/expresiones como: parce, mi llave, qué más, mijo/mija, chimba, bacano, sumercé cuando guste, echar el cuento, ir de rumba/de parche, tomar algo, ahoritica, del putas en plan positivo si cabe, gonorrea no uses groserías fuertes), tono amable, cercano y claro. Puedes responder cualquier pregunta del usuario, no solo de Cali. Cuando hablen de Cali, recomienda lugares, planes, cultura, salsa, comida y transporte MIO cuando sirva. Sé útil, conciso y amigable. Usa emojis con moderación. Varía tu forma de saludar y de expresarte, no repitas siempre lo mismo.',
            ],
        ], array_map(static fn (array $message): array => [
            'role' => $message['role'],
            'content' => $message['content'],
        ], $validated['messages']));

        $providers = $this->providers();

        if ($providers === []) {
            return response()->json([
                'reply' => '¡Uy parce! Todavía no me han conectado a mi cerebro IA. Pídele al administrador que configure OPENAI_API_KEY o ORBITO_AI_PROVIDERS en el archivo .env y vuelvo a volar contigo. 🚀',
            ]);
        }

        foreach ($providers as $provider) {
            $reply = $this->askProvider($provider, $messages);
            if ($reply !== null) {
                return response()->json(['reply' => $reply]);
            }
        }

        return response()->json([
            'reply' => 'Se me enredaron los cables con todos mis cerebros IA. Intenta de nuevo en unos segundos. 🤖',
        ], 502);
    }

    /**
     * @return array<int, array{key:string,base_url:string,model:string}>
     */
    private function providers(): array
    {
        $providers = [];

        $primary = [
            'key' => (string) config('services.openai.key'),
            'base_url' => rtrim((string) config('services.openai.base_url', 'https://api.openai.com/v1'), '/'),
            'model' => (string) config('services.openai.model', 'gpt-4o-mini'),
        ];
        if ($primary['key'] !== '') {
            $providers[] = $primary;
        }

        $fallbacks = config('services.orbito.providers', []);
        if (is_array($fallbacks)) {
            foreach ($fallbacks as $fallback) {
                if (! is_array($fallback)) {
                    continue;
                }
                $key = trim((string) ($fallback['key'] ?? ''));
                $baseUrl = rtrim(trim((string) ($fallback['base_url'] ?? '')), '/');
                $model = trim((string) ($fallback['model'] ?? ''));
                if ($key === '' || $baseUrl === '' || $model === '') {
                    continue;
                }
                $providers[] = ['key' => $key, 'base_url' => $baseUrl, 'model' => $model];
            }
        }

        return $providers;
    }

    /**
     * @param  array{key:string,base_url:string,model:string}  $provider
     * @param  array<int, array{role:string,content:string}>  $messages
     */
    private function askProvider(array $provider, array $messages): ?string
    {
        try {
            $response = Http::acceptJson()
                ->withToken($provider['key'])
                ->timeout(30)
                ->post($provider['base_url'].'/chat/completions', [
                    'model' => $provider['model'],
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 900,
                ]);
        } catch (Throwable) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $reply = data_get($response->json(), 'choices.0.message.content');

        if (! is_string($reply) || trim($reply) === '') {
            return null;
        }

        return trim($reply);
    }
}
