{{-- Recursive tree node for organization --}}
@php $indent = $level * 28; @endphp
<div class="org-tree-node" style="margin-left:{{ $indent }}px;padding:12px 16px;border-left:3px solid {{ $level === 0 ? 'var(--primary)' : 'var(--border)' }};margin-bottom:8px;background:var(--glass-bg,rgba(255,255,255,0.6));border-radius:8px;transition:all 0.2s;">
    <div class="d-flex justify-between align-center">
        <div class="d-flex align-center gap-3">
            <div style="width:40px;height:40px;border-radius:10px;background:var(--primary-light,#e8e4f5);display:flex;align-items:center;justify-content:center;font-size:16px;">
                @switch($org->type)
                    @case('truong') 🏫 @break
                    @case('khoa') 🎓 @break
                    @case('phong') 🏢 @break
                    @case('bo_mon') 📚 @break
                    @case('to_bo_mon') 📁 @break
                    @case('trung_tam') 🔬 @break
                    @default 📂
                @endswitch
            </div>
            <div>
                <div style="font-weight:600;font-size:15px;color:var(--text-primary);">
                    {{ $org->name }}
                    <span style="font-size:12px;color:var(--text-muted);font-weight:400;margin-left:6px;">
                        {{ $org->code }} · {{ $org->type_label }}
                    </span>
                </div>
                <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">
                    @if($org->head)
                        <i class="fa-solid fa-user-tie" style="margin-right:4px;"></i>{{ $org->head->full_name }}
                    @endif
                    <span style="margin-left:8px;">
                        <i class="fa-solid fa-users" style="margin-right:4px;"></i>
                        {{ $org->staff->count() }} người
                    </span>
                    @if($org->phone)
                        <span style="margin-left:8px;">
                            <i class="fa-solid fa-phone" style="margin-right:4px;"></i>{{ $org->phone }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tchc-hssv.tchc.organizations.show', $org) }}" class="btn btn-sm btn-info" title="Xem">
                <i class="fa-solid fa-eye"></i>
            </a>
            <a href="{{ route('tchc-hssv.tchc.organizations.edit', $org) }}" class="btn btn-sm btn-primary" title="Sửa">
                <i class="fa-solid fa-pen"></i>
            </a>
            @if($org->children->isEmpty() && $org->staff->isEmpty())
            <form method="POST" action="{{ route('tchc-hssv.tchc.organizations.destroy', $org) }}"
                  style="display:inline;" onsubmit="return confirm('Xóa đơn vị {{ $org->name }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </form>
            @endif
        </div>
    </div>
</div>

{{-- Render children recursively --}}
@if($org->children->isNotEmpty())
    @foreach($org->children as $child)
        @include('tchc-hssv.to-chuc.organizations._tree_node', ['org' => $child, 'level' => $level + 1])
    @endforeach
@endif
