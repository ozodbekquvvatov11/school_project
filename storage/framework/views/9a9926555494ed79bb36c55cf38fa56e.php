

<?php $__env->startSection('content'); ?>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">👨‍🏫 Teachers Directory</h2>
            <p class="text-sm text-gray-500">Manage teaching staff and assignments.</p>
        </div>
        <div class="flex gap-2">
            <div class="relative">
                <input type="text" id="search" placeholder="Search by name..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none w-64"
                    onkeyup="debounceSearch()">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            <div id="admin-add-btn" class="hidden">
                <button onclick="openModal()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow flex items-center transition">
                    <i class="fas fa-plus mr-2"></i> Add Teacher
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Name / Email</th>
                    <th class="px-6 py-4">Qualification</th>
                    <th class="px-6 py-4">Phone</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th id="actions-header" class="px-6 py-4 text-right hidden">Actions</th>
                </tr>
            </thead>
            <tbody id="teacher-list" class="divide-y divide-gray-100 text-sm">
                <tr><td colspan="5" class="p-8 text-center text-gray-400">Loading teachers...<\/td><\/tr>
            </tbody>
        </table>
        
        <div class="p-4 bg-gray-50 border-t flex justify-between items-center" id="pagination-controls">
            <button id="prevBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50" disabled>Previous</button>
            <span id="page-info" class="text-xs text-gray-500">Page 1</span>
            <button id="nextBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50" disabled>Next</button>
        </div>
    </div>

</div>

