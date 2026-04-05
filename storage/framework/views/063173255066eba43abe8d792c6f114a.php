

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    
    <div class="flex justify-between items-end mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">📅 Daily Attendance</h2>
            <p class="text-sm text-gray-500">Mark student attendance for specific dates.</p>
        </div>
        <div class="text-right">
            <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Today</span>
            <span class="text-xl font-bold text-indigo-600"><?php echo e(date('d M Y')); ?></span>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 items-start z-20 relative">
        
        <div class="w-full md:w-1/3 relative group">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Class</label>
            <input type="text" id="classSearch" placeholder="Type to search class..." 
                class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-white" autocomplete="off">
            <input type="hidden" id="classIdInput">
            
            <div id="classList" class="absolute z-50 w-full bg-white shadow-xl max-h-60 overflow-y-auto border border-gray-200 rounded-lg mt-1 hidden"></div>
        </div>

        <div class="w-full md:w-1/3">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Date</label>
            <input type="date" id="attendanceDate" value="<?php echo e(date('Y-m-d')); ?>" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div class="w-full md:w-auto self-end">
            <button onclick="loadAttendanceSheet()" class="w-full bg-gray-800 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-gray-900 shadow-md transition flex items-center justify-center">
                <i class="fas fa-sync-alt mr-2"></i> Load Sheet
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hidden" id="attendance-container">
        
        <div class="p-4 border-b border-gray-100 bg-gray-50 flex flex-col lg:flex-row justify-between items-center gap-4">
            
            <div class="relative w-full lg:w-1/3">
                <input type="text" id="studentSearch" placeholder="Filter student by name or ID..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none w-full text-sm bg-white shadow-sm"
                    onkeyup="filterStudents()">
                <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
            </div>
            
            <div class="flex gap-3 w-full lg:w-auto justify-end">
                <div class="flex bg-white rounded-lg border border-gray-200 p-1 shadow-sm items-center">
                    <span class="text-xs font-bold text-gray-400 px-2 uppercase">Mark All:</span>
                    <button onclick="markAll('present')" class="text-xs font-bold px-3 py-1 rounded hover:bg-green-50 text-green-600 transition">P</button>
                    <div class="w-px bg-gray-200 h-4 mx-1"></div>
                    <button onclick="markAll('absent')" class="text-xs font-bold px-3 py-1 rounded hover:bg-red-50 text-red-600 transition">A</button>
                </div>
                
                <button onclick="saveAllChanges()" class="bg-indigo-600 text-white text-sm font-bold px-6 py-2 rounded-lg hover:bg-indigo-700 shadow flex items-center">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 w-24">ID</th>
                        <th class="px-6 py-4">Student Name</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4">Remarks</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody id="student-list" class="divide-y divide-gray-100 text-sm">
                    </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    let allClasses = [];

    document.addEventListener('DOMContentLoaded', () => {
        initClassSearch();
    });

    function initClassSearch() {
        axios.get('/api/classes').then(res => {
            allClasses = res.data.data ? res.data.data : res.data;
        });

        const input = document.getElementById('classSearch');
        const list = document.getElementById('classList');

        input.addEventListener('focus', () => {
            renderClassList(allClasses, '');
            list.classList.remove('hidden');
        });

        input.addEventListener('keyup', (e) => {
            const query = e.target.value.toLowerCase();
            const filtered = allClasses.filter(c => (c.class_name || c.name).toLowerCase().includes(query));
            renderClassList(filtered, query);
            list.classList.remove('hidden');
        });

        input.addEventListener('blur', () => {
            setTimeout(() => list.classList.add('hidden'), 200);
        });
    }

    function renderClassList(items, query) {
        const list = document.getElementById('classList');
        list.innerHTML = '';
        
        if (items.length === 0) {
            list.innerHTML = '<div class="p-3 text-gray-400 text-xs">No classes found</div>';
            return;
        }

        items.forEach(c => {
            const name = c.class_name || c.name;
            const div = document.createElement('div');
            div.className = "p-3 hover:bg-indigo-50 cursor-pointer text-sm text-gray-700 border-b border-gray-50 last:border-0";
            div.innerText = name;
            
            div.onclick = () => {
                document.getElementById('classSearch').value = name;
                document.getElementById('classIdInput').value = c.id;
                list.classList.add('hidden');
                resetTable();
            };
            list.appendChild(div);
        });
    }

    function resetTable() {
        document.getElementById('attendance-container').classList.add('hidden');
        document.getElementById('student-list').innerHTML = '';
        document.getElementById('studentSearch').value = '';
    }

    async function loadAttendanceSheet() {
        const classId = document.getElementById('classIdInput').value;
        const date = document.getElementById('attendanceDate').value;

        if (!classId) return alert("Please search and select a Class.");
        if (!date) return alert("Please select a Date.");

        document.getElementById('attendance-container').classList.remove('hidden');
        const tbody = document.getElementById('student-list');
        tbody.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i><\/td><\/tr>';

        try {
            const studentsReq = await axios.get(`/api/students?school_class_id=${classId}&per_page=200`);
            const attendanceReq = await axios.get(`/api/attendances?date=${date}&class_id=${classId}`);

            const students = studentsReq.data.data || studentsReq.data;
            const records = attendanceReq.data.data || attendanceReq.data;

            tbody.innerHTML = '';

            if (students.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-gray-400">No students found in this class.<\/td><\/tr>';
                return;
            }

            students.forEach(s => {
                const record = records.find(r => r.student_id === s.id);
                const status = record ? record.status : 'present';
                const remarks = record ? (record.remarks || '') : '';
                const recordId = record ? record.id : '';

                const studentName = s.full_name || (s.user ? s.user.full_name : 'Unknown');
                const admissionNo = s.admission_no || s.admission_number || '-';

                tbody.innerHTML += `
                    <tr class="hover:bg-gray-50 group transition student-row" 
                        id="row-${s.id}" 
                        data-record-id="${recordId}" 
                        data-status="${status}"
                        data-name="${escapeHtml(studentName.toLowerCase())}"
                        data-admission="${escapeHtml(admissionNo.toLowerCase())}">
                        
                        <td class="px-6 py-4 font-mono text-xs text-gray-400 font-bold">${escapeHtml(admissionNo)}<\/td>
                        <td class="px-6 py-4 font-bold text-gray-800">${escapeHtml(studentName)}<\/td>
                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex bg-gray-100 rounded-lg p-1 shadow-inner">
                                ${renderStatusButton(s.id, 'present', status)}
                                ${renderStatusButton(s.id, 'absent', status)}
                                ${renderStatusButton(s.id, 'late', status)}
                                ${renderStatusButton(s.id, 'half_day', status)}
                            </div>
                         <\/td>
                        <td class="px-6 py-4">
                            <input type="text" id="remark-${s.id}" value="${escapeHtml(remarks)}" 
                                placeholder="Note..." 
                                class="border-b border-transparent hover:border-gray-300 focus:border-indigo-500 bg-transparent w-full text-sm outline-none transition text-gray-600">
                         <\/td>
                        <td class="px-6 py-4 text-right">
                            <button onclick="saveSingle(${s.id})" class="text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded text-xs font-bold transition">
                                <i class="fas fa-check"></i>
                            </button>
                         <\/td>
                     </tr>
                `;
            });
        } catch (error) {
            tbody.innerHTML = `<tr><td colspan="5" class="p-8 text-center text-red-500 font-bold">Error loading data.<\/td><\/tr>`;
        }
    }

    function filterStudents() {
        const query = document.getElementById('studentSearch').value.toLowerCase();
        const rows = document.querySelectorAll('.student-row');

        rows.forEach(row => {
            const name = row.getAttribute('data-name');
            const admission = row.getAttribute('data-admission');

            if (name.includes(query) || admission.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function renderStatusButton(studentId, type, currentStatus) {
        const labels = { 'present': 'P', 'absent': 'A', 'late': 'L', 'half_day': 'H' };
        const isActive = type === currentStatus;
        let baseClass = "w-8 h-8 rounded text-xs font-bold transition flex items-center justify-center ";
        let colorClass = "";

        if (isActive) {
            if (type === 'present') colorClass = "bg-green-500 text-white shadow-md transform scale-105";
            else if (type === 'absent') colorClass = "bg-red-500 text-white shadow-md transform scale-105";
            else if (type === 'late') colorClass = "bg-yellow-400 text-white shadow-md transform scale-105";
            else colorClass = "bg-blue-500 text-white shadow-md transform scale-105";
        } else {
            colorClass = "text-gray-400 hover:bg-white hover:shadow-sm";
        }

        return `<button onclick="setStatus(${studentId}, '${type}')" id="btn-${studentId}-${type}" class="${baseClass} ${colorClass}">
            ${labels[type]}
        </button>`;
    }

    window.setStatus = function(studentId, newStatus) {
        const row = document.getElementById(`row-${studentId}`);
        row.setAttribute('data-status', newStatus);

        ['present', 'absent', 'late', 'half_day'].forEach(type => {
            const btn = document.getElementById(`btn-${studentId}-${type}`);
            let baseClass = "w-8 h-8 rounded text-xs font-bold transition flex items-center justify-center ";
            
            if (type === newStatus) {
                if (type === 'present') btn.className = baseClass + "bg-green-500 text-white shadow-md transform scale-105";
                else if (type === 'absent') btn.className = baseClass + "bg-red-500 text-white shadow-md transform scale-105";
                else if (type === 'late') btn.className = baseClass + "bg-yellow-400 text-white shadow-md transform scale-105";
                else btn.className = baseClass + "bg-blue-500 text-white shadow-md transform scale-105";
            } else {
                btn.className = baseClass + "text-gray-400 hover:bg-white hover:shadow-sm";
            }
        });
        
        row.classList.add('bg-yellow-50');
    }

    window.saveSingle = function(studentId) {
        const row = document.getElementById(`row-${studentId}`);
        const recordId = row.getAttribute('data-record-id');
        const status = row.getAttribute('data-status');
        const remarks = document.getElementById(`remark-${studentId}`).value;
        const date = document.getElementById('attendanceDate').value;

        const payload = { student_id: studentId, date: date, status: status, remarks: remarks };
        const method = recordId ? 'put' : 'post';
        const url = recordId ? `/api/attendances/${recordId}` : '/api/attendances';

        axios[method](url, payload)
            .then(res => {
                row.classList.remove('bg-yellow-50');
                row.classList.add('bg-green-50');
                setTimeout(() => row.classList.remove('bg-green-50'), 1000);
                if (!recordId && res.data.data.id) row.setAttribute('data-record-id', res.data.data.id);
            })
            .catch(() => {
                row.classList.add('bg-red-50');
            });
    }

    window.markAll = function(status) {
        const rows = document.querySelectorAll('.student-row');
        rows.forEach(row => {
            const id = row.id.replace('row-', '');
            setStatus(id, status);
        });
    }

    window.saveAllChanges = async function() {
        const rows = document.querySelectorAll('.student-row');
        const btn = document.querySelector('button[onclick="saveAllChanges()"]');
        const originalText = btn.innerHTML;
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Saving...';

        let hasError = false;
        for (const row of rows) {
            const id = row.id.replace('row-', '');
            if (row.classList.contains('bg-yellow-50')) {
                try {
                    await saveSingle(id);
                } catch (e) {
                    hasError = true;
                }
            }
        }

        btn.disabled = false;
        btn.innerHTML = originalText;

        if (!hasError) alert("All changes saved!");
        else alert("Some records failed to save.");
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/tracking/attendance.blade.php ENDPATH**/ ?>