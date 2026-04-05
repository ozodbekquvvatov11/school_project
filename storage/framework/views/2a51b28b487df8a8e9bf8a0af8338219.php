

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-black text-gray-800 tracking-tight">🧠 Behavior Matrix</h2>
            <p class="text-sm text-gray-500 mt-1">Monitor merits, demerits, and student behavioral incidents.</p>
        </div>
        <div class="flex gap-3 w-full md:w-auto">
            <div class="relative flex-1">
                <input type="text" id="mainSearch" placeholder="Search student name..." 
                    class="pl-11 pr-4 py-3 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none w-full md:w-80 shadow-sm transition-all text-sm font-bold"
                    onkeyup="debounceSearch()">
                <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
            </div>
            <button onclick="openCreateModal()" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-black hover:bg-indigo-700 shadow-xl transition-all active:scale-95 whitespace-nowrap">
                <i class="fas fa-plus-circle mr-2 text-lg"></i> Post Record
            </button>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-6">Incident Date</th>
                        <th class="px-8 py-6">Student Identity</th>
                        <th class="px-8 py-6 text-center">Status</th>
                        <th class="px-8 py-6">Category</th>
                        <th class="px-8 py-6 text-center">Points</th>
                        <th class="px-8 py-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="behavior-list" class="divide-y divide-gray-50 text-sm">
                    <tr>
                        <td colspan="6" class="p-40 text-center text-gray-400">
                            <i class="fas fa-circle-notch fa-spin text-5xl mb-6 text-indigo-500/30"></i><br>
                            <span class="font-black uppercase tracking-widest text-xs">Syncing Database...</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="p-8 bg-gray-50/30 border-t border-gray-100 flex justify-between items-center">
            <button id="prevBtn" class="flex items-center gap-3 px-6 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-black disabled:opacity-20 shadow-sm" disabled>Previous</button>
            <div id="page-info" class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-white border border-gray-100 px-6 py-2.5 rounded-full shadow-inner">Records Page 1</div>
            <button id="nextBtn" class="flex items-center gap-3 px-6 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-black disabled:opacity-20 shadow-sm" disabled>Next</button>
        </div>
    </div>
</div>

