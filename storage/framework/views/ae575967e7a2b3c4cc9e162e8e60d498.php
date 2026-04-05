

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">👪 Parents Directory</h2>
            <p class="text-sm text-gray-500">Manage parent profiles, contact details, and linked students.</p>
        </div>
        <div class="flex gap-2">
            <div class="relative">
                <input type="text" id="search" placeholder="Search by name or phone..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none w-64 shadow-sm"
                    onkeyup="debounceSearch()">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            <div id="admin-add-btn" class="hidden">
                <button onclick="openModal()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow flex items-center transition transform hover:-translate-y-0.5">
                    <i class="fas fa-plus mr-2"></i> Add Parent
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Parent Name</th>
                    <th class="px-6 py-4">Phone / Email</th>
                    <th class="px-6 py-4">Linked Children</th>
                    <th class="px-6 py-4">Address</th>
                    <th id="actions-header" class="px-6 py-4 text-right hidden">Actions</th>
                </tr>
            </thead>
            <tbody id="parent-list" class="divide-y divide-gray-100 text-sm">
                <tr><td colspan="5" class="p-8 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i> Loading...<\/td><\/tr>
            </tbody>
        </table>
        
        <div class="p-4 bg-gray-50 border-t flex justify-between items-center" id="pagination-controls">
            <button id="prevBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50 shadow-sm hover:bg-gray-50" disabled>Previous</button>
            <span id="page-info" class="text-xs text-gray-500 font-medium">Page 1</span>
            <button id="nextBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50 shadow-sm hover:bg-gray-50" disabled>Next</button>
        </div>
    </div>
</div>

