

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">🏠 Homework & Assignments</h2>
            <p class="text-sm text-gray-500">Manage daily tasks and project allocations.</p>
        </div>
        <div class="flex gap-2">
            <div class="relative">
                <input type="text" id="globalSearch" placeholder="Search title or teacher..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none w-64"
                    onkeyup="debounceLoad()">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <button id="assignHomeworkBtn" class="hidden bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow items-center transition">
                <i class="fas fa-plus mr-2"></i> Assign Homework
            </button>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6">
        
        <div class="w-full lg:w-64 space-y-6 hidden" id="quickFiltersContainer">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                    <i class="fas fa-filter mr-2 text-indigo-500"></i> Quick Filters
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Filter by Class</label>
                        <select id="filterClass" onchange="debounceLoad()" class="w-full border border-gray-200 rounded-lg p-2 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Classes</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Filter by Subject</label>
                        <select id="filterSubject" onchange="debounceLoad()" class="w-full border border-gray-200 rounded-lg p-2 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Subjects</option>
                        </select>
                    </div>
                    <button onclick="resetFilters()" class="w-full py-2 text-xs font-bold text-gray-500 hover:text-indigo-600 transition">Reset All Filters</button>
                </div>
            </div>
        </div>

        <div class="flex-1">
            <div class="grid grid-cols-1 gap-4" id="homework-list">
                <div class="text-center text-gray-400 py-10"><i class="fas fa-spinner fa-spin text-2xl text-indigo-500"></i> Loading assignments...</div>
            </div>
            <div class="mt-6 flex justify-between items-center bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                <button id="prevBtn" class="px-3 py-1 bg-gray-100 text-gray-600 rounded hover:bg-gray-200 disabled:opacity-50" disabled>Previous</button>
                <span id="page-info" class="text-xs text-gray-500">Page 1</span>
                <button id="nextBtn" class="px-3 py-1 bg-gray-100 text-gray-600 rounded hover:bg-gray-200 disabled:opacity-50" disabled>Next</button>
            </div>
        </div>
    </div>
</div>