<div id="behaviorModal" class="fixed inset-0 bg-gray-900/80 hidden flex items-center justify-center z-[100] backdrop-blur-md p-4 overflow-y-auto">
    <div class="bg-white rounded-[3rem] w-full max-w-xl shadow-2xl overflow-hidden border border-white/20">
        <div class="p-10 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-black text-2xl text-gray-800 tracking-tighter" id="modalTitle">Post Record</h3>
            <button onclick="closeModal()" class="text-gray-300 hover:text-red-500 transition-all"><i class="fas fa-times-circle text-4xl"></i></button>
        </div>
        <div class="p-10">
            <form id="behaviorForm" class="space-y-8">
                <input type="hidden" id="editRecordId">
                <div class="relative group">
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3">Target Student <span class="text-red-500">*</span></label>
                    <input type="text" id="studentSearchInput" placeholder="Type student name (min 2 characters)..." class="w-full border border-gray-100 bg-gray-50 p-5 rounded-3xl font-bold text-gray-800 text-lg" autocomplete="off">
                    <input type="hidden" name="student_id" id="studentIdInput" required>
                    <div id="studentSearchResults" class="absolute z-[110] w-full bg-white shadow-2xl max-h-72 overflow-y-auto border border-gray-100 rounded-[2rem] mt-3 hidden custom-scrollbar"></div>
                    <div id="searchLoader" class="absolute right-4 top-14 hidden">
                        <i class="fas fa-circle-notch fa-spin text-indigo-500"></i>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3">Type</label>
                        <select name="type" id="typeSelect" class="w-full border border-gray-100 bg-gray-50 p-5 rounded-2xl font-black text-gray-700">
                            <option value="merit">🌟 Merit</option>
                            <option value="demerit">⚠️ Demerit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3">Date</label>
                        <input type="date" name="record_date" id="dateInput" class="w-full border border-gray-100 bg-gray-50 p-5 rounded-2xl font-black text-gray-700" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3">Category Tag</label>
                        <input type="text" name="category" id="categoryInput" class="w-full border border-gray-100 bg-gray-50 p-5 rounded-2xl font-bold text-gray-700" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3">Points Assigned</label>
                        <input type="number" name="points" id="pointsInput" class="w-full border border-gray-100 bg-gray-50 p-5 rounded-2xl font-mono text-2xl font-black text-indigo-600" required>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3">Description</label>
                    <textarea name="description" id="descriptionInput" class="w-full border border-gray-100 bg-gray-50 p-5 rounded-2xl focus:ring-8 focus:ring-indigo-500/5 outline-none transition-all text-sm font-medium" rows="3"></textarea>
                </div>

                <div class="pt-6 border-t border-gray-100 flex justify-end gap-4">
                    <button type="button" onclick="closeModal()" class="px-8 py-4 text-gray-400 font-black uppercase tracking-widest text-xs hover:text-gray-600 transition-all">Cancel</button>
                    <button type="submit" id="saveBtn" class="bg-indigo-600 text-white px-10 py-5 rounded-[1.5rem] font-black text-lg shadow-2xl hover:bg-indigo-700 transition-all active:scale-95">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const SCHOOL_TOKEN = localStorage.getItem('school_token');
    let API_TOKEN = '';
    let currentPage = 1;
    let searchTimer = null;
    let studentSearchTimer = null;
    let currentEditId = null;
    let behaviorData = [];
    
    if (SCHOOL_TOKEN && SCHOOL_TOKEN.length >= 40) {
        API_TOKEN = SCHOOL_TOKEN;
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + API_TOKEN;
    }

    document.addEventListener('DOMContentLoaded', function() { 
        loadBehaviors(); 
        initStudentSearch(); 
    });

    function loadBehaviors(page = 1) {
        const query = document.getElementById('mainSearch') ? document.getElementById('mainSearch').value : '';
        const list = document.getElementById('behavior-list');
        
        if (!list) return;
        
        list.innerHTML = '<tr><td colspan="6" class="p-32 text-center text-gray-400"><i class="fas fa-circle-notch fa-spin text-4xl text-indigo-500/20"></i><br><span class="font-black uppercase tracking-widest text-xs">Loading records...</span></td></tr>';

        const params = {
            page: page,
            per_page: 20
        };
        
        if (query) params.search = query;

        axios.get(`/api/behaviors`, { params })
            .then(res => {
                list.innerHTML = '';
                behaviorData = res.data.data;
                const meta = res.data.meta;
                
                updatePagination(meta, page);
                
                if (!behaviorData || behaviorData.length === 0) { 
                    list.innerHTML = '<tr><td colspan="6" class="p-20 text-center text-gray-400 uppercase font-black tracking-widest text-xs">No records found</td></tr>'; 
                    return; 
                }

                behaviorData.forEach((record) => {
                    const isMerit = record.type && record.type.toLowerCase() === 'merit';
                    const badgeClass = isMerit ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-red-50 text-red-600 border-red-100';
                    const recordDate = record.record_date || record.date || 'N/A';
                    const studentName = record.student?.full_name || record.full_name || 'Unknown Student';
                    const studentId = record.student_id || record.student?.id || 'N/A';
                    const recordType = record.type || 'demerit';
                    const recordCategory = record.category || 'General';
                    const recordPoints = record.points || 0;
                    
                    list.innerHTML += `
                        <tr class="hover:bg-indigo-50/20 transition-all border-b border-gray-50 group">
                            <td class="px-8 py-7 font-mono text-gray-400 text-xs">${escapeHtml(recordDate)}</td>
                            <td class="px-8 py-7">
                                <div class="font-black text-gray-800 text-lg tracking-tight">${escapeHtml(studentName)}</div>
                                <div class="text-[10px] text-gray-400 font-black uppercase mt-1 tracking-widest">ID: ${escapeHtml(String(studentId))}</div>
                              </td>
                            <td class="px-8 py-7 text-center"><span class="${badgeClass} px-4 py-2 rounded-2xl text-[10px] font-black uppercase border shadow-sm">${escapeHtml(recordType)}</span></td>
                            <td class="px-8 py-7 font-bold text-gray-700">${escapeHtml(recordCategory)}</td>
                            <td class="px-8 py-7 font-black text-xl text-center ${isMerit ? 'text-emerald-500' : 'text-red-500'}">${recordPoints}</td>
                            <td class="px-8 py-7 text-right space-x-3">
                                <button onclick="openEditModal(${record.id})" class="p-3 text-indigo-400 hover:bg-white hover:shadow-xl rounded-2xl transition-all active:scale-90">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button onclick="deleteRecord(${record.id})" class="p-3 text-red-300 hover:bg-white hover:shadow-xl rounded-2xl transition-all active:scale-90">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                              </td>
                           </tr>
                    `;
                });
            })
            .catch(error => {
                console.error('Load error:', error);
                list.innerHTML = '<tr><td colspan="6" class="p-32 text-center text-red-500 font-black uppercase tracking-widest text-xs">Error loading data. Please refresh the page.</td></tr>';
            });
    }

    function openEditModal(id) {
        axios.get(`/api/behaviors/${id}`)
            .then(res => {
                const record = res.data.data || res.data;
                if (!record) return;

                currentEditId = record.id;
                document.getElementById('modalTitle').innerText = 'Modify Record';
                document.getElementById('saveBtn').innerText = 'Update Changes';
                document.getElementById('editRecordId').value = record.id;

                document.getElementById('studentIdInput').value = record.student_id;
                document.getElementById('studentSearchInput').value = record.student?.full_name || record.full_name || '';
                document.getElementById('studentSearchInput').classList.add('bg-indigo-50', 'border-indigo-200');

                document.getElementById('typeSelect').value = record.type ? record.type.toLowerCase() : 'demerit';
                document.getElementById('dateInput').value = record.record_date || record.date || '';
                document.getElementById('categoryInput').value = record.category || '';
                document.getElementById('pointsInput').value = record.points || 0;
                document.getElementById('descriptionInput').value = record.description || '';
                
                document.getElementById('behaviorModal').classList.remove('hidden');
            })
            .catch(err => {
                alert('Error loading record: ' + (err.response?.data?.message || err.message));
            });
    }

    function openCreateModal() {
        currentEditId = null;
        document.getElementById('modalTitle').innerText = 'Post Behavior Record';
        document.getElementById('saveBtn').innerText = 'Save Record';
        document.getElementById('behaviorForm').reset();
        document.getElementById('editRecordId').value = '';
        document.getElementById('studentIdInput').value = '';
        document.getElementById('studentSearchInput').value = '';
        document.getElementById('studentSearchInput').classList.remove('bg-indigo-50', 'border-indigo-200');
        document.getElementById('dateInput').valueAsDate = new Date();
        document.getElementById('behaviorModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('behaviorModal').classList.add('hidden');
    }
    
    function deleteRecord(id) {
        if (confirm('Are you sure you want to delete this record permanently?')) {
            axios.delete(`/api/behaviors/${id}`)
                .then(() => {
                    loadBehaviors(currentPage);
                })
                .catch(err => {
                    alert('Failed to delete: ' + (err.response?.data?.message || 'Unknown error'));
                });
        }
    }

    function debounceSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadBehaviors(1), 500);
    }

    function initStudentSearch() {
        const input = document.getElementById('studentSearchInput');
        const list = document.getElementById('studentSearchResults');
        const idInput = document.getElementById('studentIdInput');
        const loader = document.getElementById('searchLoader');

        if (!input || !list || !idInput) return;

        let searchTimeout;

        input.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            
            if (query.length < 2) {
                list.classList.add('hidden');
                return;
            }
            
            clearTimeout(searchTimeout);
            
            searchTimeout = setTimeout(() => {
                if (loader) loader.classList.remove('hidden');
                
                axios.get('/api/students', {
                    params: {
                        search: query,
                        per_page: 20
                    }
                })
                .then(res => {
                    if (loader) loader.classList.add('hidden');
                    const students = res.data.data || res.data;
                    renderSearchResults(students, input, idInput, list);
                })
                .catch(err => {
                    if (loader) loader.classList.add('hidden');
                    console.error('Student search error:', err);
                    list.innerHTML = '<div class="p-5 text-center text-red-400 text-sm">Error loading students</div>';
                    list.classList.remove('hidden');
                });
            }, 300);
        });

        input.addEventListener('blur', function() {
            setTimeout(() => list.classList.add('hidden'), 200);
        });
        
        input.addEventListener('focus', function() {
            const query = input.value.trim();
            if (query.length >= 2) {
                list.classList.remove('hidden');
            }
        });
    }
    
    function renderSearchResults(students, input, idInput, list) {
        list.innerHTML = '';
        
        if (!students || students.length === 0) {
            const div = document.createElement('div');
            div.className = "p-5 text-center text-gray-400 text-sm font-black";
            div.innerText = "No students found";
            list.appendChild(div);
            list.classList.remove('hidden');
            return;
        }
        
        students.forEach(student => {
            const div = document.createElement('div');
            div.className = "p-5 hover:bg-indigo-50 cursor-pointer text-sm font-black border-b border-gray-50 flex justify-between items-center transition-all";
            div.innerHTML = `<span>${escapeHtml(student.full_name || student.name)}</span> <span class="text-[10px] bg-gray-100 px-3 py-1 rounded-full text-gray-400 uppercase">ID: ${student.id}</span>`;
            
            div.onclick = function() {
                input.value = student.full_name || student.name;
                idInput.value = student.id;
                input.classList.add('bg-indigo-50', 'border-indigo-200');
                list.classList.add('hidden');
            };
            list.appendChild(div);
        });
        
        list.classList.remove('hidden');
    }

    function updatePagination(meta, page) {
        if (!meta) return;
        
        currentPage = page;
        const pageInfo = document.getElementById('page-info');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        if (pageInfo) pageInfo.innerText = `Records Page ${meta.current_page} of ${meta.last_page}`;
        if (prevBtn) prevBtn.disabled = (page === 1);
        if (nextBtn) nextBtn.disabled = (page === meta.last_page);
        
        if (prevBtn) {
            const newPrevBtn = prevBtn.cloneNode(true);
            prevBtn.parentNode.replaceChild(newPrevBtn, prevBtn);
            newPrevBtn.onclick = () => loadBehaviors(page - 1);
        }
        
        if (nextBtn) {
            const newNextBtn = nextBtn.cloneNode(true);
            nextBtn.parentNode.replaceChild(newNextBtn, nextBtn);
            newNextBtn.onclick = () => loadBehaviors(page + 1);
        }
    }

    const form = document.getElementById('behaviorForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const studentId = document.getElementById('studentIdInput').value;
            if (!studentId) {
                alert("ERROR: You must select a student name from the list.");
                return;
            }
            
            const btn = document.getElementById('saveBtn');
            const data = {
                student_id: parseInt(studentId),
                type: document.getElementById('typeSelect').value,
                record_date: document.getElementById('dateInput').value,
                category: document.getElementById('categoryInput').value,
                points: parseInt(document.getElementById('pointsInput').value),
                description: document.getElementById('descriptionInput').value
            };

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> SYNCING...';
            
            const method = currentEditId ? 'put' : 'post';
            const url = currentEditId ? `/api/behaviors/${currentEditId}` : '/api/behaviors';

            axios({ method, url, data })
                .then(() => {
                    closeModal();
                    loadBehaviors(currentPage);
                })
                .catch(err => {
                    const errorMsg = err.response?.data?.message || 'Check database connection';
                    alert('Sync Error: ' + errorMsg);
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerText = currentEditId ? 'Update Changes' : 'Save Record';
                });
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    window.loadBehaviors = loadBehaviors;
    window.debounceSearch = debounceSearch;
    window.openEditModal = openEditModal;
    window.openCreateModal = openCreateModal;
    window.closeModal = closeModal;
    window.deleteRecord = deleteRecord;
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/tracking/behavior.blade.php ENDPATH**/ ?>