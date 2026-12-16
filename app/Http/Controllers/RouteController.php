<?php

namespace App\Http\Controllers;

use App\Http\Requests\Route\StoreRouteRequest;
use App\Http\Requests\Route\UpdateRouteRequest;
use App\Models\City;
use App\Models\Route as BusRoute;
use App\Services\Route\CreateRouteService;
use App\Services\Route\DeleteRouteService;
use App\Services\Route\GetRouteListService;
use App\Services\Route\UpdateRouteService;

class RouteController extends Controller
{
    public function index(GetRouteListService $service)
    {
        $routes = $service->execute();

        return view('routes.index', compact('routes'));
    }

    public function create()
    {
        $cities = City::orderBy('name')->get();

        return view('routes.create', compact('cities'));
    }

    public function store(
        StoreRouteRequest $request,
        CreateRouteService $service
    ) {
        $service->execute($request->validated());

        return redirect()
            ->route('routes.index')
            ->with('success', __('messages.route.created'));
    }

    public function edit(BusRoute $route)
    {
        $cities = City::orderBy('name')->get();

        return view('routes.edit', compact('route', 'cities'));
    }

    public function update(
        UpdateRouteRequest $request,
        BusRoute $route,
        UpdateRouteService $service
    ) {
        $service->execute($route, $request->validated());

        return redirect()
            ->route('routes.index')
            ->with('success', __('messages.route.updated'));
    }

    public function destroy(BusRoute $route, DeleteRouteService $service)
    {
        if (!$service->execute($route)) {
            return redirect()
                ->route('routes.index')
                ->with('error', __('messages.route.delete_failed'));
        }

        return redirect()
            ->route('routes.index')
            ->with('success', __('messages.route.deleted'));
    }
}
