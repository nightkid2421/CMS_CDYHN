<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Catalog;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * CORE-07: Danh sách danh mục dùng chung
     */
    public function index(Request $request)
    {
        $type = $request->input('type', 'ethnicity');
        $search = $request->input('search');

        $query = Catalog::ofType($type)->roots()->with('children')->orderBy('sort_order')->orderBy('name');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $catalogs = $query->paginate(30)->withQueryString();
        $types = Catalog::allTypes();
        $currentType = $type;

        return view('admin.catalogs.index', compact('catalogs', 'types', 'currentType', 'search'));
    }

    /**
     * Form tạo mới
     */
    public function create(Request $request)
    {
        $type = $request->input('type', 'ethnicity');
        $parents = Catalog::ofType($type)->active()->roots()->orderBy('sort_order')->get();
        return view('admin.catalogs.create', compact('type', 'parents'));
    }

    /**
     * Lưu danh mục mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'        => 'required|string|max:50',
            'code'        => 'required|string|max:50',
            'name'        => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'parent_id'   => 'nullable|exists:catalogs,id',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'boolean',
            'metadata'    => 'nullable|array',
        ], [
            'code.required' => 'Mã là bắt buộc',
            'name.required' => 'Tên là bắt buộc',
        ]);

        // Kiểm tra trùng code trong cùng type
        $exists = Catalog::where('type', $validated['type'])
            ->where('code', $validated['code'])
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', "Mã \"{$validated['code']}\" đã tồn tại trong nhóm này.");
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $catalog = Catalog::create($validated);

        AuditLog::log('create', 'CORE', [
            'description' => "Tạo danh mục: {$catalog->name} ({$catalog->type})",
            'entity_type' => Catalog::class,
            'entity_id'   => $catalog->id,
            'new_values'  => $catalog->only(['type', 'code', 'name']),
        ]);

        return redirect()->route('admin.catalogs.index', ['type' => $catalog->type])
            ->with('success', "Tạo danh mục \"{$catalog->name}\" thành công!");
    }

    /**
     * Form sửa
     */
    public function edit(Catalog $catalog)
    {
        $parents = Catalog::ofType($catalog->type)
            ->active()->roots()
            ->where('id', '!=', $catalog->id)
            ->orderBy('sort_order')
            ->get();
        return view('admin.catalogs.edit', compact('catalog', 'parents'));
    }

    /**
     * Cập nhật danh mục
     */
    public function update(Request $request, Catalog $catalog)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'parent_id'   => 'nullable|exists:catalogs,id',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'boolean',
            'metadata'    => 'nullable|array',
        ]);

        $oldValues = $catalog->only(['name', 'description', 'is_active', 'sort_order']);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $catalog->update($validated);

        AuditLog::log('update', 'CORE', [
            'description' => "Cập nhật danh mục: {$catalog->name} ({$catalog->type})",
            'entity_type' => Catalog::class,
            'entity_id'   => $catalog->id,
            'old_values'  => $oldValues,
            'new_values'  => $catalog->only(['name', 'description', 'is_active', 'sort_order']),
        ]);

        return redirect()->route('admin.catalogs.index', ['type' => $catalog->type])
            ->with('success', "Cập nhật danh mục \"{$catalog->name}\" thành công!");
    }

    /**
     * Xóa mềm (không xóa cứng khi đã phát sinh dữ liệu)
     */
    public function destroy(Catalog $catalog)
    {
        if (!$catalog->canDelete()) {
            return back()->with('error', 'Không thể xóa danh mục này vì có dữ liệu con hoặc đã phát sinh dữ liệu.');
        }

        $catalog->update(['is_active' => false]);
        $catalog->delete();

        AuditLog::log('delete', 'CORE', [
            'description' => "Xóa danh mục: {$catalog->name} ({$catalog->type})",
            'entity_type' => Catalog::class,
            'entity_id'   => $catalog->id,
        ]);

        return redirect()->route('admin.catalogs.index', ['type' => $catalog->type])
            ->with('success', "Đã xóa danh mục \"{$catalog->name}\".");
    }

    public function show(Catalog $catalog)
    {
        return redirect()->route('admin.catalogs.edit', $catalog);
    }
}
