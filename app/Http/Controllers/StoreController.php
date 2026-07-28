<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\Company;
use App\Http\Requests\StoreCreateRequest;
use App\Http\Requests\StoreUpdateRequest;
use App\Services\StoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Psy\Util\Json;


class StoreController extends Controller
{
    public function __construct(private StoreService $storeService) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            $stores = Store::with(['company'])->paginate(20);
            $companies = Company::all();
        } else {
            $stores = Store::where('company_id', $user->company_id)->with(['company'])->paginate(20);
            $companies = Company::where('id', $user->company_id)->get();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'stores' => $stores->items(),
                'companies' => $companies,
            ],
        ]);
    }
    public function add(StoreCreateRequest $request): JsonResponse
    {
        $store = $this->storeService->add($request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'store' => $store,
            ],
        ], 201);
    }


    public function update(StoreUpdateRequest $request, Store $store)
    {

        $updated = $this->storeService->update($store, $request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'store' => $updated,
            ],
        ]);
    }

    public function destroy(Store $store)
    {
        $deleted = $this->storeService->delete($store);

        return response()->json([
            'success' => true,
            'data' => [
                'deleted' => $deleted,
            ],
        ]);
    }


    public function filter(Request $request): JsonResponse
    {
        $res = $this->storeService->filter($request);

        return response()->json($res);
    }
}
