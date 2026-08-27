<?php
namespace App\Http\Controllers\TchcHssv;
use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentDocument;
use App\Models\Catalog;
use Illuminate\Http\Request;

class StudentDocumentController extends Controller
{
    public function checklist(Student $student)
    {
        $student->load('documents');
        $docTypes = Catalog::where('type', 'document_type')->active()->ordered()->get();
        return view('tchc-hssv.hssv.documents.checklist', compact('student', 'docTypes'));
    }

    public function updateChecklist(Request $request, Student $student)
    {
        $items = $request->input('documents', []);
        foreach ($items as $item) {
            StudentDocument::updateOrCreate(
                ['student_id' => $student->id, 'document_name' => $item['document_name']],
                [
                    'required' => !empty($item['required']),
                    'submitted' => !empty($item['submitted']),
                    'submitted_date' => !empty($item['submitted']) ? now() : null,
                    'note' => $item['note'] ?? null,
                ]
            );
        }
        return redirect()->route('tchc-hssv.hssv.students.show', $student)->with('success', 'Cập nhật hồ sơ nhập học thành công!');
    }
}