<div id="parentModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl transform transition-all m-4 my-8">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <h3 class="font-bold text-xl text-gray-800">Add New Parent</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="p-8 max-h-[80vh] overflow-y-auto custom-scrollbar">
            <form id="parentForm">
                
                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2">Parent Details</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Relationship</label>
                        <select name="relationship" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Guardian">Guardian</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Primary Phone <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Occupation</label>
                        <input type="text" name="occupation" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Address</label>
                    <textarea name="address" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500 resize-none" rows="2"></textarea>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Linked Children</h4>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Search & Add Students</label>
                    <div class="relative">
                        <input type="text" id="create_student_search" placeholder="Type student name to search..." 
                               class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" 
                               autocomplete="off" oninput="searchStudents(this.value, 'create')">
                        <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                        <div id="create_student_list" class="absolute z-20 w-full bg-white border border-gray-200 rounded-lg shadow-xl max-h-48 overflow-y-auto hidden mt-1"></div>
                    </div>
                    
                    <div id="create_selected_students" class="flex flex-wrap gap-2 mt-3 empty:hidden p-2 bg-gray-50 rounded-lg border border-gray-100 min-h-[40px]"></div>
                    
                    <div id="create_hidden_student_inputs"></div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Login Credentials</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email (Login ID) <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                </div>

                <div class="pt-6 mt-6 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md transition transform active:scale-95">Create Parent</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editParentModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl transform transition-all m-4 my-8">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <h3 class="font-bold text-xl text-gray-800">Update Parent Profile</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="p-8 max-h-[80vh] overflow-y-auto custom-scrollbar">
            <form id="editParentForm">
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="id" id="edit_parentId">
                
                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2">Parent Details</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" id="edit_fullName" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Relationship</label>
                        <select name="relationship" id="edit_relationship" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Guardian">Guardian</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Primary Phone <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" id="edit_phone" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Occupation</label>
                        <input type="text" name="occupation" id="edit_occupation" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Address</label>
                    <textarea name="address" id="edit_address" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500 resize-none" rows="2"></textarea>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Linked Children</h4>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Search & Add Students</label>
                    <div class="relative">
                        <input type="text" id="edit_student_search" placeholder="Type student name to search..." 
                               class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" 
                               autocomplete="off" oninput="searchStudents(this.value, 'edit')">
                        <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                        <div id="edit_student_list" class="absolute z-20 w-full bg-white border border-gray-200 rounded-lg shadow-xl max-h-48 overflow-y-auto hidden mt-1"></div>
                    </div>
                    
                    <div id="edit_selected_students" class="flex flex-wrap gap-2 mt-3 empty:hidden p-2 bg-gray-50 rounded-lg border border-gray-100 min-h-[40px]"></div>
                    <div id="edit_hidden_student_inputs"></div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Login Security</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="edit_email" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">New Password <span class="text-gray-400 font-normal lowercase">(Leave blank to keep)</span></label>
                        <input type="password" name="password" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="pt-6 mt-6 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold shadow-md hover:bg-indigo-700 transition transform active:scale-95">Update Parent</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const SCHOOL_TOKEN = localStorage.getItem('school_token');
    const USER_INFO = localStorage.getItem('user_info');
    
    let API_TOKEN = '';
    let currentUserRole = 0;
    let isAdmin = false;
    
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
        }
        loadParents();
    }
    
    let currentPage = 1;
    let searchTimer;
    let parentsData = [];
    let selectedStudentsCreate = [];
    let selectedStudentsEdit = [];
    let studentSearchTimer;

    document.addEventListener('DOMContentLoaded', () => {
        if (!isAdmin) {
            loadParents();
        }
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.relative')) {
                document.getElementById('create_student_list')?.classList.add('hidden');
                document.getElementById('edit_student_list')?.classList.add('hidden');
            }
        });
    });

    function loadParents(page = 1, query = '') {
        const list = document.getElementById('parent-list');
        list.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i><\/td><\/tr>';

        axios.get(`/api/parents?page=${page}&search=${query}`)
            .then(res => {
                list.innerHTML = '';
                parentsData = res.data.data;
                const meta = res.data.meta;

                if (!parentsData || parentsData.length === 0) {
                    list.innerHTML = '<td><td colspan="5" class="p-8 text-center text-gray-400">No parents found.<\/td><\/tr>';
                    return;
                }

                if (meta) {
                    currentPage = meta.current_page;
                    document.getElementById('page-info').innerText = `Page ${meta.current_page} of ${meta.last_page}`;
                    document.getElementById('prevBtn').disabled = (meta.current_page === 1);
                    document.getElementById('nextBtn').disabled = (meta.current_page === meta.last_page);
                    document.getElementById('prevBtn').onclick = () => loadParents(currentPage - 1, query);
                    document.getElementById('nextBtn').onclick = () => loadParents(currentPage + 1, query);
                }

                parentsData.forEach(p => {
                    const parentName = p.user?.name || p.user?.full_name || 'Unknown Parent';
                    const parentEmail = p.user?.email || 'No email';
                    const initial = parentName.charAt(0).toUpperCase();
                    
                    let childrenNames = '-';
                    if (p.students && p.students.length > 0) {
                        childrenNames = p.students.map(s => {
                            const childName = s.user?.name || s.user?.full_name || s.full_name || `Student #${s.id}`;
                            return `<span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-[10px] font-bold">${escapeHtml(childName)}</span>`;
                        }).join(' ');
                    }

                    let actionButtons = '';
                    if (isAdmin) {
                        actionButtons = `
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick="openEditModal(${p.id})" class="text-indigo-600 hover:bg-indigo-50 px-2 py-1 rounded transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteParent(${p.id})" class="text-red-500 hover:bg-red-50 px-2 py-1 rounded transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                             <\/td>
                        `;
                    }

                    list.innerHTML += `
                        <tr class="hover:bg-gray-50 transition border-b border-gray-50 last:border-0 group">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold mr-3 border border-emerald-200">${escapeHtml(initial)}</div>
                                    <div class="font-bold text-gray-800">${escapeHtml(parentName)}</div>
                                </div>
                             <\/td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-700"><i class="fas fa-phone text-gray-400 text-xs mr-1"></i> ${escapeHtml(p.phone || '-')}</div>
                                <div class="text-xs text-gray-500 mt-1"><i class="fas fa-envelope text-gray-400 text-xs mr-1"></i> ${escapeHtml(parentEmail)}</div>
                             <\/td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">${childrenNames}</div>
                             <\/td>
                            <td class="px-6 py-4 text-gray-500 text-xs max-w-[150px] truncate" title="${escapeHtml(p.address || '')}">
                                ${escapeHtml(p.address || '-')}
                             <\/td>
                            ${actionButtons}
                         </tr>
                    `;
                });
            })
            .catch(() => {
                list.innerHTML = '<tr><td colspan="5" class="p-8 text-center text-red-500 font-bold">Failed to load parents.<\/td><\/tr>';
            });
    }

    function searchStudents(query, mode) {
        clearTimeout(studentSearchTimer);
        const list = document.getElementById(`${mode}_student_list`);
        
        if (query.length < 2) {
            list.classList.add('hidden');
            return;
        }

        studentSearchTimer = setTimeout(() => {
            axios.get(`/api/students?search=${query}`)
                .then(res => {
                    const students = res.data.data ? res.data.data : res.data;
                    list.innerHTML = '';
                    list.classList.remove('hidden');
                    
                    if (!students || students.length === 0) {
                        list.innerHTML = '<div class="p-3 text-gray-500 text-xs text-center">No students found</div>';
                    } else {
                        students.forEach(student => {
                            const displayName = student.user?.name || student.user?.full_name || student.full_name || 'Unknown Student';
                            const email = student.user?.email || student.email || '';
                            
                            const div = document.createElement('div');
                            div.className = 'p-3 hover:bg-indigo-50 cursor-pointer text-sm border-b last:border-0 text-gray-700 flex justify-between items-center transition';
                            div.innerHTML = `<span class="font-bold">${escapeHtml(displayName)}</span> <span class="text-xs text-gray-400">${escapeHtml(email)}</span>`;
                            div.onclick = () => selectStudent(student, mode, displayName);
                            list.appendChild(div);
                        });
                    }
                });
        }, 300);
    }

    function selectStudent(student, mode, displayName) {
        const selectedArr = mode === 'create' ? selectedStudentsCreate : selectedStudentsEdit;
        
        if (!selectedArr.find(s => s.id === student.id)) {
            selectedArr.push({
                id: student.id,
                name: displayName
            });
            renderSelectedStudents(mode);
        }
        
        document.getElementById(`${mode}_student_search`).value = '';
        document.getElementById(`${mode}_student_list`).classList.add('hidden');
    }

    function removeStudent(id, mode) {
        if (mode === 'create') {
            selectedStudentsCreate = selectedStudentsCreate.filter(s => s.id !== id);
        } else {
            selectedStudentsEdit = selectedStudentsEdit.filter(s => s.id !== id);
        }
        renderSelectedStudents(mode);
    }

    function renderSelectedStudents(mode) {
        const container = document.getElementById(`${mode}_selected_students`);
        const hiddenContainer = document.getElementById(`${mode}_hidden_student_inputs`);
        const selectedArr = mode === 'create' ? selectedStudentsCreate : selectedStudentsEdit;

        container.innerHTML = '';
        hiddenContainer.innerHTML = '';

        if (selectedArr.length === 0) {
            container.innerHTML = '<span class="text-xs text-gray-400 italic p-1">No children selected yet.</span>';
            return;
        }

        selectedArr.forEach(student => {
            container.innerHTML += `
                <div class="bg-white border border-indigo-200 shadow-sm text-indigo-700 px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2">
                    <i class="fas fa-user-graduate text-indigo-400"></i> ${escapeHtml(student.name)}
                    <button type="button" onclick="removeStudent(${student.id}, '${mode}')" class="text-gray-300 hover:text-red-500 ml-1 focus:outline-none transition">
                        <i class="fas fa-times-circle text-sm"></i>
                    </button>
                </div>
            `;
            hiddenContainer.innerHTML += `<input type="hidden" name="student_ids[]" value="${student.id}">`;
        });
    }

    if (isAdmin) {
        window.openModal = function() { 
            document.getElementById('parentModal').classList.remove('hidden'); 
            document.getElementById('parentForm').reset(); 
            selectedStudentsCreate = [];
            renderSelectedStudents('create');
        };
        
        window.closeModal = function() { 
            document.getElementById('parentModal').classList.add('hidden'); 
        };

        window.openEditModal = function(id) {
            const parent = parentsData.find(p => p.id == id);
            if (!parent) return;
            
            document.getElementById('edit_parentId').value = parent.id;
            document.getElementById('edit_fullName').value = parent.user?.name || parent.user?.full_name || '';
            document.getElementById('edit_phone').value = parent.phone || '';
            document.getElementById('edit_email').value = parent.user?.email || '';
            document.getElementById('edit_occupation').value = parent.occupation || '';
            document.getElementById('edit_address').value = parent.address || '';
            document.getElementById('edit_relationship').value = parent.relationship || 'Father';
            
            selectedStudentsEdit = [];
            if (parent.students && parent.students.length > 0) {
                parent.students.forEach(student => {
                    selectedStudentsEdit.push({
                        id: student.id,
                        name: student.user?.name || student.user?.full_name || student.full_name || `Student #${student.id}`
                    });
                });
            }
            renderSelectedStudents('edit');

            document.getElementById('editParentModal').classList.remove('hidden');
        };

        window.closeEditModal = function() { 
            document.getElementById('editParentModal').classList.add('hidden'); 
        };

        document.getElementById('parentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true; btn.innerText = 'Saving...';
            
            const data = Object.fromEntries(new FormData(this));
            data.student_ids = selectedStudentsCreate.map(s => s.id);

            axios.post('/api/parents', data)
                .then(() => {
                    alert('Parent Created Successfully');
                    closeModal();
                    loadParents(currentPage);
                })
                .catch(err => {
                    alert(err.response?.data?.message || 'Error saving data');
                })
                .finally(() => { btn.disabled = false; btn.innerText = 'Create Parent'; });
        });

        document.getElementById('editParentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true; btn.innerText = 'Updating...';
            
            const id = document.getElementById('edit_parentId').value;
            const data = Object.fromEntries(new FormData(this));
            data.student_ids = selectedStudentsEdit.map(s => s.id);
            
            axios.put(`/api/parents/${id}`, data)
                .then(() => {
                    alert('Parent Profile Updated');
                    closeEditModal();
                    loadParents(currentPage);
                })
                .catch(err => {
                    alert(err.response?.data?.message || 'Error updating data');
                })
                .finally(() => { btn.disabled = false; btn.innerText = 'Update Parent'; });
        });

        window.deleteParent = function(id) {
            if (confirm('Are you sure? This will delete the parent profile and their login access.')) {
                axios.delete(`/api/parents/${id}`).then(() => loadParents(currentPage));
            }
        };
    }

    function debounceSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            const query = document.getElementById('search').value;
            loadParents(1, query);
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
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/staff/parents.blade.php ENDPATH**/ ?>