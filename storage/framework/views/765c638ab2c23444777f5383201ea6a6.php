

<?php $__env->startSection('content'); ?>
    <div class="h-[calc(100vh-80px)] flex flex-col">
        <div class="flex justify-between items-center mb-4 px-1">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Academic Classes</h2>
                <p class="text-sm text-gray-500">Manage classes, sections, and capacity.</p>
            </div>
            <div class="flex gap-4 text-sm text-gray-600 bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100">
                <span class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-indigo-500"></div> <span id="total-classes">0</span> Classes
                </span>
                <div class="w-px bg-gray-200 h-4 self-center"></div>
                <span class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-green-500"></div> <span id="total-sections">0</span> Sections
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 flex-1 overflow-hidden">

            <div class="col-span-1 bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col overflow-hidden">
                <div class="p-4 border-b border-gray-100 bg-gray-50 flex flex-col gap-3">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-gray-700">Class List</h3>
                        <div id="admin-class-buttons" class="hidden">
                            <button onclick="openClassModal()"
                                class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
                                <i class="fas fa-plus"></i> Add Class
                            </button>
                        </div>
                    </div>
                    <div class="relative">
                        <input type="text" id="classSearch" placeholder="Search classes..."
                            class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition bg-white"
                            onkeyup="debounceClassSearch()">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    </div>
                </div>

                <div id="class-list" class="flex-1 overflow-y-auto p-3 space-y-2 custom-scrollbar">
                    <div class="flex flex-col items-center justify-center h-40 text-gray-400">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mb-2"></div>
                        <span class="text-xs">Loading classes...</span>
                    </div>
                </div>

                <div class="p-3 border-t border-gray-100 bg-gray-50 flex justify-between items-center text-xs">
                    <button id="prevClassBtn" class="text-gray-500 hover:text-indigo-600 disabled:opacity-30 font-bold px-2 py-1 transition" disabled>
                        <i class="fas fa-chevron-left"></i> Prev
                    </button>
                    <span id="page-indicator" class="text-gray-400 font-mono">1 / 1</span>
                    <button id="nextClassBtn" class="text-gray-500 hover:text-indigo-600 disabled:opacity-30 font-bold px-2 py-1 transition" disabled>
                        Next <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div class="col-span-1 lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col overflow-hidden relative">

                <div id="empty-state" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 bg-white z-10">
                    <div class="bg-gray-50 p-6 rounded-full mb-4 border-2 border-dashed border-gray-200">
                        <i class="fas fa-layer-group fa-3x text-gray-300"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-600">No Class Selected</h3>
                    <p class="text-sm">Select a class from the list to view details.</p>
                </div>

                <div id="section-container" class="hidden flex flex-col h-full">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-start bg-gray-50/50">
                        <div>
                            <div class="flex items-center gap-3 mb-1">
                                <h2 class="text-2xl font-bold text-gray-800" id="selected-class-name">...</h2>
                                <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full border border-green-200 uppercase tracking-wide">Active Session</span>
                            </div>
                            <p class="text-sm text-gray-500" id="selected-class-year">Academic Year: ...</p>
                        </div>
                        <div id="admin-section-buttons" class="hidden">
                            <div class="flex gap-2">
                                <button onclick="editClass()" class="text-gray-600 bg-white border border-gray-300 hover:bg-gray-50 hover:text-indigo-600 px-3 py-2 rounded-lg text-xs font-bold transition shadow-sm flex items-center">
                                    <i class="fas fa-pen mr-2"></i> Edit Class
                                </button>
                                <button onclick="openSectionModal()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 shadow-md text-xs font-bold transition flex items-center">
                                    <i class="fas fa-plus mr-2"></i> Add Section
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto p-6 bg-gray-50/30 custom-scrollbar">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5" id="section-grid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="classModal" class="fixed inset-0 bg-gray-900/60 hidden flex items-center justify-center z-50 backdrop-blur-sm transition-opacity opacity-0" style="transition: opacity 0.2s;">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl transform scale-95 transition-transform" style="transition: transform 0.2s;">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800" id="classModalTitle">Create Class</h3>
                <button onclick="closeModal('classModal')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>
            <form id="classForm" class="p-6">
                <input type="hidden" name="id" id="classId">
                <div class="mb-5">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Class Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="classNameInput" placeholder="e.g. Grade 10" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
                </div>
                <div class="mb-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Academic Year</label>
                    <select name="academic_year_id" id="yearSelect" class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none cursor-not-allowed" readonly>
                        <option value="">Loading...</option>
                    </select>
                    <p class="text-[10px] text-gray-400 mt-1 flex items-center gap-1"><i class="fas fa-info-circle"></i> Auto-assigned to current active year.</p>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('classModal')" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg text-sm font-bold">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 text-sm font-bold shadow-md">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <div id="sectionModal" class="fixed inset-0 bg-gray-900/60 hidden flex items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800">Add Section</h3>
                <button onclick="closeModal('sectionModal')" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>
            <form id="sectionForm" class="p-6">
                <input type="hidden" name="school_class_id" id="modal-class-id">
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Section Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" placeholder="e.g. A, Blue, Science" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-2">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Capacity</label>
                        <input type="number" name="capacity" value="40" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Status</label>
                        <select name="is_active" class="w-full border border-gray-300 p-2.5 rounded-lg bg-white outline-none">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('sectionModal')" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg text-sm font-bold">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 text-sm font-bold shadow-md">Create Section</button>
                </div>
            </form>
        </div>
    </div>

    <div id="studentsModal" class="fixed inset-0 bg-gray-900/60 hidden flex items-center justify-center z-50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl flex flex-col max-h-[85vh]">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                <div>
                    <h3 class="font-bold text-lg text-gray-800">Enrolled Students</h3>
                    <p class="text-xs text-gray-500 font-medium mt-1" id="studentsModalSubtitle">Loading...</p>
                </div>
                <button onclick="closeModal('studentsModal')" class="text-gray-400 hover:text-gray-600 bg-white rounded-full w-8 h-8 flex items-center justify-center shadow-sm border border-gray-200 transition hover:bg-gray-50">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-0 custom-scrollbar relative">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white sticky top-0 border-b border-gray-100 shadow-sm z-10">
                        <tr>
                            <th class="px-6 py-3 text-xs uppercase font-bold text-gray-500 bg-gray-50/90 backdrop-blur-sm">Student</th>
                            <th class="px-6 py-3 text-xs uppercase font-bold text-gray-500 bg-gray-50/90 backdrop-blur-sm">Contact</th>
                            <th class="px-6 py-3 text-xs uppercase font-bold text-gray-500 text-center bg-gray-50/90 backdrop-blur-sm">Status</th>
                        </tr>
                    </thead>
                    <tbody id="modal-student-list" class="divide-y divide-gray-100 text-sm">
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-end">
                <button onclick="closeModal('studentsModal')" class="px-5 py-2 bg-white border border-gray-300 text-gray-600 hover:bg-gray-100 rounded-lg text-sm font-bold shadow-sm transition">Close List</button>
            </div>
        </div>
    </div>

    <script>
        const SCHOOL_TOKEN = localStorage.getItem('school_token');
        const USER_INFO = localStorage.getItem('user_info');
        
        let API_TOKEN = '';
        let currentUserRole = 0;
        let isAdmin = false;
        let selectedClassId = null;
        let selectedClassName = '';
        let currentClassPage = 1;
        let searchTimer;
        let currentAcademicYearId = null;
        let currentAcademicYearName = '';
        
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
            axios.get('/api/me')
                .then(res => {
                    if (res.data.user) {
                        currentUserRole = res.data.user.role_id || 0;
                        isAdmin = (currentUserRole === 1);
                        localStorage.setItem('user_info', JSON.stringify(res.data.user));
                        initializeUI();
                    }
                })
                .catch(() => {
                    window.location.href = '/login';
                });
        } else {
            initializeUI();
        }
        
        function initializeUI() {
            if (isAdmin) {
                document.getElementById('admin-class-buttons')?.classList.remove('hidden');
                document.getElementById('admin-section-buttons')?.classList.remove('hidden');
            }
            initAcademicYear();
            loadClasses();
        }
        
        async function initAcademicYear() {
            try {
                const res = await axios.get('/api/academic-years/current');
                const data = res.data.data || res.data;
                if (data && data.id) {
                    currentAcademicYearId = data.id;
                    currentAcademicYearName = data.year_name || data.name;
                    const sel = document.getElementById('yearSelect');
                    if (sel) {
                        sel.innerHTML = `<option value="${data.id}" selected>${escapeHtml(currentAcademicYearName)} (Current)</option>`;
                    }
                }
            } catch (e) {
                const sel = document.getElementById('yearSelect');
                if (sel) {
                    sel.innerHTML = `<option value="">No Active Year Found</option>`;
                }
            }
        }

        async function loadClasses(page = 1, search = '') {
            const list = document.getElementById('class-list');
            if (page === 1 && !search) {
                list.innerHTML = `<div class="flex flex-col items-center justify-center h-40 text-gray-400"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mb-2"></div></div>`;
            }

            try {
                const res = await axios.get(`/api/classes?page=${page}&search=${search}`);
                list.innerHTML = '';
                const classes = res.data.data;
                const meta = res.data.meta || {};

                document.getElementById('total-classes').innerText = meta.total || classes.length;

                if (classes.length === 0) {
                    list.innerHTML = `<div class="text-center py-10 text-gray-400 text-sm">No classes found.</div>`;
                    return;
                }

                classes.forEach(c => {
                    const isActive = selectedClassId === c.id;
                    const name = c.class_name || c.name;
                    const secCount = c.sections_count || (c.sections ? c.sections.length : 0);
                    const initials = name.match(/\b(\w)/g).join('').substring(0, 2).toUpperCase();

                    list.innerHTML += `
                        <div onclick="selectClass(${c.id}, '${escapeHtml(name)}', '${escapeHtml(c.academic_year?.name || currentAcademicYearName)}')" 
                             class="p-3 rounded-xl border cursor-pointer transition flex items-center justify-between group ${isActive ? 'bg-indigo-50 border-indigo-500 shadow-sm' : 'bg-white border-gray-100 hover:border-indigo-200'}">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-bold ${isActive ? 'bg-indigo-200 text-indigo-700' : 'bg-gray-100 text-gray-500 group-hover:bg-indigo-50 group-hover:text-indigo-600'}">
                                    ${escapeHtml(initials)}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-sm ${isActive ? 'text-indigo-800' : ''}">${escapeHtml(name)}</h4>
                                    <p class="text-[10px] text-gray-400">${secCount} Sections</p>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-[10px] ${isActive ? 'text-indigo-500' : 'text-gray-200 group-hover:text-gray-400'}"></i>
                        </div>
                    `;
                });

                document.getElementById('prevClassBtn').disabled = (meta.current_page <= 1);
                document.getElementById('nextClassBtn').disabled = (meta.current_page >= meta.last_page);
                document.getElementById('page-indicator').innerText = `${meta.current_page || 1} / ${meta.last_page || 1}`;

                document.getElementById('prevClassBtn').onclick = () => loadClasses(meta.current_page - 1, search);
                document.getElementById('nextClassBtn').onclick = () => loadClasses(meta.current_page + 1, search);
                currentClassPage = meta.current_page || 1;

            } catch (e) {
                list.innerHTML = `<div class="text-center py-10 text-red-400 text-sm">Failed to load classes.</div>`;
            }
        }

        function debounceClassSearch() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                loadClasses(1, document.getElementById('classSearch').value);
            }, 400);
        }

        function selectClass(id, name, year) {
            selectedClassId = id;
            selectedClassName = name;

            document.getElementById('empty-state').classList.add('hidden');
            document.getElementById('section-container').classList.remove('hidden');

            document.getElementById('selected-class-name').innerText = name;
            document.getElementById('selected-class-year').innerText = `Academic Year: ${year || 'Current'}`;
            document.getElementById('modal-class-id').value = id;

            loadClasses(currentClassPage, document.getElementById('classSearch').value);
            loadSections(id);
        }

        async function loadSections(classId) {
            const grid = document.getElementById('section-grid');
            grid.innerHTML = `<div class="col-span-2 flex justify-center py-20"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div></div>`;

            try {
                const res = await axios.get(`/api/sections?school_class_id=${classId}`);
                grid.innerHTML = '';
                const sections = res.data.data;

                document.getElementById('total-sections').innerText = sections.length;

                if (sections.length === 0) {
                    grid.innerHTML = `
                        <div class="col-span-2 flex flex-col items-center justify-center py-12 border-2 border-dashed border-gray-200 rounded-xl bg-white">
                            <p class="text-gray-400 font-bold mb-2">No sections found.</p>
                            ${isAdmin ? '<button onclick="openSectionModal()" class="text-indigo-600 text-sm font-bold hover:underline">Create First Section</button>' : ''}
                        </div>`;
                    return;
                }

                sections.forEach(s => {
                    const teacher = s.teacher?.user?.full_name || s.teacher?.full_name || s.class_teacher?.user?.full_name || s.class_teacher?.full_name || 'Unassigned';
                    const count = s.students_count || 0;
                    const capacity = s.capacity || 40;
                    const percent = Math.round((count / capacity) * 100);

                    let barColor = 'bg-blue-500';
                    if (percent > 75) barColor = 'bg-orange-500';
                    if (percent >= 100) barColor = 'bg-red-500';

                    grid.innerHTML += `
                        <div onclick="viewSectionStudents(${s.id}, '${escapeHtml(s.name)}')" class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-indigo-300 cursor-pointer transition group relative overflow-hidden">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="text-lg font-bold text-gray-800">${escapeHtml(s.name)}</h4>
                                ${isAdmin ? `
                                <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
                                    <button onclick="event.stopPropagation(); deleteSection(${s.id})" class="text-gray-400 hover:text-red-500"><i class="fas fa-trash"></i></button>
                                </div>` : ''}
                            </div>
                            
                            <div class="flex items-center gap-3 mb-4 p-2 bg-gray-50 rounded-lg border border-gray-100">
                                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-indigo-500 shadow-sm border border-gray-100">
                                    <i class="fas fa-chalkboard-teacher text-xs"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <p class="text-[10px] uppercase font-bold text-gray-400 leading-none mb-1">Class Teacher</p>
                                    <p class="text-sm font-bold text-gray-700 truncate">${escapeHtml(teacher)}</p>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500 font-medium">Capacity</span>
                                    <span class="font-bold text-gray-700">${count} / ${capacity}</span>
                                </div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full ${barColor} rounded-full transition-all" style="width: ${percent}%"></div>
                                </div>
                            </div>
                        </div>
                    `;
                });

            } catch (e) {
                grid.innerHTML = `<div class="text-red-400 text-center col-span-2">Failed to load sections.</div>`;
            }
        }

        if (isAdmin) {
            window.openClassModal = function() {
                const modal = document.getElementById('classModal');
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    modal.querySelector('div').classList.remove('scale-95');
                }, 10);

                document.getElementById('classForm').reset();
                document.getElementById('classId').value = '';
                document.getElementById('classModalTitle').innerText = 'Create Class';

                if (currentAcademicYearId) {
                    document.getElementById('yearSelect').value = currentAcademicYearId;
                }
            };

            window.closeModal = function(id) {
                const modal = document.getElementById(id);
                if (id === 'classModal') {
                    modal.classList.add('opacity-0');
                    modal.querySelector('div').classList.add('scale-95');
                    setTimeout(() => modal.classList.add('hidden'), 200);
                } else {
                    modal.classList.add('hidden');
                }
            };

            window.editClass = function() {
                if (!selectedClassId) return;
                openClassModal();
                document.getElementById('classId').value = selectedClassId;
                document.getElementById('classNameInput').value = selectedClassName;
                document.getElementById('classModalTitle').innerText = 'Edit Class';
            };

            window.openSectionModal = function() {
                document.getElementById('sectionModal').classList.remove('hidden');
                document.getElementById('sectionForm').reset();
            };
        }

        document.getElementById('classForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('classId').value;
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);

            const url = id ? `/api/classes/${id}` : '/api/classes';
            const method = id ? 'put' : 'post';

            axios[method](url, data).then(() => {
                if (isAdmin) {
                    closeModal('classModal');
                }
                loadClasses(currentClassPage);
                if (id) document.getElementById('selected-class-name').innerText = data.name;
            }).catch(err => alert(err.response?.data?.message || "Error saving class"));
        });

        document.getElementById('sectionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);

            axios.post('/api/sections', data).then(() => {
                if (isAdmin) {
                    closeModal('sectionModal');
                }
                loadSections(selectedClassId);
                loadClasses(currentClassPage);
            }).catch(err => alert(err.response?.data?.message || "Error saving section"));
        });

        window.deleteSection = (id) => {
            if (confirm('Delete this section?')) {
                axios.delete(`/api/sections/${id}`).then(() => {
                    loadSections(selectedClassId);
                    loadClasses(currentClassPage);
                });
            }
        };

        async function viewSectionStudents(sectionId, sectionName) {
            const modal = document.getElementById('studentsModal');
            const list = document.getElementById('modal-student-list');
            const subtitle = document.getElementById('studentsModalSubtitle');

            modal.classList.remove('hidden');
            subtitle.innerText = `${selectedClassName} - Section ${sectionName}`;
            list.innerHTML = `<td><td colspan="3" class="p-10 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl mb-2"></i><br>Loading students...<\/td><\/tr>`;

            try {
                const res = await axios.get(`/api/students?section_id=${sectionId}&per_page=100`);
                const students = res.data.data || res.data;

                if (!students || students.length === 0) {
                    list.innerHTML = `<tr><td colspan="3" class="p-10 text-center text-gray-400 font-medium"><i class="fas fa-user-slash text-2xl mb-2 text-gray-300"></i><br>No students enrolled in this section yet.<\/td><\/tr>`;
                    return;
                }

                list.innerHTML = '';
                students.forEach(s => {
                    let avatarHtml = s.avatar
                        ? `<img src="/storage/${s.avatar}" class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200">`
                        : `<div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mr-3 text-xs border border-indigo-200">${(s.full_name || s.email).charAt(0).toUpperCase()}</div>`;

                    let statusBadge = (s.status === 'active')
                        ? `<span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border border-green-200">Active</span>`
                        : `<span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border border-red-200">Inactive</span>`;

                    list.innerHTML += `
                        <tr class="hover:bg-indigo-50/30 transition border-b border-gray-50 last:border-0">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    ${avatarHtml}
                                    <div>
                                        <div class="font-bold text-gray-800 text-sm">${escapeHtml(s.full_name || 'Unknown')}</div>
                                        <div class="text-[10px] text-gray-500 font-medium mt-0.5 uppercase tracking-wide">${s.gender ? s.gender : '-'}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs font-medium text-gray-600">${escapeHtml(s.email)}</div>
                                <div class="text-xs text-gray-400 mt-1"><i class="fas fa-phone mr-1"></i> ${escapeHtml(s.phone || 'No phone')}</div>
                            </td>
                            <td class="px-6 py-4 text-center">${statusBadge}</td>
                        </tr>
                    `;
                });

            } catch (e) {
                list.innerHTML = `<td><td colspan="3" class="p-10 text-center text-red-400 font-medium">Failed to load students.<\/td><\/tr>`;
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        window.viewSectionStudents = viewSectionStudents;
        window.deleteSection = deleteSection;
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/academic/classes.blade.php ENDPATH**/ ?>