<div id="homeworkModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl m-4">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <h3 class="font-bold text-xl text-gray-800" id="modalTitle">Assign New Homework</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
        </div>

        <div class="p-8">
            <form id="homeworkForm">
                <input type="hidden" name="id" id="homeworkId">
                
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Title *</label>
                    <input type="text" name="title" id="hwTitle" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    <p class="text-red-500 text-xs mt-1 hidden" id="error-title"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="relative group">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Class *</label>
                        <input type="text" id="classSearch" placeholder="Search class..." class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" autocomplete="off">
                        <input type="hidden" name="school_class_id" id="classId">
                        <div id="classList" class="absolute z-20 w-full bg-white shadow-xl max-h-48 overflow-y-auto border border-gray-200 rounded-lg mt-1 hidden"></div>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-school_class_id"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Section (Optional)</label>
                        <select name="section_id" id="sectionSelect" class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-50 outline-none" disabled>
                            <option value="">Select Class First</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="relative group">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Subject *</label>
                        <input type="text" id="subjectSearch" placeholder="Search subject..." class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" autocomplete="off">
                        <input type="hidden" name="subject_id" id="subjectId">
                        <div id="subjectList" class="absolute z-20 w-full bg-white shadow-xl max-h-48 overflow-y-auto border border-gray-200 rounded-lg mt-1 hidden"></div>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-subject_id"></p>
                    </div>
                    
                    <div id="adminTeacherGroup" class="relative group hidden">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Teacher *</label>
                        <input type="text" id="teacherSearch" placeholder="Search teacher..." class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" autocomplete="off">
                        <input type="hidden" name="teacher_id" id="teacherId">
                        <div id="teacherList" class="absolute z-20 w-full bg-white shadow-xl max-h-48 overflow-y-auto border border-gray-200 rounded-lg mt-1 hidden"></div>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-teacher_id"></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Due Date *</label>
                        <input type="date" name="due_date" id="hwDueDate" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none" required>
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-due_date"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Attachment</label>
                        <input type="file" name="attachment" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-indigo-50 file:text-indigo-700">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Instructions</label>
                    <textarea name="description" id="hwDescription" rows="3" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Enter instructions..."></textarea>
                </div>

                <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-bold">Cancel</button>
                    <button type="submit" id="submitBtn" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let currentPage = 1, searchTimer = null;
    let allClasses = [], allSubjects = [], allTeachers = [];
    let globalUserRole = 4;
    let loadedHomeworks = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadHomework(1);
    });

    function loadHomework(page = 1) {
        const queryEl = document.getElementById('globalSearch');
        const query = queryEl ? queryEl.value : '';
        
        let classFilter = '';
        let subjectFilter = '';
        
        const filtersContainer = document.getElementById('quickFiltersContainer');
        if (filtersContainer && !filtersContainer.classList.contains('hidden')) {
            const classEl = document.getElementById('filterClass');
            const subjectEl = document.getElementById('filterSubject');
            if (classEl) classFilter = classEl.value;
            if (subjectEl) subjectFilter = subjectEl.value;
        }

        const list = document.getElementById('homework-list');
        list.innerHTML = '<div class="text-center py-10"><i class="fas fa-spinner fa-spin text-2xl text-indigo-500"></i> Loading assignments...</div>';

        axios.get(`/api/homework?page=${page}&search=${query}&school_class_id=${classFilter}&subject_id=${subjectFilter}`)
            .then(res => {
                if (res.data && res.data.user_role) {
                    globalUserRole = parseInt(res.data.user_role);
                }

                if (globalUserRole === 1 || globalUserRole === 2) {
                    const assignBtn = document.getElementById('assignHomeworkBtn');
                    if (assignBtn) {
                        assignBtn.classList.remove('hidden');
                        assignBtn.classList.add('flex');
                        assignBtn.onclick = () => openModal();
                    }
                }
                
                if (globalUserRole === 1) {
                    document.getElementById('quickFiltersContainer')?.classList.remove('hidden');
                    document.getElementById('adminTeacherGroup')?.classList.remove('hidden');
                }
                
                if (!window.dropdownsInitialized) {
                    if (globalUserRole <= 2) initSearchableDropdowns();
                    if (globalUserRole === 1) loadFilterOptions();
                    window.dropdownsInitialized = true;
                }

                list.innerHTML = '';
                const items = res.data.data;
                loadedHomeworks = items;
                
                if (!items || items.length === 0) {
                    list.innerHTML = '<div class="bg-white rounded-xl p-10 text-center text-gray-400 border border-gray-100">No results found.</div>';
                    return;
                }
                
                updatePagination(res.data.meta, page);
                
                items.forEach(hw => {
                    let actionButtons = '';
                    if (globalUserRole === 1 || globalUserRole === 2) {
                        actionButtons = `
                            <div class="flex gap-3 ml-4">
                                <button onclick="editHomework(${hw.id})" class="text-indigo-400 hover:text-indigo-600 transition" title="Edit"><i class="fas fa-edit"></i></button>
                                <button onclick="deleteHomework(${hw.id})" class="text-gray-300 hover:text-red-500 transition" title="Delete"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        `;
                    }

                    let teacherName = hw.teacher?.user?.full_name || hw.teacher?.user?.name || 'Unknown Teacher';

                    let attachmentLink = hw.attachment_path 
                        ? `<a href="/storage/${hw.attachment_path}" target="_blank" class="mt-3 inline-block text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-full hover:bg-indigo-100"><i class="fas fa-paperclip mr-1"></i> View Attachment</a>` 
                        : '';

                    let dueDateStr = hw.due_date ? new Date(hw.due_date).toLocaleDateString() : 'No Date';
                    let subjectName = hw.subject?.name || 'General';
                    let className = hw.schoolClass?.name || hw.class?.name || hw.class?.class_name || 'All Classes';
                    let desc = hw.description || 'No instructions provided.';

                    list.innerHTML += `
                        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative">
                            <div class="flex justify-between items-start">
                                <div class="flex-1 pr-6">
                                    <h4 class="font-bold text-lg text-gray-800 mb-1">${escapeHtml(hw.title)}</h4>
                                    
                                    <div class="text-xs font-medium text-gray-500 mb-3 uppercase tracking-wider">
                                        <i class="fas fa-chalkboard-teacher mr-1"></i> Assigned by: <span class="text-gray-700 font-bold">${escapeHtml(teacherName)}</span>
                                    </div>
                                    
                                    <p class="text-sm text-gray-600 mt-2 whitespace-pre-wrap leading-relaxed">${escapeHtml(desc)}</p>
                                    ${attachmentLink}
                                    
                                    <div class="flex flex-wrap gap-2 text-xs font-bold uppercase tracking-wider mt-4">
                                        <span class="bg-indigo-50 text-indigo-600 px-2 py-1 rounded border border-indigo-100">${escapeHtml(subjectName)}</span>
                                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded border border-gray-200">${escapeHtml(className)}</span>
                                        <span class="bg-orange-50 text-orange-600 px-2 py-1 rounded border border-orange-100">Due: ${escapeHtml(dueDateStr)}</span>
                                    </div>
                                </div>
                                ${actionButtons}
                            </div>
                        </div>`;
                });
            }).catch(err => {
                list.innerHTML = '<div class="bg-red-50 text-red-500 rounded-xl p-10 text-center border border-red-100">Failed to load homework. Please refresh the page.</div>';
            });
    }

    function initSearchableDropdowns() {
        axios.get('/api/classes').then(res => allClasses = res.data.data || res.data).catch(e => {});
        axios.get('/api/subjects').then(res => allSubjects = res.data.data || res.data).catch(e => {});
             
        if (globalUserRole === 1) {
            axios.get('/api/teachers').then(res => allTeachers = res.data.data || res.data).catch(e => {});
        }

        setupSearchLogic('classSearch', 'classList', 'classId', () => allClasses, (i) => i.class_name || i.name, (i) => loadSections(i.id));
        setupSearchLogic('subjectSearch', 'subjectList', 'subjectId', () => allSubjects, (i) => i.name);
        
        if (globalUserRole === 1) {
            setupSearchLogic('teacherSearch', 'teacherList', 'teacherId', () => allTeachers, (i) => {
                return i.full_name || i.user?.full_name || i.user?.first_name + ' ' + (i.user?.last_name || '') || 'Unknown Teacher';
            });
        }
    }

    function setupSearchLogic(inputId, listId, hiddenId, dataProvider, nameFormatter, onSelect = null) {
        const input = document.getElementById(inputId), list = document.getElementById(listId), hidden = document.getElementById(hiddenId);
        if (!input) return;

        input.addEventListener('focus', () => { render(dataProvider()); list.classList.remove('hidden'); });
        
        input.addEventListener('keyup', (e) => {
            const q = e.target.value.toLowerCase();
            if (!q) hidden.value = ''; 
            render(dataProvider().filter(i => nameFormatter(i).toLowerCase().includes(q)));
        });

        input.addEventListener('blur', () => setTimeout(() => {
            list.classList.add('hidden');
            if (!hidden.value) input.value = ''; 
        }, 300));

        function render(items) {
            list.innerHTML = items.length ? '' : '<div class="p-3 text-gray-400 text-xs text-center">No matches</div>';
            items.forEach(item => {
                const div = document.createElement('div');
                div.className = "p-3 hover:bg-indigo-50 cursor-pointer text-sm border-b border-gray-50 last:border-0";
                div.innerText = nameFormatter(item);
                div.onclick = () => { 
                    input.value = nameFormatter(item); 
                    hidden.value = item.id; 
                    clearError(hiddenId === 'classId' ? 'school_class_id' : (hiddenId === 'subjectId' ? 'subject_id' : 'teacher_id'));
                    if (onSelect) onSelect(item); 
                };
                list.appendChild(div);
            });
        }
    }

    function editHomework(id) {
        const hw = loadedHomeworks.find(item => item.id === id);
        if (!hw) return;

        openModal();
        document.getElementById('modalTitle').innerText = 'Update Homework';
        document.getElementById('submitBtn').innerText = 'Update Homework';
        document.getElementById('homeworkId').value = hw.id;
        document.getElementById('hwTitle').value = hw.title || '';
        document.getElementById('hwDescription').value = hw.description || '';
        document.getElementById('hwDueDate').value = hw.due_date || '';
        
        document.getElementById('classId').value = hw.school_class_id || '';
        document.getElementById('classSearch').value = hw.schoolClass?.name || hw.class?.name || hw.class?.class_name || '';
        
        document.getElementById('subjectId').value = hw.subject_id || '';
        document.getElementById('subjectSearch').value = hw.subject?.name || '';
        
        if (globalUserRole === 1 && document.getElementById('teacherId')) {
            document.getElementById('teacherId').value = hw.teacher_id || '';
            document.getElementById('teacherSearch').value = hw.teacher?.user?.full_name || hw.teacher?.full_name || '';
        }
        
        loadSections(hw.school_class_id, hw.section_id);
    }

    const form = document.getElementById('homeworkForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('homeworkId').value;
            const formData = new FormData(this);
            
            const idsToCheck = ['school_class_id', 'subject_id', 'teacher_id', 'section_id'];
            idsToCheck.forEach(key => {
                const val = formData.get(key);
                if (!val || val === 'null' || val === 'undefined' || isNaN(val) || val.toString().trim() === '') {
                    formData.delete(key); 
                }
            });

            const url = id ? `/api/homework/${id}` : '/api/homework';
            if (id) formData.append('_method', 'PUT');

            document.querySelectorAll('.text-red-500').forEach(el => el.classList.add('hidden'));

            const btn = document.getElementById('submitBtn');
            const oldText = btn.innerText;
            btn.disabled = true; btn.innerText = 'Saving...';

            axios.post(url, formData, { headers: { 'Accept': 'application/json' } })
                .then(() => {
                    closeModal(); 
                    loadHomework(currentPage);
                })
                .catch(err => {
                    if (err.response && err.response.status === 422) {
                        const errors = err.response.data.errors;
                        Object.keys(errors).forEach(key => {
                            const el = document.getElementById(`error-${key}`);
                            if (el) { el.innerText = errors[key][0]; el.classList.remove('hidden'); }
                        });
                    } else if (err.response && err.response.status === 403) {
                        alert(err.response.data.message || "Access Denied: You do not have permission to edit this.");
                    } else {
                        alert('Something went wrong.');
                    }
                })
                .finally(() => {
                    btn.disabled = false; btn.innerText = oldText;
                });
        });
    }

    function clearError(key) {
        const el = document.getElementById(`error-${key}`);
        if (el) el.classList.add('hidden');
    }

    function loadSections(classId, selectedId = null) {
        const sel = document.getElementById('sectionSelect');
        if (!classId) return;
        axios.get(`/api/sections?school_class_id=${classId}`)
            .then(res => {
                sel.innerHTML = '<option value="">All Sections</option>';
                const data = res.data.data || res.data;
                data.forEach(s => sel.innerHTML += `<option value="${s.id}" ${s.id == selectedId ? 'selected' : ''}>${escapeHtml(s.name)}</option>`);
                sel.disabled = false;
            })
            .catch(err => {});
    }

    function loadFilterOptions() {
        axios.get('/api/classes').then(res => {
            const sel = document.getElementById('filterClass');
            if (!sel) return;
            (res.data.data || res.data).forEach(c => sel.innerHTML += `<option value="${c.id}">${escapeHtml(c.class_name || c.name)}</option>`);
        }).catch(err => {});

        axios.get('/api/subjects').then(res => {
            const sel = document.getElementById('filterSubject');
            if (!sel) return;
            (res.data.data || res.data).forEach(s => sel.innerHTML += `<option value="${s.id}">${escapeHtml(s.name)}</option>`);
        }).catch(err => {});
    }

    window.deleteHomework = function(id) {
        if (confirm('Are you sure you want to delete this?')) {
            axios.delete(`/api/homework/${id}`)
                 .then(() => loadHomework(currentPage))
                 .catch(err => {
                     if (err.response && err.response.status === 403) alert("Access Denied: You cannot delete this assignment.");
                     else alert("An error occurred while deleting.");
                 });
        }
    };

    function debounceLoad() { 
        clearTimeout(searchTimer); 
        searchTimer = setTimeout(() => loadHomework(1), 500); 
    }

    function updatePagination(meta, page) {
        if (!meta) return;
        currentPage = page;
        document.getElementById('page-info').innerText = `Page ${meta.current_page} of ${meta.last_page}`;
        document.getElementById('prevBtn').disabled = (page === 1);
        document.getElementById('nextBtn').disabled = (page === meta.last_page);
        document.getElementById('prevBtn').onclick = () => loadHomework(page - 1);
        document.getElementById('nextBtn').onclick = () => loadHomework(page + 1);
    }

    window.openModal = function() {
        document.getElementById('homeworkModal').classList.remove('hidden');
        document.getElementById('homeworkId').value = '';
        document.getElementById('modalTitle').innerText = 'Assign New Homework';
        document.getElementById('submitBtn').innerText = 'Assign Homework';
        document.getElementById('homeworkForm').reset();
        document.querySelectorAll('.text-red-500').forEach(el => el.classList.add('hidden'));
        ['classId', 'subjectId'].forEach(id => { if (document.getElementById(id)) document.getElementById(id).value = ''; });
        if (document.getElementById('teacherId')) document.getElementById('teacherId').value = '';
    };

    window.closeModal = function() { 
        document.getElementById('homeworkModal').classList.add('hidden'); 
    };
    
    function resetFilters() {
        document.getElementById('globalSearch').value = '';
        const classFilter = document.getElementById('filterClass');
        const subjectFilter = document.getElementById('filterSubject');
        if (classFilter) classFilter.value = '';
        if (subjectFilter) subjectFilter.value = '';
        loadHomework(1);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/curriculum/homework.blade.php ENDPATH**/ ?>