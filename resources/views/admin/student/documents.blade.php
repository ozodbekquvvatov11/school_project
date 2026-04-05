@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">📂 Student Documents</h2>
            <p class="text-sm text-gray-500">Upload certificates, ID proofs, and records.</p>
        </div>
        @if(auth()->check() && in_array(auth()->user()->role_id, [1, 2]))
            <button onclick="openModal('docModal')" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-black shadow">
                + Upload Document
            </button>
        @endif
    </div>

    <div class="bg-white p-4 rounded shadow mb-6">
        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Select Student</label>
        <select id="studentSelect" onchange="loadDocuments(this.value)" class="w-full border p-2 rounded bg-gray-50">
            <option value="">Loading students...</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="doc-grid">
        </div>
</div>

<div id="docModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg w-96 shadow-xl">
        <h3 class="font-bold text-lg mb-4">Upload File</h3>
        <form id="docForm">
            <input type="hidden" name="student_id" id="form-student-id">
            
            <div class="mb-3">
                <label class="block text-sm font-bold text-gray-600 mb-1">Document Title</label>
                <input type="text" name="title" placeholder="e.g. Birth Certificate" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-bold text-gray-600 mb-1">File</label>
                <input type="file" name="file" class="w-full border p-2 rounded text-sm" required>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeModal('docModal')" class="text-gray-500">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Upload</button>
            </div>
        </form>
    </div>
</div>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const preSelectedId = urlParams.get('student_id');

    axios.get('/api/students?limit=100').then(res => {
        const sel = document.getElementById('studentSelect');
        sel.innerHTML = '<option value="">-- Select Student --</option>';
        
        res.data.data.forEach(s => {
            const selected = s.id == preSelectedId ? 'selected' : '';
            const fullName = s.user?.full_name || s.full_name || 'Unknown';
            const admissionNo = s.admission_number || '';
            sel.innerHTML += `<option value="${s.id}" ${selected}>${escapeHtml(fullName)} (${escapeHtml(admissionNo)})</option>`;
        });

        if (preSelectedId) loadDocuments(preSelectedId);
    });

    function loadDocuments(studentId) {
        if (!studentId) return;
        document.getElementById('form-student-id').value = studentId;

        window.history.pushState({}, '', `?student_id=${studentId}`);

        axios.get(`/api/student-documents?student_id=${studentId}`).then(res => {
            const grid = document.getElementById('doc-grid');
            grid.innerHTML = '';

            if (res.data.data.length === 0) {
                grid.innerHTML = `<div class="col-span-3 text-center text-gray-400 py-10">No documents found for this student.</div>`;
                return;
            }

            res.data.data.forEach(doc => {
                grid.innerHTML += `
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between group">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-50 text-blue-600 rounded-lg mr-3">
                                <i class="fas fa-file-alt fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm">${escapeHtml(doc.title)}</h4>
                                <p class="text-xs text-gray-500">${escapeHtml(doc.file_size || 'Unknown Size')}</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="${doc.download_url}" target="_blank" class="text-gray-400 hover:text-blue-600"><i class="fas fa-download"></i></a>
                            @if(auth()->check() && auth()->user()->role_id == 1)
                                <button onclick="deleteDoc(${doc.id})" class="text-gray-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                            @endif
                        </div>
                    </div>
                `;
            });
        });
    }

    @if(auth()->check() && in_array(auth()->user()->role_id, [1, 2]))
    document.getElementById('docForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const studentId = document.getElementById('form-student-id').value;
        if (!studentId) return alert("Please select a student first.");

        const formData = new FormData(this);
        
        axios.post('/api/student-documents', formData)
            .then(() => { 
                closeModal('docModal'); 
                loadDocuments(studentId); 
                this.reset(); 
            })
            .catch(err => alert(err.response?.data?.message || 'Error uploading document'));
    });
    @endif

    function deleteDoc(id) {
        if (confirm('Delete file?')) {
            const studentId = document.getElementById('studentSelect').value;
            axios.delete(`/api/student-documents/${id}`).then(() => loadDocuments(studentId));
        }
    }

    function openModal(id) { 
        document.getElementById(id).classList.remove('hidden'); 
    }
    
    function closeModal(id) { 
        document.getElementById(id).classList.add('hidden'); 
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
@endsection