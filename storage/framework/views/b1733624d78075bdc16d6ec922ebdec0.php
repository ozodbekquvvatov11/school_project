

<?php $__env->startSection('content'); ?>

<div class="max-w-[98%] mx-auto px-4 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">🎓 Student Directory</h2>
            <p class="text-sm text-gray-500">Manage student records, details, and passwords.</p>
        </div>
        <div class="flex gap-2">
            <div class="relative">
                <input type="text" id="search" placeholder="Search students..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none w-64 shadow-sm"
                    onkeyup="debounceSearch()">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <div id="admin-add-btn" class="hidden">
                <button onclick="openCreateModal()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow flex items-center transition transform hover:-translate-y-0.5">
                    <i class="fas fa-plus mr-2"></i> Add Student
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Student Name</th>
                    <th class="px-6 py-4">Class / Section</th>
                    <th class="px-6 py-4">Bio Info</th>
                    <th class="px-6 py-4">Contact</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th id="actions-header" class="px-6 py-4 text-right hidden">Actions</th>
                </tr>
            </thead>
            <tbody id="student-list" class="divide-y divide-gray-100 text-sm">
                <tr><td colspan="6" class="p-8 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i> Loading...<\/td><\/tr>
            </tbody>
        </table>
        
        <div class="p-4 bg-gray-50 border-t flex justify-between items-center" id="pagination-controls">
            <button id="prevBtn" onclick="changePage(-1)" class="px-3 py-1 bg-white border rounded text-xs font-bold shadow-sm disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 transition" disabled>Previous</button>
            <span id="page-info" class="text-xs text-gray-500 font-medium">Page 1</span>
            <button id="nextBtn" onclick="changePage(1)" class="px-3 py-1 bg-white border rounded text-xs font-bold shadow-sm disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 transition" disabled>Next</button>
        </div>
    </div>
</div>

