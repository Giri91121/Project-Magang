<?php

namespace App\Http\Controllers;

use App\Services\SigapRisetService;
use Illuminate\Http\Request;

class RisetController extends Controller
{
    public function index(Request $request, SigapRisetService $sigap)
    {
        $filters = $sigap->getFilters();
        $result = $sigap->getResearches($request->only([
            'q',
            'year',
            'type',
            'tags',
            'author',
            'stakeholder',
            'only_public',
            'has_doi',
            'sort',
            'per_page',
            'page',
        ]));

        return view('landing.riset', compact('filters', 'result'));
    }

    public function show($id, SigapRisetService $sigap)
    {
        $detail = $sigap->getResearchDetail($id);

        if (!empty($detail['not_found'])) {
            abort(404);
        }

        return view('landing.riset-detail', compact('detail'));
    }
}
