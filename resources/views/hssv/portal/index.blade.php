<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng Tra Cứu Thông Tin Sinh Viên — CDYHN</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --bg-light: #f8fafc;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .portal-header {
            background: linear-gradient(135deg, #0369a1 0%, #0284c7 100%);
            color: #fff;
            padding: 30px 0;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.15);
        }
        .search-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            padding: 24px;
            margin-top: -30px;
        }
        .info-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

<header class="portal-header text-center">
    <div class="container">
        <h1 style="font-size: 22px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">
            <i class="fa-solid fa-graduation-cap me-2"></i>Trường Cao Đẳng Y Dược Hà Nội
        </h1>
        <p class="mb-0 mt-1" style="font-size: 14px; opacity: 0.9;">
            CỔNG THÔNG TIN TRA CỨU HỒ SƠ &amp; ĐIỂM RÈN LUYỆN SINH VIÊN
        </p>
    </div>
</header>

<main class="container my-4 flex-grow-1" style="max-width: 900px;">
    {{-- HỘP TÌM KIẾM --}}
    <div class="search-card mb-4">
        <h2 style="font-size: 17px; font-weight: 700; margin-bottom: 16px; color: var(--primary-dark);">
            <i class="fa-solid fa-magnifying-glass me-2"></i>Tra cứu hồ sơ cá nhân
        </h2>

        @if(session('error'))
        <div class="alert alert-danger py-2 small mb-3">
            <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('tchc-hssv.portal.lookup') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold small">Mã số sinh viên (MSSV) <span class="text-danger">*</span></label>
                    <input type="text" name="student_code" class="form-control" placeholder="VD: SV26001, YD2401..." value="{{ old('student_code', request('student_code', $student->student_code ?? '')) }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold small">Số điện thoại hoặc CCCD <span class="text-danger">*</span></label>
                    <input type="text" name="verify_info" class="form-control" placeholder="Nhập SĐT hoặc số CCCD để xác thực" value="{{ old('verify_info', request('verify_info')) }}" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">
                        Tra cứu
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if(isset($student))
    {{-- KẾT QUẢ TRA CỨU --}}
    <div class="info-card">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3 pb-3 border-bottom">
            <div>
                <span class="badge bg-primary px-2 py-1 font-monospace">{{ $student->student_code }}</span>
                <h2 style="font-size: 20px; font-weight: 800; margin: 6px 0 2px 0;">{{ $student->full_name }}</h2>
                <div class="text-muted small">
                    Khóa: <strong>{{ $student->batch?->name }}</strong> | 
                    Lớp: <strong>{{ $student->studentClass?->display_name ?? 'K26 Chung (Chưa phân lớp)' }}</strong>
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-bold" style="font-size: 13px;">
                    ● {{ $student->status_label }}
                </span>
            </div>
        </div>

        <div class="row g-3" style="font-size: 14px;">
            <div class="col-sm-6 col-md-3">
                <div class="text-muted small">Ngày sinh</div>
                <div class="fw-semibold">{{ $student->birth_date?->format('d/m/Y') ?? '—' }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted small">Giới tính</div>
                <div class="fw-semibold">{{ $student->gender_label }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted small">Chuyên ngành</div>
                <div class="fw-semibold">{{ $student->studentClass?->major_name ?? '—' }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted small">Ngày nhập học</div>
                <div class="fw-semibold">{{ $student->enrollment_date?->format('d/m/Y') ?? '—' }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Điểm rèn luyện --}}
        <div class="col-md-6">
            <div class="info-card h-100">
                <div class="section-title">
                    <i class="fa-solid fa-star text-warning me-2"></i>Điểm Rèn Luyện
                </div>
                @if($student->conductScores->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Học kỳ</th>
                                <th class="text-center">Điểm</th>
                                <th class="text-center">Xếp loại</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->conductScores as $cs)
                            <tr>
                                <td>Học kỳ {{ $cs->semester_id ?? 1 }}</td>
                                <td class="text-center fw-bold text-primary">{{ $cs->score }}</td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success">{{ $cs->grade_label }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-muted small py-3 text-center">Chưa có kết quả điểm rèn luyện</div>
                @endif
            </div>
        </div>

        {{-- Khen thưởng & Học bổng --}}
        <div class="col-md-6">
            <div class="info-card h-100">
                <div class="section-title">
                    <i class="fa-solid fa-award text-success me-2"></i>Khen Thưởng &amp; Học Bổng
                </div>
                @if($student->rewards->count() > 0)
                <ul class="list-group list-group-flush" style="font-size: 13px;">
                    @foreach($student->rewards as $rw)
                    <li class="list-group-item px-0 py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge {{ $rw->type_badge_color }}">{{ $rw->type_label }}</span>
                            <span class="text-success fw-bold">{{ $rw->amount ? number_format($rw->amount) . ' đ' : '' }}</span>
                        </div>
                        <div class="mt-1 small">{{ $rw->content ?? 'Khen thưởng theo quyết định '.$rw->decision_number }}</div>
                    </li>
                    @endforeach
                </ul>
                @else
                <div class="text-muted small py-3 text-center">Chưa có thông tin khen thưởng</div>
                @endif
            </div>
        </div>
    </div>
    @endif
</main>

<footer class="bg-white border-top py-3 text-center text-muted small mt-auto">
    <div class="container">
        © 2026 Trường Cao đẳng Y Dược Hà Nội — Phòng Quản lý Học sinh &amp; Sinh viên
    </div>
</footer>

</body>
</html>