<div id="teacherModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-3xl shadow-2xl transform transition-all m-4">
        
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <h3 class="font-bold text-xl text-gray-800">Add New Teacher</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
        </div>

        <div class="p-8 max-h-[75vh] overflow-y-auto custom-scrollbar">
            <form id="teacherForm" enctype="multipart/form-data">
                
                <div class="flex flex-col items-center justify-center mb-8">
                    <div class="relative group">
                        <div class="w-28 h-28 rounded-full bg-gray-100 border-4 border-white shadow-md flex items-center justify-center overflow-hidden" id="create_image-preview-box">
                            <i class="fas fa-user-tie text-gray-300 text-4xl" id="create_placeholder-icon"></i>
                            <img src="" id="create_image-preview" class="w-full h-full object-cover hidden">
                        </div>
                        <label for="create_avatarInput" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-2.5 rounded-full shadow-lg cursor-pointer hover:bg-indigo-700 transition transform hover:scale-110 border-2 border-white">
                            <i class="fas fa-camera text-sm"></i>
                        </label>
                        <input type="file" name="avatar" id="create_avatarInput" class="hidden" accept="image/*" onchange="previewImage(event, 'create')">
                    </div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2">Personal Information</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone</label>
                        <input type="text" name="phone" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Qualification</label>
                        <input type="text" name="qualification" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. MSc Mathematics">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Joining Date</label>
                        <input type="date" name="joining_date" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="on_leave">On Leave</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Address</label>
                        <input type="text" name="address" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Bio / Biography</label>
                    <textarea name="bio" rows="3" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none resize-none" placeholder="Brief introduction about the teacher..."></textarea>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Academic Information</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Subjects Taught</label>
                        <select name="subjects" id="subjectSelect" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" multiple>
                        </select>
                        <p class="text-[10px] text-gray-400 mt-1">Hold Ctrl/Cmd to select multiple subjects</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Classes Taught</label>
                        <select name="classes_taught" id="classSelect" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" multiple>
                        </select>
                        <p class="text-[10px] text-gray-400 mt-1">Hold Ctrl/Cmd to select multiple classes</p>
                    </div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Login Credentials</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                </div>

                <div class="pt-6 mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-bold">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md">Save Teacher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editTeacherModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-3xl shadow-2xl transform transition-all m-4">
        
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <h3 class="font-bold text-xl text-gray-800">Edit Teacher</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
        </div>

        <div class="p-8 max-h-[75vh] overflow-y-auto custom-scrollbar">
            <form id="editTeacherForm" enctype="multipart/form-data">
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="id" id="edit_teacherId">

                <div class="flex flex-col items-center justify-center mb-8">
                    <div class="relative group">
                        <img src="" id="edit_image-preview" class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-md bg-gray-100">
                        <label for="edit_avatarInput" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-2.5 rounded-full shadow-lg cursor-pointer hover:bg-indigo-700 transition">
                            <i class="fas fa-camera text-sm"></i>
                        </label>
                        <input type="file" name="avatar" id="edit_avatarInput" class="hidden" accept="image/*" onchange="previewImage(event, 'edit')">
                    </div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2">Personal Information</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" id="edit_fullName" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone</label>
                        <input type="text" name="phone" id="edit_phone" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Qualification</label>
                        <input type="text" name="qualification" id="edit_qualification" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Joining Date</label>
                        <input type="date" name="joining_date" id="edit_joining_date" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Status</label>
                        <select name="status" id="edit_status" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="on_leave">On Leave</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Address</label>
                        <input type="text" name="address" id="edit_address" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Bio / Biography</label>
                    <textarea name="bio" id="edit_bio" rows="3" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none resize-none"></textarea>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Academic Information</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Subjects Taught</label>
                        <select name="subjects" id="edit_subjectSelect" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" multiple>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Classes Taught</label>
                        <select name="classes_taught" id="edit_classSelect" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" multiple>
                        </select>
                    </div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Login Credentials</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="edit_email" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password <span class="text-gray-400 font-normal lowercase">(leave blank to keep)</span></label>
                        <input type="password" name="password" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="New password">
                    </div>
                </div>

                <div class="pt-6 mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-bold">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md">Update Teacher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    const SCHOOL_TOKEN = localStorage.getItem('school_token');
    const USER_INFO = localStorage.getItem('user_info');
    
    let API_TOKEN = '';
    let currentUserRole = 0;
    let isAdmin = false;
    let tomSelectSubjects = null;
    let tomSelectClasses = null;
    let editTomSelectSubjects = null;
    let editTomSelectClasses = null;
    
    if (SCHOOL_TOKEN && SCHOOL_TOKEN.length >= 40) {
        API_TOKEN = SCHOOL_TOKEN;
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + API_TOKEN;
    }
    
    if (USER_INFO) {
        try {
            const userData = JSON.parse(USER_INFO);
            currentUserRole = userData.role_id || 0;
            isAdmin = (currentUserRole === 1);
        } catch (e) {}
    }
    
    if (!USER_INFO && API_TOKEN) {
        axios.get('/api/user')
            .then(res => {
                const user = res.data;
                currentUserRole = user.role_id || 0;
                isAdmin = (currentUserRole === 1);
                localStorage.setItem('user_info', JSON.stringify(user));
                initializeUI();
            })
            .catch(() => {
                window.location.href = '/login';
            });
    } else {
        initializeUI();
    }
    
    function initializeUI() {
        if (isAdmin) {
            document.getElementById('admin-add-btn')?.classList.remove('hidden');
            document.getElementById('actions-header')?.classList.remove('hidden');
            loadSubjectsAndClasses();
        }
        loadTeachers();
    }
    
    function loadSubjectsAndClasses() {
        axios.get('/api/subjects').then(res => {
            const subjects = res.data.data || res.data;
            const subjectSelect = document.getElementById('subjectSelect');
            subjectSelect.innerHTML = '';
            subjects.forEach(s => {
                subjectSelect.innerHTML += `<option value="${s.name}">${escapeHtml(s.name)}</option>`;
            });
            
            tomSelectSubjects = new TomSelect('#subjectSelect', {
                plugins: ['remove_button'],
                create: true,
                maxItems: null
            });
            
            const editSubjectSelect = document.getElementById('edit_subjectSelect');
            editSubjectSelect.innerHTML = '';
            subjects.forEach(s => {
                editSubjectSelect.innerHTML += `<option value="${s.name}">${escapeHtml(s.name)}</option>`;
            });
            editTomSelectSubjects = new TomSelect('#edit_subjectSelect', {
                plugins: ['remove_button'],
                create: true,
                maxItems: null
            });
        });
        
        axios.get('/api/classes').then(res => {
            const classes = res.data.data || res.data;
            const classSelect = document.getElementById('classSelect');
            classSelect.innerHTML = '';
            classes.forEach(c => {
                const name = c.class_name || c.name;
                classSelect.innerHTML += `<option value="${name}">${escapeHtml(name)}</option>`;
            });
            
            tomSelectClasses = new TomSelect('#classSelect', {
                plugins: ['remove_button'],
                create: true,
                maxItems: null
            });
            
            const editClassSelect = document.getElementById('edit_classSelect');
            editClassSelect.innerHTML = '';
            classes.forEach(c => {
                const name = c.class_name || c.name;
                editClassSelect.innerHTML += `<option value="${name}">${escapeHtml(name)}</option>`;
            });
            editTomSelectClasses = new TomSelect('#edit_classSelect', {
                plugins: ['remove_button'],
                create: true,
                maxItems: null
            });
        });
    }
    
    let currentPage = 1;
    let searchTimer;
    let teachersData = [];

    function loadTeachers(page = 1, query = '') {
        const list = document.getElementById('teacher-list');
        list.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i><\/td><\/tr>';

        axios.get(`/api/teachers?page=${page}&search=${query}`)
            .then(res => {
                list.innerHTML = '';
                teachersData = res.data.data;
                const meta = res.data.meta;

                if (!teachersData || teachersData.length === 0) {
                    list.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-gray-400">No teachers found.<\/td><\/tr>';
                    return;
                }

                if (meta) {
                    currentPage = meta.current_page;
                    document.getElementById('page-info').innerText = `Page ${meta.current_page} of ${meta.last_page}`;
                    document.getElementById('prevBtn').disabled = (meta.current_page === 1);
                    document.getElementById('nextBtn').disabled = (meta.current_page === meta.last_page);
                    document.getElementById('prevBtn').onclick = () => loadTeachers(currentPage - 1, query);
                    document.getElementById('nextBtn').onclick = () => loadTeachers(currentPage + 1, query);
                }

                teachersData.forEach(t => {
                    const initial = t.full_name ? t.full_name.charAt(0).toUpperCase() : 'T';
                    const isActive = t.status === 'active' || t.status === 1 || t.is_active || true;
                    const statusClass = isActive ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                    const statusText = isActive ? 'Active' : 'Inactive';
                    
                    let actionButtons = '';
                    if (isAdmin) {
                        actionButtons = `
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick="openEditModal(${t.id})" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-lg transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteTeacher(${t.id})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                             <\/td>
                        `;
                    }

                    list.innerHTML += `
                        <tr class="hover:bg-gray-50 transition group border-b border-gray-50 last:border-0">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold mr-3">${escapeHtml(initial)}</div>
                                    <div>
                                        <div class="font-bold text-gray-800">${escapeHtml(t.full_name || 'Unknown')}</div>
                                        <div class="text-xs text-gray-500">${escapeHtml(t.email || '-')}</div>
                                    </div>
                                </div>
                              <\/td>
                            <td class="px-6 py-4 text-gray-700">${escapeHtml(t.qualification || '-')}<\/td>
                            <td class="px-6 py-4 text-gray-600">${escapeHtml(t.phone || '-')}<\/td>
                            <td class="px-6 py-4 text-center"><span class="${statusClass} text-xs px-2 py-1 rounded-full font-bold">${escapeHtml(statusText)}</span><\/td>
                            ${actionButtons}
                         </tr>
                    `;
                });
            })
            .catch(() => {
                list.innerHTML = `<tr><td colspan="5" class="p-8 text-center text-red-500 font-bold">Error loading data<\/td><\/tr>`;
            });
    }

    if (isAdmin) {
        document.getElementById('teacherForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true; btn.innerText = 'Saving...';

            const formData = new FormData(this);
            
            const subjects = tomSelectSubjects.getValue();
            const classes = tomSelectClasses.getValue();
            if (subjects && subjects.length) {
                subjects.forEach(sub => formData.append('subjects[]', sub));
            }
            if (classes && classes.length) {
                classes.forEach(cls => formData.append('classes_taught[]', cls));
            }

            axios.post('/api/teachers', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
            .then(() => {
                alert('Teacher Saved Successfully');
                closeModal();
                loadTeachers();
            })
            .catch(err => {
                let msg = 'Failed to save.';
                if (err.response?.data?.errors) {
                    const errors = err.response.data.errors;
                    msg = Object.values(errors).flat().join('\n');
                } else if (err.response?.data?.message) {
                    msg = err.response.data.message;
                }
                alert(msg);
            })
            .finally(() => {
                btn.disabled = false; btn.innerText = 'Save Teacher';
            });
        });

        document.getElementById('editTeacherForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true; btn.innerText = 'Updating...';

            const id = document.getElementById('edit_teacherId').value;

            if (!id || id === 'undefined' || id === "") {
                alert('Error: Teacher ID is missing. Please refresh the page.');
                btn.disabled = false;
                btn.innerText = 'Update Teacher';
                return;
            }

            const formData = new FormData(this);
            
            const subjects = editTomSelectSubjects.getValue();
            const classes = editTomSelectClasses.getValue();
            if (subjects && subjects.length) {
                subjects.forEach(sub => formData.append('subjects[]', sub));
            }
            if (classes && classes.length) {
                classes.forEach(cls => formData.append('classes_taught[]', cls));
            }

            axios.post(`/api/teachers/${id}`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
            .then(() => {
                alert('Teacher Updated Successfully');
                closeEditModal();
                loadTeachers(currentPage);
            })
            .catch(err => {
                let msg = 'Failed to update.';
                if (err.response?.data?.errors) {
                    const errors = err.response.data.errors;
                    msg = Object.values(errors).flat().join('\n');
                } else if (err.response?.data?.message) {
                    msg = err.response.data.message;
                }
                alert(msg);
            })
            .finally(() => {
                btn.disabled = false; btn.innerText = 'Update Teacher';
            });
        });

        window.deleteTeacher = function(id) {
            if (confirm('Are you sure? This will delete the teacher and their login access.')) {
                axios.delete(`/api/teachers/${id}`)
                    .then(() => loadTeachers(currentPage))
                    .catch(() => alert('Failed to delete teacher.'));
            }
        };

        window.openModal = function() {
            document.getElementById('teacherModal').classList.remove('hidden');
            document.getElementById('teacherForm').reset();
            document.getElementById('create_image-preview').classList.add('hidden');
            document.getElementById('create_placeholder-icon').classList.remove('hidden');
            if (tomSelectSubjects) tomSelectSubjects.clear();
            if (tomSelectClasses) tomSelectClasses.clear();
        };

        window.closeModal = function() {
            document.getElementById('teacherModal').classList.add('hidden');
        };

        window.previewImage = function(event, mode) {
            const file = event.target.files[0];
            const targetPrevId = mode === 'edit' ? 'edit_image-preview' : 'create_image-preview';
            const iconId = 'create_placeholder-icon';
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(targetPrevId).src = e.target.result;
                    document.getElementById(targetPrevId).classList.remove('hidden');
                    if (mode === 'create') document.getElementById(iconId).classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        };

        window.openEditModal = function(id) {
            const teacher = teachersData.find(t => t.id == id);
            
            if (!teacher) {
                alert("Error: Could not load teacher details. Please refresh.");
                return;
            }

            document.getElementById('editTeacherModal').classList.remove('hidden');
            document.getElementById('editTeacherForm').reset();
            
            document.getElementById('edit_teacherId').value = teacher.id;
            document.getElementById('edit_fullName').value = teacher.full_name || '';
            document.getElementById('edit_phone').value = teacher.phone || '';
            document.getElementById('edit_qualification').value = teacher.qualification || '';
            document.getElementById('edit_email').value = teacher.email || '';
            document.getElementById('edit_joining_date').value = teacher.joining_date || '';
            document.getElementById('edit_status').value = teacher.status || 'active';
            document.getElementById('edit_address').value = teacher.address || '';
            document.getElementById('edit_bio').value = teacher.bio || '';
            
            const imgPrev = document.getElementById('edit_image-preview');
            imgPrev.src = teacher.avatar ? `/storage/${teacher.avatar}` : 'https://via.placeholder.com/150?text=No+Img';
            
            if (teacher.subjects) {
                let subjects = teacher.subjects;
                if (typeof subjects === 'string') subjects = JSON.parse(subjects);
                if (editTomSelectSubjects) editTomSelectSubjects.setValue(subjects);
            }
            if (teacher.classes_taught) {
                let classes = teacher.classes_taught;
                if (typeof classes === 'string') classes = JSON.parse(classes);
                if (editTomSelectClasses) editTomSelectClasses.setValue(classes);
            }
        };

        window.closeEditModal = function() {
            document.getElementById('editTeacherModal').classList.add('hidden');
        };
    }

    function debounceSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            const query = document.getElementById('search').value;
            loadTeachers(1, query);
        }, 500);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .ts-control { border-radius: 0.5rem !important; border-color: #d1d5db !important; }
    .ts-dropdown { border-radius: 0.5rem !important; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/staff/teachers.blade.php ENDPATH**/ ?>