<div id="createStudentModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-4xl shadow-2xl transform transition-all m-4 my-8">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <h3 class="font-bold text-xl text-gray-800">Add New Student & Parent</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="p-8 max-h-[75vh] overflow-y-auto custom-scrollbar">
            <form id="createStudentForm" enctype="multipart/form-data">
                
                <div class="flex flex-col items-center justify-center mb-8">
                    <div class="relative group">
                        <div class="w-28 h-28 rounded-full bg-gray-100 border-4 border-white shadow-md flex items-center justify-center overflow-hidden" id="create_image-preview-box">
                            <i class="fas fa-user text-gray-300 text-4xl" id="create_placeholder-icon"></i>
                            <img src="" id="create_image-preview" class="w-full h-full object-cover hidden">
                        </div>
                        <label for="create_avatarInput" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-2.5 rounded-full shadow-lg cursor-pointer hover:bg-indigo-700 transition transform hover:scale-110 border-2 border-white">
                            <i class="fas fa-camera text-sm"></i>
                        </label>
                        <input type="file" name="avatar" id="create_avatarInput" class="hidden" accept="image/*" onchange="previewImage(event, 'create')">
                    </div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2">Student Personal Info</h4>
                
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Student Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. John Doe" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Date of Birth <span class="text-red-500">*</span></label>
                        <input type="date" name="birth_date" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Gender <span class="text-red-500">*</span></label>
                        <select name="gender" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Student Phone</label>
                        <input type="text" name="phone" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Home Address</label>
                    <textarea name="address" rows="2" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none resize-none"></textarea>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Academic Info</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="relative">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Class</label>
                        <input type="text" id="create_class_display" placeholder="Type to search class..." 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" 
                               autocomplete="off" oninput="searchClasses(this.value, 'create')">
                        <input type="hidden" name="school_class_id" id="create_class_id">
                        <div id="create_class_list" class="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-xl max-h-48 overflow-y-auto hidden mt-1"></div>
                    </div>
                    <div class="relative">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Section</label>
                        <select name="section_id" id="create_section_id" class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none" disabled>
                            <option value="">Select Class First</option>
                        </select>
                    </div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Student Login Credentials</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Student Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Student Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                </div>

                <div class="bg-teal-50 rounded-xl p-6 border border-teal-100 mb-6">
                    <h4 class="text-teal-700 font-bold uppercase text-sm tracking-wider mb-4 border-b border-teal-200 pb-2">
                        <i class="fas fa-user-friends mr-2"></i>Parent / Guardian Account
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Parent Full Name</label>
                            <input type="text" name="parent_name" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Relation</label>
                            <select name="parent_relation" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                                <option value="father">Father</option>
                                <option value="mother">Mother</option>
                                <option value="guardian">Guardian</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Parent Phone</label>
                        <input type="text" name="parent_phone" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Parent Email (Login ID)</label>
                            <input type="email" name="parent_email" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Parent Password</label>
                            <input type="password" name="parent_password" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-bold transition">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md transform active:scale-95 transition">Save Student & Parent</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editStudentModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-4xl shadow-2xl transform transition-all m-4 my-8">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <h3 class="font-bold text-xl text-gray-800">Edit Student Record</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="p-8 max-h-[75vh] overflow-y-auto custom-scrollbar">
            <form id="editStudentForm" enctype="multipart/form-data">
                <input type="hidden" name="_method" value="PUT"> 
                <input type="hidden" name="id" id="edit_id">

                <div class="flex flex-col items-center justify-center mb-8">
                    <div class="relative group">
                        <img src="" id="edit_image-preview" class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-md bg-gray-100">
                        <label for="edit_avatarInput" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-2.5 rounded-full shadow-lg cursor-pointer hover:bg-indigo-700 transition">
                            <i class="fas fa-camera text-sm"></i>
                        </label>
                        <input type="file" name="avatar" id="edit_avatarInput" class="hidden" accept="image/*" onchange="previewImage(event, 'edit')">
                    </div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2">Student Personal Info</h4>
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Student Full Name</label>
                    <input type="text" name="full_name" id="edit_full_name" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none" required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Date of Birth</label>
                        <input type="date" name="birth_date" id="edit_birth_date" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Gender</label>
                        <select name="gender" id="edit_gender" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none" required>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Student Phone</label>
                        <input type="text" name="phone" id="edit_phone" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Home Address</label>
                    <textarea name="address" id="edit_address" rows="2" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none resize-none"></textarea>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Academic Info</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="relative">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Class</label>
                        <input type="text" id="edit_class_display" placeholder="Type to search class..." 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" 
                               autocomplete="off" oninput="searchClasses(this.value, 'edit')">
                        <input type="hidden" name="school_class_id" id="edit_class_id">
                        <div id="edit_class_list" class="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-xl max-h-48 overflow-y-auto hidden mt-1"></div>
                    </div>
                    <div class="relative">
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Section</label>
                        <select name="section_id" id="edit_section_id" class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="">Select Class First</option>
                        </select>
                    </div>
                </div>

                <h4 class="text-indigo-600 font-bold uppercase text-xs tracking-wider mb-4 border-b pb-2 pt-4">Student Login Credentials</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Student Email</label>
                        <input type="email" name="email" id="edit_email" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Password <span class="text-gray-400 font-normal">(Leave blank to keep)</span></label>
                        <input type="password" name="password" class="w-full border border-gray-300 rounded-lg p-2.5 outline-none" placeholder="Change Password">
                    </div>
                </div>

                <div class="bg-teal-50 rounded-xl p-6 border border-teal-100 mb-6">
                    <h4 class="text-teal-700 font-bold uppercase text-sm tracking-wider mb-4 border-b border-teal-200 pb-2">
                        <i class="fas fa-user-friends mr-2"></i>Parent / Guardian Account
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Parent Full Name</label>
                            <input type="text" name="parent_name" id="edit_parent_name" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Relation</label>
                            <select name="parent_relation" id="edit_parent_relation" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                                <option value="father">Father</option>
                                <option value="mother">Mother</option>
                                <option value="guardian">Guardian</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Parent Phone</label>
                        <input type="text" name="parent_phone" id="edit_parent_phone" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Parent Email (Login ID)</label>
                            <input type="email" name="parent_email" id="edit_parent_email" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-teal-800 uppercase mb-1">Parent Password <span class="text-teal-600 font-normal">(Leave blank to keep)</span></label>
                            <input type="password" name="parent_password" class="w-full border border-teal-300 rounded-lg p-2.5 focus:ring-2 focus:ring-teal-500 outline-none bg-white" placeholder="Change Password">
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-bold transition">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md transform active:scale-95 transition">Update Record</button>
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
    let isAdminOrTeacher = false;
    
    if (SCHOOL_TOKEN && SCHOOL_TOKEN.length >= 40) {
        API_TOKEN = SCHOOL_TOKEN;
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + API_TOKEN;
    }
    
    if (USER_INFO) {
        try {
            const userData = JSON.parse(USER_INFO);
            currentUserRole = userData.role_id || 0;
            isAdminOrTeacher = (currentUserRole === 1 || currentUserRole === 2);
        } catch (e) {}
    }
    
    if (!USER_INFO && API_TOKEN) {
        axios.get('/api/user')
            .then(res => {
                const user = res.data;
                currentUserRole = user.role_id || 0;
                isAdminOrTeacher = (currentUserRole === 1 || currentUserRole === 2);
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
        if (isAdminOrTeacher) {
            document.getElementById('admin-add-btn')?.classList.remove('hidden');
            document.getElementById('actions-header')?.classList.remove('hidden');
        }
        loadStudents();
    }
    
    let currentPage = 1;
    let searchTimer;
    let dropdownTimer;

    document.addEventListener('DOMContentLoaded', () => {
        if (!isAdminOrTeacher) {
            loadStudents();
        }
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.relative')) {
                document.querySelectorAll('[id$="_list"]').forEach(el => el.classList.add('hidden'));
            }
        });
    });

    function searchClasses(query, mode) {
        clearTimeout(dropdownTimer);
        dropdownTimer = setTimeout(() => {
            const list = document.getElementById(`${mode}_class_list`);
            axios.get(`/api/classes?search=${query}`)
                .then(res => {
                    const data = res.data.data ? res.data.data : res.data;
                    list.innerHTML = '';
                    list.classList.remove('hidden');
                    
                    if (data.length === 0) {
                        list.innerHTML = '<div class="p-3 text-gray-500 text-xs">No classes found</div>';
                    } else {
                        data.forEach(item => {
                            const div = document.createElement('div');
                            div.className = 'p-3 hover:bg-indigo-50 cursor-pointer text-sm border-b last:border-0 text-gray-700';
                            div.innerText = item.name || item.class_name;
                            div.onclick = () => selectClass(item, mode);
                            list.appendChild(div);
                        });
                    }
                });
        }, 300);
    }

    function selectClass(item, mode) {
        document.getElementById(`${mode}_class_display`).value = item.name || item.class_name;
        document.getElementById(`${mode}_class_id`).value = item.id;
        document.getElementById(`${mode}_class_list`).classList.add('hidden');

        const sectionSelect = document.getElementById(`${mode}_section_id`);
        sectionSelect.innerHTML = '<option value="">Loading...</option>';
        sectionSelect.disabled = true;
        sectionSelect.classList.add('bg-gray-50');
        
        loadSectionsForDropdown(item.id, sectionSelect);
    }
    
    function loadSectionsForDropdown(classId, selectElement, preselectedId = null) {
        if (!classId) return;

        axios.get(`/api/sections?school_class_id=${classId}`)
            .then(res => {
                selectElement.innerHTML = '<option value="">Select Section</option>';
                const data = res.data.data ? res.data.data : res.data;
                
                if (data.length === 0) {
                    selectElement.innerHTML = '<option value="">No sections found</option>';
                } else {
                    data.forEach(s => {
                        let selected = (preselectedId && s.id == preselectedId) ? 'selected' : '';
                        selectElement.innerHTML += `<option value="${s.id}" ${selected}>${escapeHtml(s.name)}</option>`;
                    });
                    selectElement.disabled = false;
                    selectElement.classList.remove('bg-gray-50');
                }
            });
    }

    function loadStudents(page = 1, query = '') {
        const list = document.getElementById('student-list');
        list.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i> Loading...<\/td><\/tr>';

        axios.get(`/api/students?page=${page}&search=${query}`)
            .then(res => {
                list.innerHTML = '';
                const students = res.data.data; 
                const meta = res.data.meta || res.data; 

                if (!students || students.length === 0) {
                    list.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-gray-400">No students found.<\/td><\/tr>';
                    document.getElementById('page-info').innerText = 'Page 1 of 1';
                    document.getElementById('prevBtn').disabled = true;
                    document.getElementById('nextBtn').disabled = true;
                    return;
                }

                if (meta && meta.current_page) {
                    currentPage = meta.current_page;
                    const lastPage = meta.last_page || 1;
                    
                    document.getElementById('page-info').innerText = `Page ${currentPage} of ${lastPage}`;
                    document.getElementById('prevBtn').disabled = (currentPage <= 1);
                    document.getElementById('nextBtn').disabled = (currentPage >= lastPage);
                }

                students.forEach(s => {
                    let avatarHtml = s.avatar 
                        ? `<img src="/storage/${s.avatar}" class="h-10 w-10 rounded-full object-cover mr-3 border border-gray-200">`
                        : `<div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mr-3 border border-indigo-200">${escapeHtml((s.full_name || s.email).charAt(0).toUpperCase())}</div>`;
                    
                    let displayName = (s.full_name && s.full_name.trim() !== '') ? s.full_name : 'Unknown Name';
                    let birthDate = s.birth_date || '-';
                    let statusClass = (s.status === 'active') ? 'bg-green-100 text-green-700 border-green-200' : 'bg-red-100 text-red-700 border-red-200';
                    
                    let className = 'Unassigned';
                    if (s.class_info && s.class_info.class && s.class_info.class !== 'N/A') {
                        className = s.class_info.class;
                    } else if (s.school_class && s.school_class.name) {
                        className = s.school_class.name;
                    } else if (s.schoolClass && s.schoolClass.name) {
                        className = s.schoolClass.name;
                    }

                    let sectionName = 'Unassigned';
                    if (s.class_info && s.class_info.section && s.class_info.section !== 'N/A') {
                        sectionName = s.class_info.section;
                    } else if (s.section && s.section.name) {
                        sectionName = s.section.name;
                    }

                    if (sectionName.toLowerCase().startsWith('section ')) {
                        sectionName = sectionName.replace(/section /i, '');
                    }

                    let studentJson = JSON.stringify(s).replace(/"/g, '&quot;').replace(/'/g, '&#39;');

                    let actionButtons = '';
                    if (isAdminOrTeacher) {
                        actionButtons = `
                            <td class="px-6 py-4 text-right">
                                <button onclick='openEditModal(${studentJson})' class="text-indigo-600 hover:bg-indigo-50 px-2 py-1 rounded transition mr-2" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteStudent(${s.id})" class="text-red-500 hover:bg-red-50 px-2 py-1 rounded transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                             </td>
                        `;
                    }

                    list.innerHTML += `
                        <tr class="hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    ${avatarHtml}
                                    <div>
                                        <div class="font-bold text-gray-800 text-sm">${escapeHtml(displayName)}</div>
                                        <div class="text-xs text-gray-500">${escapeHtml(s.email)}</div>
                                    </div>
                                </div>
                             </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-700 text-sm">${escapeHtml(className)}</div>
                                <div class="text-xs text-gray-400">Section ${escapeHtml(sectionName)}</div>
                             </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-gray-600 capitalize mb-1"><i class="fas fa-venus-mars w-4 text-center"></i> ${escapeHtml(s.gender)}</div>
                                <div class="text-xs text-gray-500"><i class="fas fa-birthday-cake w-4 text-center"></i> ${escapeHtml(birthDate)}</div>
                             </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-gray-600 truncate max-w-[140px]" title="${escapeHtml(s.address || '')}"><i class="fas fa-map-marker-alt w-4 text-center"></i> ${escapeHtml(s.address || '-')}</div>
                                <div class="text-xs text-gray-500 mt-1"><i class="fas fa-phone w-4 text-center"></i> ${escapeHtml(s.phone || '-')}</div>
                             </td>
                            <td class="px-6 py-4 text-center">
                                <span class="border text-[10px] px-2 py-1 rounded-full font-bold uppercase ${statusClass}">${escapeHtml(s.status || 'Active')}</span>
                             </td>
                            ${actionButtons}
                         </tr>
                    `;
                });
            })
            .catch(() => {
                list.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-gray-400">Error loading data.<\/td><\/tr>';
            });
    }

    function changePage(offset) {
        const query = document.getElementById('search').value;
        const newPage = currentPage + offset;
        loadStudents(newPage, query);
    }

    if (isAdminOrTeacher) {
        window.openCreateModal = function() { 
            document.getElementById('createStudentModal').classList.remove('hidden'); 
            document.getElementById('create_class_display').value = '';
            document.getElementById('create_class_id').value = '';
            document.getElementById('create_section_id').innerHTML = '<option value="">Select Class First</option>';
            document.getElementById('create_section_id').disabled = true;
        };
        
        window.closeCreateModal = function() { 
            document.getElementById('createStudentModal').classList.add('hidden'); 
            document.getElementById('createStudentForm').reset();
            document.getElementById('create_image-preview').classList.add('hidden');
            document.getElementById('create_placeholder-icon').classList.remove('hidden');
        };

        window.openEditModal = function(student) {
            document.getElementById('editStudentModal').classList.remove('hidden');
            
            document.getElementById('edit_id').value = student.id;
            document.getElementById('edit_email').value = student.user?.email || student.email || '';
            document.getElementById('edit_full_name').value = student.user?.full_name || student.full_name || ''; 
            document.getElementById('edit_birth_date').value = student.birth_date || ''; 
            document.getElementById('edit_gender').value = student.gender || 'male';
            document.getElementById('edit_phone').value = student.phone || '';
            document.getElementById('edit_address').value = student.address || '';

            const imgPrev = document.getElementById('edit_image-preview');
            imgPrev.src = student.avatar ? `/storage/${student.avatar}` : 'https://via.placeholder.com/150?text=No+Img';
            
            const classId = student.school_class_id || student.schoolClass?.id || student.school_class?.id || student.class_id || '';
            
            let className = '';
            if (student.class_info && student.class_info.class && student.class_info.class !== 'N/A') {
                className = student.class_info.class;
            } else if (student.school_class && student.school_class.name) {
                className = student.school_class.name;
            } else if (student.schoolClass && student.schoolClass.name) {
                className = student.schoolClass.name;
            }

            document.getElementById('edit_class_display').value = className;
            document.getElementById('edit_class_id').value = classId;

            const sectionSelect = document.getElementById('edit_section_id');
            const sectionId = student.section_id || student.section?.id || '';
            
            if (classId) {
                loadSectionsForDropdown(classId, sectionSelect, sectionId);
            } else {
                sectionSelect.innerHTML = '<option value="">Select Class First</option>';
                sectionSelect.disabled = true;
            }

            const parentInfo = student.parent_model || student.parentModel || {};
            const parentUser = parentInfo.user || {};

            document.getElementById('edit_parent_name').value = parentUser.full_name || parentUser.name || '';
            document.getElementById('edit_parent_email').value = parentUser.email || '';
            document.getElementById('edit_parent_phone').value = parentInfo.phone || '';
            
            if (parentInfo.relationship || parentInfo.relation) {
                let rel = (parentInfo.relationship || parentInfo.relation).toLowerCase();
                document.getElementById('edit_parent_relation').value = rel;
            } else {
                document.getElementById('edit_parent_relation').value = 'father';
            }
        };

        window.closeEditModal = function() { 
            document.getElementById('editStudentModal').classList.add('hidden'); 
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

        window.deleteStudent = function(id) {
            if (confirm('Are you sure? This will delete the student and their login.')) {
                axios.delete(`/api/students/${id}`)
                    .then(() => loadStudents(currentPage))
                    .catch(err => {
                        let msg = err.response?.data?.message || 'Failed to delete.';
                        alert(msg);
                    });
            }
        };

        document.getElementById('createStudentForm').addEventListener('submit', function(e) {
            handleFormSubmit(e, '/api/students', 'POST', closeCreateModal);
        });

        document.getElementById('editStudentForm').addEventListener('submit', function(e) {
            const id = document.getElementById('edit_id').value;
            handleFormSubmit(e, `/api/students/${id}`, 'POST', closeEditModal); 
        });

        function handleFormSubmit(e, url, method, closeCallback) {
            e.preventDefault();
            const form = e.target;
            
            const classInput = form.querySelector('[name="school_class_id"]');
            const sectionInput = form.querySelector('[name="section_id"]');
            
            if (classInput && (!classInput.value || classInput.value === 'null')) classInput.disabled = true;
            if (sectionInput && (!sectionInput.value || sectionInput.value === 'null')) sectionInput.disabled = true;

            const btn = form.querySelector('button[type="submit"]');
            const oldText = btn.innerText;
            btn.disabled = true; btn.innerText = 'Saving...';

            const formData = new FormData(form);

            if (classInput) classInput.disabled = false;
            if (sectionInput) sectionInput.disabled = false;

            axios.post(url, formData, { headers: { 'Content-Type': 'multipart/form-data' } })
                .then(() => {
                    alert('Success! Student updated.');
                    closeCallback();
                    loadStudents(currentPage);
                })
                .catch(err => {
                    let msg = 'Error occurred';
                    if (err.response && err.response.data && err.response.data.errors) {
                        const errors = err.response.data.errors;
                        msg = Object.values(errors).map(e => e.join('\n')).join('\n');
                    } else if (err.response?.data?.message) {
                        msg = err.response.data.message; 
                    }
                    alert(msg);
                })
                .finally(() => {
                    btn.disabled = false; btn.innerText = oldText;
                });
        }
    }

    function debounceSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            loadStudents(1, document.getElementById('search').value);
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/student/index.blade.php ENDPATH**/ ?>