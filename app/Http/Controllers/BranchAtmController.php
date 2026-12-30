<?php

namespace App\Http\Controllers;

use App\Models\BranchAtm;
use Illuminate\Http\Request;

class BranchAtmController extends Controller
{
    public function index(Request $request)
    {
        $query = BranchAtm::query()
            ->where('status', 'active');

        if ($request->filled('type') && in_array($request->type, ['branch', 'atm'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $locations = $query
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $branchCount = BranchAtm::where('status', 'active')
            ->where('type', 'branch')
            ->count();

        $atmCount = BranchAtm::where('status', 'active')
            ->where('type', 'atm')
            ->count();

        return view('branch-atm-map.index', compact(
            'locations',
            'branchCount',
            'atmCount'
        ));
    }
}
