@extends('layouts.admin')

@section('title', 'PhÃ²ng ÄÃ o táº¡o â€” XÃ©t Há»c láº¡i, Thi láº¡i')
@section('page-title', 'ÄÃ o táº¡o â€” XÃ©t & ÄÄƒng kÃ½ Há»c láº¡i, Thi láº¡i')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a> / 
    <span class="text-muted">ÄÃ o táº¡o</span> / 
    <span class="text-dark fw-semibold">XÃ©t Há»c láº¡i, Thi láº¡i</span>
@endsection

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 23px;">
                <i class="fa-solid fa-graduation-cap text-primary me-2"></i>PhÃ²ng ÄÃ o Táº¡o: XÃ©t & ÄÄƒng KÃ½ Há»c Láº¡i, Thi Láº¡i
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">
                RÃ  soÃ¡t sinh viÃªn ná»£ mÃ´n / Ä‘iá»ƒm &lt; 5.0 â€¢ ÄÃ¡nh dáº¥u chá»‰ Ä‘á»‹nh mÃ´n vÃ  chuyá»ƒn sang PhÃ²ng Káº¿ toÃ¡n thu tiá»n tá»± Ä‘á»™ng
            </p>
        </div>
    </div>

    {{-- 4 Tháº» KPI --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Cáº§n xÃ©t thi láº¡i / há»c láº¡i</div>
                        <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($stats['total_failed']) }} lÆ°á»£t</div>
                    </div>
                    <div class="rounded-3 p-3 bg-danger-subtle text-danger">
                        <i class="fa-solid fa-triangle-exclamation fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">ÄÃ£ chuyá»ƒn Káº¿ toÃ¡n</div>
                        <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($stats['total_transferred']) }} lÆ°á»£t</div>
                    </div>
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="fa-solid fa-share-from-square fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Káº¿ toÃ¡n chá» thu tiá»n</div>
                        <div class="fs-4 fw-bold text-warning mt-1" style="color:#d97706 !important;">{{ number_format($stats['total_pending_accountant']) }} lÆ°á»£t</div>
                    </div>
                    <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                        <i class="fa-solid fa-clock-rotate-left fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 shadow-sm border h-100 bg-white" style="border-radius: 10px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">ÄÃ£ Ä‘Ã³ng (Äá»§ Ä‘iá»u kiá»‡n thi)</div>
                        <div class="fs-4 fw-bold text-success mt-1">{{ number_format($stats['total_paid_by_accountant']) }} lÆ°á»£t</div>
                    </div>
                    <div class="rounded-3 p-3 bg-success-subtle text-success">
                        <i class="fa-solid fa-circle-check fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Thanh chá»n KhÃ³a Ä‘Ã o táº¡o --}}
    <div class="card p-2 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="text-muted fw-bold small text-uppercase me-2"><i class="fa-solid fa-layer-group text-primary me-1"></i>Chá»n KhÃ³a Ä‘Ã o táº¡o:</span>
            <div class="btn-group btn-group-sm flex-wrap" role="group">
                @foreach($batches as $b)
                <a href="{{ route('dao-tao.retakes.index', array_merge(request()->except(['page', 'failed_page', 'transferred_page']), ['batch_id' => $b->id])) }}" 
                   class="btn {{ ($selectedBatchId == $b->id) ? 'btn-primary fw-bold shadow-sm' : 'btn-outline-secondary bg-white' }}"
                   style="{{ ($selectedBatchId == $b->id) ? 'background:#4f46e5; border-color:#4f46e5;' : '' }}">
                    <i class="fa-solid fa-bookmark me-1"></i>{{ $b->name }}
                </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Bá»™ lá»c Lá»›p & MÃ´n há»c --}}
    <div class="card p-3 shadow-sm border bg-white mb-3" style="border-radius: 10px;">
        <form method="GET" action="{{ route('dao-tao.retakes.index') }}" class="row g-2 align-items-center">
            <input type="hidden" name="batch_id" value="{{ $selectedBatchId }}">

            <div class="col-md-4">
                <label class="form-label small fw-bold text-dark mb-1">Lá»›p há»c theo ngÃ nh:</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Táº¥t cáº£ cÃ¡c Lá»›p --</option>
                    @foreach($classesByMajor as $mName => $mClasses)
                    <optgroup label="ðŸŽ“ Khá»‘i ngÃ nh {{ $mName }}">
                        @foreach($mClasses as $cl)
                        <option value="{{ $cl->id }}" {{ request('class_id') == $cl->id ? 'selected' : '' }}>{{ $cl->name }} ({{ $cl->code }})</option>
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold text-dark mb-1">MÃ´n há»c / Há»c pháº§n:</label>
                <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Táº¥t cáº£ cÃ¡c MÃ´n há»c --</option>
                    @foreach($subjects as $sub)
                    <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }} ({{ $sub->code }}) â€” {{ $sub->credits }} TC</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-dark mb-1">TÃ¬m kiáº¿m sinh viÃªn:</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="MSSV, há» tÃªn, SÄT..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary" style="background:#0284c7; border:none;"><i class="fa-solid fa-filter"></i></button>
                </div>
            </div>

            <div class="col-md-1 d-flex align-items-end" style="margin-top: 24px;">
                @if(request()->hasAny(['class_id', 'subject_id', 'search']))
                <a href="{{ route('dao-tao.retakes.index', ['batch_id' => $selectedBatchId]) }}" class="btn btn-outline-secondary btn-sm w-100" title="XÃ³a lá»c">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- TAB ÄIá»€U HÆ¯á»šNG CHÃNH --}}
    <ul class="nav nav-tabs mb-3" id="retakeTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold text-dark" id="failed-tab" data-bs-toggle="tab" data-bs-target="#failed-pane" type="button" role="tab">
                <i class="fa-solid fa-triangle-exclamation text-danger me-1.5"></i>
                1. Sinh viÃªn Cáº§n XÃ©t Thi Láº¡i / Há»c Láº¡i 
                <span class="badge bg-danger ms-1.5">{{ $failedGrades->total() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold text-dark" id="transferred-tab" data-bs-toggle="tab" data-bs-target="#transferred-pane" type="button" role="tab">
                <i class="fa-solid fa-share-from-square text-primary me-1.5"></i>
                2. Danh sÃ¡ch ÄÃƒ CHUYá»‚N Sang Káº¿ ToÃ¡n Thu Tiá»n
                <span class="badge bg-primary ms-1.5">{{ $transferredFees->total() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="retakeTabsContent">
        {{-- TAB 1: DANH SÃCH Cáº¦N XÃ‰T & CHUYá»‚N SANG Káº¾ TOÃN --}}
        <div class="tab-pane fade show active" id="failed-pane" role="tabpanel">
            {{-- Form chuyá»ƒn hÃ ng loáº¡t --}}
            <form method="POST" action="{{ route('dao-tao.retakes.batch-transfer') }}" id="batchTransferForm">
                @csrf
                <div class="card p-2.5 bg-light border shadow-sm mb-3" style="border-radius: 8px;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-bold small text-dark"><i class="fa-solid fa-bolt text-warning me-1"></i>Thao tÃ¡c hÃ ng loáº¡t:</span>
                            
                            <select name="type" class="form-select form-select-sm" style="width: 160px;" required>
                                <option value="thi_lai">ðŸ“ ÄÄƒng kÃ½ Thi láº¡i</option>
                                <option value="hoc_lai">ðŸ“š ÄÄƒng kÃ½ Há»c láº¡i</option>
                                <option value="cai_thien">ðŸ“ˆ Há»c cáº£i thiá»‡n</option>
                            </select>

                            <input type="text" name="session_name" class="form-control form-control-sm" style="width: 220px;" value="Äá»£t 1 - Há»c ká»³ I 2026-2027" placeholder="TÃªn Ä‘á»£t thi..." required>
                            
                            <div class="input-group input-group-sm" style="width: 170px;">
                                <input type="number" name="unit_price" class="form-control" value="200000" step="10000" required>
                                <span class="input-group-text bg-white">Ä‘/lÆ°á»£t</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" onclick="return confirmBatchTransfer()">
                            <i class="fa-solid fa-share-from-square me-1.5"></i> Chuyá»ƒn cÃ¡c SV Ä‘Ã£ chá»n sang Káº¿ toÃ¡n
                        </button>
                    </div>
                </div>

                <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px; overflow: hidden;">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                            <thead style="background: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                <tr>
                                    <th class="text-center py-3" style="width: 40px;">
                                        <input type="checkbox" id="selectAllGrades" class="form-check-input" onclick="toggleSelectAll(this)">
                                    </th>
                                    <th class="py-3" style="min-width: 120px;">MSSV</th>
                                    <th class="py-3" style="min-width: 180px;">Há» vÃ  tÃªn Sinh viÃªn</th>
                                    <th class="py-3" style="min-width: 160px;">Lá»›p há»c</th>
                                    <th class="py-3" style="min-width: 200px;">MÃ´n há»c khÃ´ng Ä‘áº¡t</th>
                                    <th class="text-center py-3" style="min-width: 80px;">Äiá»ƒm CK</th>
                                    <th class="text-center py-3" style="min-width: 80px;">Äiá»ƒm TB</th>
                                    <th class="text-center py-3" style="min-width: 100px;">Káº¿t quáº£</th>
                                    <th class="text-center py-3" style="min-width: 170px; background: #f1f5f9;">
                                        <span class="fw-bold text-dark">CHUYá»‚N Káº¾ TOÃN</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($failedGrades as $g)
                                @php
                                    $st = $g->student;
                                    $subj = $g->classSubject?->subject;
                                    $stClass = $st ? $st->studentClass : null;
                                @endphp
                                <tr>
                                    <td class="text-center py-3">
                                        <input type="checkbox" name="grade_ids[]" value="{{ $g->id }}" class="form-check-input grade-checkbox">
                                    </td>

                                    <td class="py-3">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold">
                                            {{ $st ? $st->student_code : 'â€”' }}
                                        </span>
                                    </td>

                                    <td class="py-3">
                                        <div class="fw-bold text-dark">{{ $st ? $st->full_name : 'â€”' }}</div>
                                        <small class="text-muted"><i class="fa-solid fa-phone me-1 small"></i>{{ $st ? $st->phone : '' }}</small>
                                    </td>

                                    <td class="py-3">
                                        {{ $stClass ? $stClass->name : 'K26 Chung' }}
                                    </td>

                                    <td class="py-3">
                                        <div class="fw-bold text-dark">{{ $subj ? $subj->name : 'MÃ´n há»c' }}</div>
                                        <small class="text-muted">MÃ£ mÃ´n: <code>{{ $subj ? $subj->code : '' }}</code> â€¢ {{ $subj ? $subj->credits : 0 }} TC</small>
                                    </td>

                                    <td class="text-center py-3 fw-bold text-dark">
                                        {{ $g->final_score !== null ? number_format($g->final_score, 1) : 'â€”' }}
                                    </td>

                                    <td class="text-center py-3 fw-bold text-danger fs-6">
                                        {{ $g->average_score !== null ? number_format($g->average_score, 1) : 'â€”' }}
                                    </td>

                                    <td class="text-center py-3">
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-bold">
                                            KhÃ´ng Ä‘áº¡t
                                        </span>
                                    </td>

                                    <td class="text-center py-3" style="background: #f8fafc;">
                                        <button type="button" class="btn btn-sm btn-outline-danger fw-bold px-2.5 py-1.5 shadow-sm bg-white" 
                                                data-bs-toggle="modal" data-bs-target="#transferModal{{ $g->id }}">
                                            <i class="fa-solid fa-share-from-square me-1"></i> Chuyá»ƒn thu tiá»n
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-circle-check fa-3x text-success mb-3 d-block opacity-50"></i>
                                        <h6 class="fw-bold text-success">KhÃ´ng cÃ³ sinh viÃªn nÃ o ná»£ mÃ´n hoáº·c cáº§n xÃ©t láº¡i</h6>
                                        <p class="small text-muted mb-0">Táº¥t cáº£ sinh viÃªn Ä‘Ã£ Ä‘áº¡t Ä‘iá»ƒm hoáº·c dá»¯ liá»‡u Ä‘ang lá»c khÃ´ng cÃ³ Ä‘iá»ƒm &lt; 5.0</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($failedGrades->hasPages())
                    <div class="card-footer bg-white py-3 border-top">
                        {{ $failedGrades->links('pagination::bootstrap-5') }}
                    </div>
                    @endif
                </div>
            </form>

            {{-- Modal Chuyá»ƒn RiÃªng Tá»«ng Sinh ViÃªn --}}
            @foreach($failedGrades as $g)
            @php
                $st = $g->student;
                $subj = $g->classSubject?->subject;
            @endphp
            @if($st && $subj)
            <div class="modal fade text-start" id="transferModal{{ $g->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('dao-tao.retakes.transfer') }}">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $st->id }}">
                            <input type="hidden" name="subject_name" value="{{ $subj->name }}">
                            <input type="hidden" name="subject_code" value="{{ $subj->code }}">
                            <input type="hidden" name="semester_number" value="{{ $g->classSubject?->semester?->semester_number ?: 1 }}">

                            <div class="modal-header">
                                <h6 class="modal-title fw-bold text-dark">
                                    <i class="fa-solid fa-share-from-square text-primary me-2"></i>Chuyá»ƒn Káº¿ ToÃ¡n Thu Tiá»n: {{ $st->full_name }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-light border p-2.5 mb-3 small">
                                    <div>Sinh viÃªn: <strong>{{ $st->full_name }}</strong> (MSSV: <code>{{ $st->student_code }}</code>)</div>
                                    <div>MÃ´n há»c khÃ´ng Ä‘áº¡t: <strong class="text-danger">{{ $subj->name }}</strong> (Äiá»ƒm TB: <strong>{{ $g->average_score }}</strong>)</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Chá»‰ Ä‘á»‹nh hÃ¬nh thá»©c: <span class="text-danger">*</span></label>
                                    <select name="type" class="form-select form-select-sm" id="modalType{{ $g->id }}" onchange="updateModalPrice({{ $g->id }}, {{ $subj->credits }})" required>
                                        <option value="thi_lai">ðŸ“ Chá»‰ Ä‘á»‹nh THI Láº I mÃ´n nÃ y</option>
                                        <option value="hoc_lai">ðŸ“š Chá»‰ Ä‘á»‹nh Há»ŒC Láº I mÃ´n nÃ y</option>
                                        <option value="cai_thien">ðŸ“ˆ ÄÄƒng kÃ½ Há»ŒC Cáº¢I THIá»†N</option>
                                    </select>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Sá»‘ tÃ­n chá»‰:</label>
                                        <input type="number" name="credits" id="modalCredits{{ $g->id }}" class="form-control form-control-sm" value="1" min="1" max="10" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">ÄÆ¡n giÃ¡ Ä‘á»‹nh má»©c (VNÄ):</label>
                                        <input type="number" name="unit_price" id="modalPrice{{ $g->id }}" class="form-control form-control-sm" value="200000" step="10000" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">TÃªn Ä‘á»£t thi / Äá»£t há»c láº¡i:</label>
                                    <input type="text" name="session_name" class="form-control form-control-sm" value="Äá»£t 1 - Há»c ká»³ I 2026-2027" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label small fw-bold">Ghi chÃº cho Káº¿ toÃ¡n:</label>
                                    <input type="text" name="note" class="form-control form-control-sm" placeholder="VÃ­ dá»¥: Sinh viÃªn thi láº¡i láº§n 2...">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Há»§y</button>
                                <button type="submit" class="btn btn-primary btn-sm fw-bold">
                                    <i class="fa-solid fa-paper-plane me-1"></i> XÃ¡c nháº­n chuyá»ƒn sang Káº¿ toÃ¡n
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>

        {{-- TAB 2: DANH SÃCH ÄÃƒ CHUYá»‚N SANG Káº¾ TOÃN --}}
        <div class="tab-pane fade" id="transferred-pane" role="tabpanel">
            <div class="card shadow-sm border bg-white mb-4" style="border-radius: 10px; overflow: hidden;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                        <thead style="background: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                            <tr>
                                <th class="text-center py-3" style="width: 50px;">STT</th>
                                <th class="py-3" style="min-width: 140px;">MÃ£ phiáº¿u chá» thu</th>
                                <th class="py-3" style="min-width: 180px;">Sinh viÃªn / MSSV</th>
                                <th class="py-3" style="min-width: 150px;">Lá»›p há»c</th>
                                <th class="text-center py-3" style="min-width: 110px;">Loáº¡i thu</th>
                                <th class="py-3" style="min-width: 200px;">MÃ´n há»c chá»‰ Ä‘á»‹nh</th>
                                <th class="text-end py-3" style="min-width: 120px;">Äá»‹nh má»©c tiá»n</th>
                                <th class="text-center py-3" style="min-width: 160px;">Tráº¡ng thÃ¡i Káº¿ toÃ¡n</th>
                                <th class="text-center py-3" style="min-width: 160px; background: #f1f5f9;">
                                    ÄIá»€U KIá»†N Dá»° THI
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($transferredFees as $tf)
                            @php
                                $st = $tf->student;
                                $stClass = $st ? $st->studentClass : null;
                            @endphp
                            <tr>
                                <td class="text-center text-muted fw-semibold py-3">
                                    {{ $loop->iteration + ($transferredFees->currentPage()-1)*$transferredFees->perPage() }}
                                </td>

                                <td class="py-3">
                                    <span class="badge bg-light text-dark border px-2 py-1 fw-bold" style="font-family: monospace;">
                                        {{ $tf->receipt_number }}
                                    </span>
                                    <div class="small text-muted" style="font-size: 11px;">Chuyá»ƒn: {{ $tf->created_at->format('d/m/Y H:i') }}</div>
                                </td>

                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $st ? $st->full_name : 'â€”' }}</div>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-1.5 py-0.5" style="font-size: 11px;">
                                        {{ $st ? $st->student_code : 'â€”' }}
                                    </span>
                                </td>

                                <td class="py-3">
                                    {{ $stClass ? $stClass->name : 'K26 Chung' }}
                                </td>

                                <td class="text-center py-3">
                                    <span class="badge {{ $tf->type_badge_color }} px-2 py-1 fw-bold">
                                        {{ $tf->type_label }}
                                    </span>
                                </td>

                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $tf->subject_name }}</div>
                                    <small class="text-muted">{{ $tf->credits }} TÃ­n chá»‰ â€¢ Äá»£t: {{ $tf->session_name }}</small>
                                </td>

                                <td class="text-end py-3 fw-bold text-dark">
                                    {{ number_format($tf->total_amount) }} Ä‘
                                </td>

                                <td class="text-center py-3">
                                    @if($tf->status === 'da_thu')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold">
                                            <i class="fa-solid fa-circle-check me-1"></i>ÄÃƒ THU TIá»€N
                                        </span>
                                    @elseif($tf->status === 'chua_thu')
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2.5 py-1.5 fw-bold">
                                            <i class="fa-regular fa-clock me-1 text-warning-emphasis"></i>CHá»œ THU TIá»€N
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-bold">
                                            ÄÃ£ há»§y
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center py-3" style="background: #f8fafc;">
                                    @if($tf->status === 'da_thu')
                                        <span class="badge bg-success text-white px-2.5 py-1.5 fw-bold" style="font-size: 11.5px;">
                                            <i class="fa-solid fa-id-card-clip me-1"></i> Äá»¦ ÄIá»€U KIá»†N THI
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-muted border px-2 py-1" style="font-size: 11.5px;">
                                            <i class="fa-solid fa-ban me-1"></i> ChÆ°a ná»™p lá»‡ phÃ­
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-inbox fa-3x text-muted mb-3 d-block opacity-50"></i>
                                    <h6 class="fw-bold">ChÆ°a cÃ³ lÆ°á»£t thi láº¡i/há»c láº¡i nÃ o Ä‘Æ°á»£c chuyá»ƒn sang Káº¿ toÃ¡n</h6>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($transferredFees->hasPages())
                <div class="card-footer bg-white py-3 border-top">
                    {{ $transferredFees->links('pagination::bootstrap-5') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.grade-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
    }

    function confirmBatchTransfer() {
        const checked = document.querySelectorAll('.grade-checkbox:checked');
        if (checked.length === 0) {
            alert('Vui lÃ²ng tÃ­ch chá»n Ã­t nháº¥t 1 sinh viÃªn Ä‘á»ƒ chuyá»ƒn sang Káº¿ toÃ¡n!');
            return false;
        }
        return confirm('Báº¡n cÃ³ cháº¯c cháº¯n muá»‘n chuyá»ƒn ' + checked.length + ' sinh viÃªn Ä‘Ã£ chá»n sang PhÃ²ng Káº¿ toÃ¡n Ä‘á»ƒ thu tiá»n?');
    }

    function updateModalPrice(id, defaultCredits) {
        const typeSelect = document.getElementById('modalType' + id);
        const creditsInput = document.getElementById('modalCredits' + id);
        const priceInput = document.getElementById('modalPrice' + id);

        if (typeSelect.value === 'thi_lai') {
            creditsInput.value = 1;
            priceInput.value = 200000;
        } else {
            creditsInput.value = defaultCredits || 3;
            priceInput.value = 350000;
        }
    }
</script>
@endsection

