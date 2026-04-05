@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">💬 Student Remarks</h2>
        <a href="/admin/students" class="text-gray-500 hover:text-gray-800 text-sm">← Back to Directory</a>
    </div>

    <div class="flex gap-6 items-start">
        
        <div class="w-1/3 bg-white p-4 rounded-lg shadow-sm">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Select Student</label>
            <select id="studentSelect" onchange="loadRemarks(this.value)" class="w-full border p-2 rounded text-sm bg-gray-50">
                <option value="">Loading...</option>
            </select>
            
            <div id="student-info" class="mt-6 hidden text-center">
                <div class="h-16 w-16 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 text-xl font-bold mx-auto mb-2" id="avatar"></div>
                <h3 class="font-bold text-gray-800" id="sName"></h3>
                <p class="text-xs text-gray-500" id="sAdm"></p>
                
                @if(auth()->check() && in_array(auth()->user()->role_id, [1, 2]))
                    <button onclick="openModal('remarkModal')" class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-lg shadow hover:bg-indigo-700 font-bold text-sm">
                        Add Note
                    </button>
                @endif
            </div>
        </div>

        <div class="w-2/3">
            <div id="timeline" class="space-y-4">
                <div class="text-center text-gray-400 py-10 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                    Select a student to view remarks.
                </div>
            </div>
        </div>
    </div>
</div>

<div id="remarkModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg w-96 shadow-xl">
        <h3 class="font-bold text-lg mb-4">Add Remark</h3>
        <form id="remarkForm">
            <input type="hidden" name="student_id" id="form-student-id">
            
            <div class="mb-3">
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Category</label>
                <select name="category" class="w-full border p-2 rounded">
                    <option value="general">General</option>
                    <option value="discipline">Discipline</option>
                    <option value="academic">Academic</option>
                    <option value="appreciation">Appreciation</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Note</label>
                <textarea name="remark" rows="4" class="w-full border p-2 rounded" required></textarea>
            </div>

            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_private" value="1" class="form-checkbox text-indigo-600">
                    <span class="ml-2 text-sm text-gray-600">Private (Internal Staff Only)</span>
                </label>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeModal('remarkModal')" class="text-gray-500 px-3">Cancel</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const preSelectedId = urlParams.get('student_id');
    let studentsMap = {};

    axios.get('/api/students?limit=100').then(res => {
        const sel = document.getElementById('studentSelect');
        sel.innerHTML = '<option value="">-- Select Student --</option>';
        
        res.data.data.forEach(s => {
            studentsMap[s.id] = s;
            const selected = s.id == preSelectedId ? 'selected' : '';
            const fullName = s.user?.full_name || s.full_name || 'Unknown';
            sel.innerHTML += `<option value="${s.id}" ${selected}>${escapeHtml(fullName)}</option>`;
        });

        if (preSelectedId) loadRemarks(preSelectedId);
    });

    function loadRemarks(studentId) {
        if (!studentId) return;
        
        const s = studentsMap[studentId];
        document.getElementById('student-info').classList.remove('hidden');
        const fullName = s.user?.full_name || s.full_name || 'Unknown';
        document.getElementById('sName').innerText = fullName;
        document.getElementById('sAdm').innerText = s.admission_number || '-';
        document.getElementById('avatar').innerText = fullName.charAt(0).toUpperCase();
        document.getElementById('form-student-id').value = studentId;

        axios.get(`/api/student-remarks?student_id=${studentId}`).then(res => {
            const timeline = document.getElementById('timeline');
            timeline.innerHTML = '';

            if (res.data.data.length === 0) {
                timeline.innerHTML = `<div class="text-center text-gray-400 py-10">No remarks found.</div>`;
                return;
            }

            res.data.data.forEach(r => {
                const badgeColor = r.category === 'discipline' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600';
                const authorName = r.author || 'System';
                const remarkText = r.remark || r.remarks || '';
                
                timeline.innerHTML += `
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 relative">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs uppercase font-bold px-2 py-1 rounded ${badgeColor}">${escapeHtml(r.category)}</span>
                            <span class="text-xs text-gray-400">${escapeHtml(new Date(r.created_at).toLocaleDateString())}</span>
                        </div>
                        <p class="text-gray-700 text-sm mb-3">${escapeHtml(remarkText)}</p>
                        <div class="flex justify-between items-center border-t pt-2 mt-2">
                            <span class="text-xs text-gray-400">By: ${escapeHtml(authorName)}</span>
                            @if(auth()->check() && in_array(auth()->user()->role_id, [1, 2]))
                                <button onclick="deleteRemark(${r.id})" class="text-red-400 hover:text-red-600 text-xs">Delete</button>
                            @endif
                        </div>
                    </div>
                `;
            });
        });
    }

    @if(auth()->check() && in_array(auth()->user()->role_id, [1, 2]))
    document.getElementById('remarkForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const studentId = document.getElementById('form-student-id').value;
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        data.is_private = this.querySelector('[name="is_private"]').checked ? 1 : 0;

        axios.post('/api/student-remarks', data)
            .then(() => { 
                closeModal('remarkModal'); 
                loadRemarks(studentId); 
                this.reset(); 
            })
            .catch(err => alert(err.response?.data?.message || 'Error saving remark'));
    });

    function deleteRemark(id) {
        if (confirm('Delete this remark?')) {
            const studentId = document.getElementById('studentSelect').value;
            axios.delete(`/api/student-remarks/${id}`).then(() => loadRemarks(studentId));
        }
    }
    @endif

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