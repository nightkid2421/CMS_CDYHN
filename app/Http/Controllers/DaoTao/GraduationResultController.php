<?php

namespace App\Http\Controllers\DaoTao;

use App\Http\Controllers\Controller;
use App\Models\GraduationResult;
use App\Models\GraduationBatch;
use Illuminate\Http\Request;

class GraduationResultController extends Controller
{
    public function index(Request $request)
    {
        $query = GraduationResult::with(['student', 'graduationBatch']);

        if ($request->filled('batch_id')) {
            $query->where('graduation_batch_id', $request->batch_id);
        }

        if ($request->filled('eligible')) {
            $query->where('is_eligible', $request->eligible === '1');
        }

        $results = $query->orderByDesc('gpa')->paginate(20)->withQueryString();
        $batches = GraduationBatch::orderByDesc('created_at')->get();

        return view('dao-tao.graduation.results.index', compact('results', 'batches'));
    }

    public function show(GraduationResult $graduationResult)
    {
        $graduationResult->load(['student', 'graduationBatch', 'diploma']);
        return view('dao-tao.graduation.results.show', compact('graduationResult'));
    }
}
