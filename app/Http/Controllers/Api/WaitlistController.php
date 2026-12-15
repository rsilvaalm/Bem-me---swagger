<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WaitlistCountRequest;
use App\Http\Requests\WaitlistIndexRequest;
use App\Http\Resources\WaitlistEntryResource;
use App\Models\WaitlistEntry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Carbon;

/**
 * @tags Lista de espera
 */
class WaitlistController extends Controller
{
    /**
     * Listar inscrições
     *
     * Inscrições na lista de espera do app, da mais recente para a mais antiga, paginadas. O período (`from`, `to`)
     * filtra pela data de entrada na lista, no horário de Brasília; os dois limites entram. Só envie mensagens a quem
     * tem `marketing_consent` verdadeiro.
     *
     * Exige a permissão `waitlist.read`.
     */
    public function index(WaitlistIndexRequest $request): AnonymousResourceCollection
    {
        $entries = $this->inPeriod($request)
            ->when($request->filled('consent'), fn ($q) => $q->where('marketing_consent', $request->boolean('consent')))
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate((int) $request->input('per_page', 50))
            ->withQueryString();

        return WaitlistEntryResource::collection($entries);
    }

    /**
     * Quantidade de inscritos
     *
     * Quantas pessoas entraram na lista de espera no período (`from`, `to`, horário de Brasília, os dois limites
     * entram; sem período, desde o início), e quantas delas autorizaram receber mensagens.
     *
     * Exige a permissão `waitlist.read`.
     *
     * @response array{from: string|null, to: string|null, total: int, with_consent: int, without_consent: int}
     */
    public function count(WaitlistCountRequest $request): JsonResponse
    {
        $total = $this->inPeriod($request)->count();
        $withConsent = $this->inPeriod($request)->where('marketing_consent', true)->count();

        return response()->json([
            'from' => $request->input('from'),
            'to' => $request->input('to'),
            'total' => $total,
            'with_consent' => $withConsent,
            'without_consent' => $total - $withConsent,
        ]);
    }

    /** Período pela data de entrada, em dias inteiros no horário de Brasília (no banco, UTC). */
    private function inPeriod(Request $request): Builder
    {
        $tz = config('partners.timezone');

        return WaitlistEntry::query()
            ->when($request->filled('from'), fn ($q) => $q->where('created_at', '>=', Carbon::parse($request->input('from'), $tz)->startOfDay()->utc()))
            ->when($request->filled('to'), fn ($q) => $q->where('created_at', '<=', Carbon::parse($request->input('to'), $tz)->endOfDay()->utc()));
    }
}
