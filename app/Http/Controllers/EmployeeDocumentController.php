<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDocument;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('hr-view');
        
        $query = EmployeeDocument::with('employee', 'uploader');
        
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        
        if ($request->document_type) {
            $query->where('document_type', $request->document_type);
        }
        
        $documents = $query->paginate(20);
        $documentTypes = ['contract', 'id_card', 'health_insurance', 'other'];
        
        return view('hr.document.index', compact('documents', 'documentTypes'));
    }

    public function create()
    {
        $this->authorize('hr-manage');
        
        $employees = User::has('employee')->get();
        $documentTypes = ['contract', 'id_card', 'health_insurance', 'other'];
        
        return view('hr.document.create', compact('employees', 'documentTypes'));
    }

    public function store(Request $request)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'document_type' => 'required|in:contract,id_card,health_insurance,other',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'description' => 'nullable|string'
        ]);
        
        $file = $request->file('file');
        $path = $file->store('employee-documents/' . $validated['employee_id'], 'public');
        
        $document = EmployeeDocument::create([
            'employee_id' => $validated['employee_id'],
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'issue_date' => $validated['issue_date'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'description' => $validated['description'] ?? null,
            'uploaded_by' => auth()->id(),
            'uploaded_at' => now()
        ]);
        
        return redirect()->route('hr.documents.show', $document)->with('success', 'تم رفع المستند بنجاح');
    }

    public function show(EmployeeDocument $document)
    {
        $document->load('employee', 'uploader');
        
        return view('hr.document.show', compact('document'));
    }

    public function edit(EmployeeDocument $document)
    {
        $this->authorize('hr-manage');
        
        $documentTypes = ['contract', 'id_card', 'health_insurance', 'other'];
        return view('hr.document.edit', compact('document', 'documentTypes'));
    }

    public function update(Request $request, EmployeeDocument $document)
    {
        $this->authorize('hr-manage');
        
        $validated = $request->validate([
            'document_type' => 'required|in:contract,id_card,health_insurance,other',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'description' => 'nullable|string'
        ]);
        
        // Handle new file upload if provided
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'file|mimes:pdf,jpg,jpeg,png|max:5120'
            ]);
            
            // Delete old file
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }
            
            $file = $request->file('file');
            $path = $file->store('employee-documents/' . $document->employee_id, 'public');
            $validated['file_path'] = $path;
            $validated['file_name'] = $file->getClientOriginalName();
        }
        
        $document->update($validated);
        
        return redirect()->route('hr.documents.show', $document)->with('success', 'تم تحديث المستند');
    }

    public function download(EmployeeDocument $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return redirect()->back()->with('error', 'الملف غير موجود');
        }
        
        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    public function destroy(EmployeeDocument $document)
    {
        $this->authorize('hr-manage');
        
        // Delete file
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }
        
        $document->delete();
        
        return redirect()->route('hr.documents.index')->with('success', 'تم حذف المستند');
    }

    public function expiringDocuments()
    {
        $this->authorize('hr-view');
        
        $documents = EmployeeDocument::with('employee')
                                    ->where('expiry_date', '!=', null)
                                    ->whereBetween('expiry_date', [now(), now()->addDays(30)])
                                    ->orderBy('expiry_date')
                                    ->paginate(20);
        
        return view('hr.document.expiring', compact('documents'));
    }

    public function expiredDocuments()
    {
        $this->authorize('hr-view');
        
        $documents = EmployeeDocument::with('employee')
                                    ->where('expiry_date', '<', now())
                                    ->orderByDesc('expiry_date')
                                    ->paginate(20);
        
        return view('hr.document.expired', compact('documents'));
    }

    public function employeeDocuments()
    {
        $employee = auth()->user();
        
        $documents = EmployeeDocument::where('employee_id', $employee->id)
                                    ->with('uploader')
                                    ->orderByDesc('uploaded_at')
                                    ->paginate(10);
        
        return view('hr.document.employee-documents', compact('documents'));
    }
}
