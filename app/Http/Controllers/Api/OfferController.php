<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OfferRequest;
use App\Models\Offer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * API REST dla ofert pracy: /api/offers
 */
class OfferController extends Controller
{
    /**
     * GET /api/offers – lista ofert (10 na stronę).
     * Opcjonalne parametry: ?q=fraza &city=Kraków &category=Biotechnolog &page=2
     */
    public function index(Request $request): JsonResponse
    {
        $offers = Offer::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $phrase = '%'.$request->input('q').'%';
                $query->where(fn ($q) => $q->where('title', 'like', $phrase)
                    ->orWhere('company', 'like', $phrase));
            })
            ->when($request->filled('city'), fn ($query) => $query->where('city', $request->input('city')))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->input('category')))
            ->orderByDesc('id') // najnowsze na górze
            ->paginate(10)
            ->withQueryString();

        return response()->json($offers); // 200
    }

    /** POST /api/offers – dodanie oferty. */
    public function store(OfferRequest $request): JsonResponse
    {
        $offer = Offer::create($request->validated());

        return response()->json($offer, 201); // 201 Created
    }

    /** GET /api/offers/{id} – jedna oferta (404, gdy nie istnieje). */
    public function show(Offer $offer): JsonResponse
    {
        return response()->json($offer);
    }

    /** PUT /api/offers/{id} – edycja oferty. */
    public function update(OfferRequest $request, Offer $offer): JsonResponse
    {
        $offer->update($request->validated());

        return response()->json($offer);
    }

    /** DELETE /api/offers/{id} – usunięcie oferty. */
    public function destroy(Offer $offer): Response
    {
        $offer->delete();

        return response()->noContent(); // 204 No Content
    }
}
