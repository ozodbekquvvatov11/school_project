

<?php $__env->startSection('content'); ?>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">📚 Subject Allocations</h2>
            <p class="text-sm text-gray-500">Manage teacher assignments and academic workloads.</p>
        </div>
        <div class="flex gap-2">
            <div class="relative">
                <input type="text" id="tableSearch" placeholder="Search teacher, subject..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none w-64"
                    onkeyup="handleSearch(this.value)">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            <div id="admin-add-btn" class="hidden">
                <button onclick="openModal()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow flex items-center transition">
                    <i class="fas fa-plus mr-2"></i> Assign Subject
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Class & Section</th>
                        <th class="px-6 py-4">Subject</th>
                        <th class="px-6 py-4">Teacher</th>
                        <th class="px-6 py-4">Workload</th>
                        <th id="actions-header" class="px-6 py-4 text-right hidden">Actions</th>
                    </tr>
                </thead>
                <tbody id="assignment-list" class="divide-y divide-gray-100 text-sm">
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            <i class="fas fa-spinner fa-spin text-2xl text-indigo-500"></i> Loading allocations...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="p-4 bg-gray-50 border-t flex justify-between items-center" id="pagination-controls">
            <button id="prevBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50" disabled><i class="fas fa-chevron-left"></i></button>
            <span id="page-info" class="text-xs text-gray-500">Page 1</span>
            <button id="nextBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50" disabled><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</div>

<div id="assignmentModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl m-4">
        <div class="flex justify-between items-center p-6 border-b border-gray-50 bg-gray-50 rounded-t-2xl">
            <div>
                <h3 class="font-bold text-xl text-gray-800" id="modalTitle">Assign Subject</h3>
                <p class="text-xs text-gray-500" id="modalSubtitle">Link a teacher to a class subject.</p>
            </div>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-xl"></i></button>
        </div>

        <div class="p-8">
            <form id="assignmentForm">
                <input type="hidden" name="id" id="assignmentId">
                <input type="hidden" name="academic_year_id" id="yearId">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Class *</label>
                        <select name="school_class_id" id="classSelect" required></select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Section *</label>
                        <select name="section_id" id="sectionSelect" required></select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Subject *</label>
                        <select name="subject_id" id="subjectSelect" required></select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Teacher *</label>
                        <select name="teacher_id" id="teacherSelect" required></select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Teaching Hours / Week</label>
                        <input type="number" name="teaching_hours_per_week" id="hoursInput" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" value="5" min="1" max="40">
                        <p class="text-xs text-gray-400 mt-1">Max 40 hours per week per teacher</p>
                    </div>
                    <div class="flex items-end pb-3">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="is_primary_teacher" id="primaryInput" value="1" class="w-5 h-5 text-indigo-600 border-gray-300 rounded">
                            <span class="text-sm font-bold text-gray-700">Is Primary Teacher?</span>
                        </label>
                    </div>
                </div>

                <div id="formErrors" class="hidden mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-600 text-sm" id="errorMessage"></p>
                </div>

                <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-bold">Cancel</button>
                    <button type="submit" id="submitBtn" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md">Save Assignment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const SCHOOL_TOKEN = localStorage.getItem('school_token');
    const USER_INFO = localStorage.getItem('user_info');
    
    let API_TOKEN = '';
    let currentUserRole = 0;
    let isAdmin = false;
    let loadingTimeout = null;
    let currentPage = 1;
    let currentYearId = null;
    let selectInstances = {};
    let searchTimer = null;
    let currentSearch = '';
    
    if (SCHOOL_TOKEN && SCHOOL_TOKEN.length >= 40) {
        API_TOKEN = SCHOOL_TOKEN;
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + API_TOKEN;
    }
    
    axios.defaults.timeout = 30000;
    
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
                startApp();
            })
            .catch(() => {
                showError('Failed to authenticate. Please log in again.');
                setTimeout(() => { window.location.href = '/login'; }, 2000);
            });
    } else {
        startApp();
    }
    
    function startApp() {
        if (isAdmin) {
            const addBtn = document.getElementById('admin-add-btn');
            const actionsHeader = document.getElementById('actions-header');
            if (addBtn) addBtn.classList.remove('hidden');
            if (actionsHeader) actionsHeader.classList.remove('hidden');
        }
        initSearchableDropdowns();
        loadDropdownOptions();
        fetchAcademicYear();
    }
    
    function showError(message) {
        const list = document.getElementById('assignment-list');
        if (list) {
            list.innerHTML = `
                <tr>
                    <td colspan="5" class="p-8 text-center text-red-500">
                        <i class="fas fa-exclamation-circle text-3xl mb-2 block"></i>
                        ${escapeHtml(message)}
                    </td>
                </tr>
            `;
        }
    }
    
    function initSearchableDropdowns() {
        const config = { 
            create: false, 
            sortField: { field: "text", order: "asc" }, 
            placeholder: "Search...",
            maxOptions: 100,
            maxItems: 1,
            searchField: ["text"],
            persist: false,
            closeAfterSelect: true
        };
        
        const teacherConfig = { 
            create: false, 
            sortField: { field: "text", order: "asc" }, 
            placeholder: "Search teacher by name...",
            maxOptions: 100,
            maxItems: 1,
            searchField: ["text"],
            persist: false,
            closeAfterSelect: true,
            load: function(query, callback) {
                if (!query || query.length < 2) {
                    return callback();
                }
                
                axios.get('/api/teachers', {
                    params: {
                        search: query,
                        per_page: 50
                    }
                })
                .then(res => {
                    const items = res.data.data || res.data;
                    const options = items.map(t => ({
                        value: t.id, 
                        text: t.full_name || t.user?.name || t.name || 'Unnamed'
                    }));
                    callback(options);
                })
                .catch(err => {
                    console.error('Failed to search teachers:', err);
                    callback();
                });
            }
        };
        
        selectInstances = {
            class: new TomSelect('#classSelect', { ...config, onChange: (val) => loadSections(val) }),
            section: new TomSelect('#sectionSelect', config),
            subject: new TomSelect('#subjectSelect', config),
            teacher: new TomSelect('#teacherSelect', teacherConfig)
        };
    }
    
    function fetchAcademicYear() {
        axios.get('/api/academic-years/current')
            .then(res => {
                const data = res.data.data || res.data;
                if (data && data.id) {
                    currentYearId = data.id;
                    const yearIdInput = document.getElementById('yearId');
                    if (yearIdInput) yearIdInput.value = data.id;
                    loadAssignments();
                } else {
                    showError('No active academic year found. Please create one first.');
                }
            })
            .catch(err => {
                console.error('Academic year error:', err);
                showError('Failed to load academic year. Please check your connection.');
            });
    }
    
    function handleSearch(q) {
        currentSearch = q;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadAssignments(1, q), 500);
    }
    
    function validateTeacherWorkload(teacherId, hours, excludeAssignmentId = null) {
        return axios.get(`/api/teachers/${teacherId}/teaching-load`, {
            params: {
                academic_year_id: currentYearId
            }
        }).then(res => {
            const currentWorkload = res.data.total_hours || 0;
            const newTotal = currentWorkload + parseInt(hours);
            if (newTotal > 40) {
                return {
                    valid: false,
                    message: `Teacher already has ${currentWorkload} hours assigned. Adding ${hours} hours would exceed the 40-hour weekly limit.`
                };
            }
            return { valid: true, message: '' };
        }).catch(() => {
            return { valid: true, message: '' };
        });
    }
    
    function getClassName(item) {
        if (item.school_class?.name) return item.school_class.name;
        if (item.class?.name) return item.class.name;
        if (item.details?.class?.name) return item.details.class.name;
        if (item.details?.class?.class_name) return item.details.class.class_name;
        if (item.school_class?.class_name) return item.school_class.class_name;
        return 'Class not set';
    }
    
    function getSectionName(item) {
        if (item.section?.name) return item.section.name;
        if (item.details?.section?.name) return item.details.section.name;
        return 'No Section';
    }
    
    function getSubjectName(item) {
        if (item.subject?.name) return item.subject.name;
        if (item.details?.subject?.name) return item.details.subject.name;
        return 'Subject not set';
    }
    
    function getTeacherName(item) {
        if (item.teacher?.full_name) return item.teacher.full_name;
        if (item.teacher?.user?.name) return item.teacher.user.name;
        if (item.details?.teacher?.full_name) return item.details.teacher.full_name;
        if (item.details?.teacher?.user?.name) return item.details.teacher.user.name;
        return null;
    }
    
    function getWorkloadHours(item) {
        if (item.teaching_hours_per_week) return item.teaching_hours_per_week;
        if (item.workload?.hours_per_week) return item.workload.hours_per_week;
        return 0;
    }
    
    function loadAssignments(page = 1, query = '') {
        const list = document.getElementById('assignment-list');
        
        if (loadingTimeout) {
            clearTimeout(loadingTimeout);
        }
        
        if (!currentYearId) {
            showError('Waiting for academic year...');
            return;
        }
        
        list.innerHTML = `
            <tr>
                <td colspan="5" class="p-8 text-center text-gray-400">
                    <i class="fas fa-spinner fa-spin text-2xl text-indigo-500"></i> Loading allocations...
                </td>
            </tr>
        `;
        
        loadingTimeout = setTimeout(() => {
            if (list.innerHTML.includes('fa-spinner')) {
                showError('Request timeout. Please check your connection and refresh the page.');
            }
        }, 10000);
        
        axios.get(`/api/class-subject-teachers`, {
            params: {
                page: page,
                search: query,
                academic_year_id: currentYearId,
                per_page: 20
            }
        })
        .then(res => {
            clearTimeout(loadingTimeout);
            list.innerHTML = '';
            const items = res.data.data;
            const meta = res.data.meta;
            
            if (!items || items.length === 0) {
                list.innerHTML = `
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            <i class="fas fa-inbox text-3xl mb-2 block"></i>
                            No records found.
                        </td>
                    </tr>
                `;
                return;
            }
            
            items.forEach(item => {
                const className = getClassName(item);
                const sectionName = getSectionName(item);
                const subjectName = getSubjectName(item);
                const teacherNameRaw = getTeacherName(item);
                const teacherName = teacherNameRaw ? escapeHtml(teacherNameRaw) : '<span class="text-red-400 italic">Unassigned</span>';
                const workloadHours = getWorkloadHours(item);
                
                let workloadClass = 'text-sm';
                let workloadIcon = '';
                
                if (workloadHours > 40) {
                    workloadClass = 'text-sm text-red-600 font-bold';
                    workloadIcon = '<i class="fas fa-exclamation-triangle mr-1"></i>';
                } else if (workloadHours > 35) {
                    workloadClass = 'text-sm text-orange-600';
                    workloadIcon = '<i class="fas fa-clock mr-1"></i>';
                }
                
                let actionButtons = '';
                if (isAdmin) {
                    actionButtons = `
                        <td class="px-6 py-4 text-right space-x-3">
                            <button onclick="editAssignment(${item.id})" class="text-indigo-500 hover:text-indigo-700 transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteAssignment(${item.id})" class="text-red-400 hover:text-red-600 transition" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    `;
                }
                
                list.innerHTML += `
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">${escapeHtml(className)}</div>
                            <div class="text-xs text-gray-500">Section: ${escapeHtml(sectionName)}</div>
                        </td>
                        <td class="px-6 py-4 font-bold text-indigo-600">${escapeHtml(subjectName)}</td>
                        <td class="px-6 py-4 text-gray-700">${teacherName}</td>
                        <td class="px-6 py-4 ${workloadClass}">${workloadIcon}${workloadHours} hrs/week</td>
                        ${actionButtons}
                    </tr>
                `;
            });
            updatePagination(meta, query);
        })
        .catch(error => {
            clearTimeout(loadingTimeout);
            console.error('Load error:', error);
            showError('Failed to load allocations. Please refresh the page.');
        });
    }
    
    function editAssignment(id) {
        axios.get(`/api/class-subject-teachers/${id}`)
            .then(res => {
                const item = res.data.data;
                const modalTitle = document.getElementById('modalTitle');
                const submitBtn = document.getElementById('submitBtn');
                const assignmentId = document.getElementById('assignmentId');
                
                if (modalTitle) modalTitle.innerText = 'Update Allocation';
                if (submitBtn) submitBtn.innerText = 'Update Assignment';
                if (assignmentId) assignmentId.value = item.id;
                
                const classId = item.school_class_id || item.details?.class?.id;
                const subjectId = item.subject_id || item.details?.subject?.id;
                const teacherId = item.teacher_id || item.details?.teacher?.id;
                const sectionId = item.section_id || item.details?.section?.id;
                const hours = item.teaching_hours_per_week || item.workload?.hours_per_week || 5;
                const isPrimary = item.is_primary_teacher || item.workload?.is_primary || false;
                
                if (selectInstances.class && classId) selectInstances.class.setValue(classId);
                if (selectInstances.subject && subjectId) selectInstances.subject.setValue(subjectId);
                
                if (selectInstances.teacher && teacherId) {
                    selectInstances.teacher.clearOptions();
                    selectInstances.teacher.addOption({
                        value: teacherId,
                        text: item.teacher?.full_name || item.details?.teacher?.full_name || 'Teacher'
                    });
                    selectInstances.teacher.setValue(teacherId);
                }
                
                const hoursInput = document.getElementById('hoursInput');
                const primaryInput = document.getElementById('primaryInput');
                if (hoursInput) hoursInput.value = hours;
                if (primaryInput) primaryInput.checked = !!isPrimary;
                
                if (classId) loadSections(classId, sectionId);
                
                const formErrors = document.getElementById('formErrors');
                if (formErrors) formErrors.classList.add('hidden');
                
                const modal = document.getElementById('assignmentModal');
                if (modal) modal.classList.remove('hidden');
            })
            .catch(err => {
                alert('Error loading record details: ' + (err.response?.data?.message || err.message));
            });
    }
    
    function deleteAssignment(id) {
        if (confirm('Are you sure you want to delete this assignment?')) {
            axios.delete(`/api/class-subject-teachers/${id}`)
                .then(() => {
                    loadAssignments(currentPage, currentSearch);
                })
                .catch(err => {
                    alert('Failed to delete assignment: ' + (err.response?.data?.message || err.message));
                });
        }
    }
    
    function loadDropdownOptions() {
        axios.get('/api/classes?per_page=1000').then(res => {
            const items = res.data.data || res.data;
            if (selectInstances.class) {
                selectInstances.class.clearOptions();
                items.forEach(c => {
                    selectInstances.class.addOption({value: c.id, text: c.name || c.class_name});
                });
                selectInstances.class.refreshOptions();
            }
        }).catch(err => console.error('Failed to load classes:', err));
        
        axios.get('/api/subjects?per_page=1000').then(res => {
            const items = res.data.data || res.data;
            if (selectInstances.subject) {
                selectInstances.subject.clearOptions();
                items.forEach(s => {
                    selectInstances.subject.addOption({value: s.id, text: s.name});
                });
                selectInstances.subject.refreshOptions();
            }
        }).catch(err => console.error('Failed to load subjects:', err));
    }
    
    function loadSections(classId, selectedId = null) {
        if (selectInstances.section) {
            selectInstances.section.clearOptions();
            selectInstances.section.disable();
        }
        if (!classId) return;
        
        axios.get(`/api/sections?school_class_id=${classId}&per_page=1000`)
            .then(res => {
                const items = res.data.data || res.data;
                if (selectInstances.section) {
                    selectInstances.section.clearOptions();
                    items.forEach(s => {
                        selectInstances.section.addOption({value: s.id, text: s.name});
                    });
                    selectInstances.section.enable();
                    selectInstances.section.refreshOptions();
                    if (selectedId) {
                        setTimeout(() => {
                            selectInstances.section.setValue(selectedId);
                        }, 100);
                    }
                }
            })
            .catch(err => console.error('Failed to load sections:', err));
    }
    
    function openModal() {
        const assignmentId = document.getElementById('assignmentId');
        const modalTitle = document.getElementById('modalTitle');
        const submitBtn = document.getElementById('submitBtn');
        const form = document.getElementById('assignmentForm');
        const formErrors = document.getElementById('formErrors');
        
        if (assignmentId) assignmentId.value = '';
        if (modalTitle) modalTitle.innerText = 'Assign Subject';
        if (submitBtn) submitBtn.innerText = 'Save Assignment';
        if (form) form.reset();
        if (formErrors) formErrors.classList.add('hidden');
        
        if (selectInstances.class) selectInstances.class.clear();
        if (selectInstances.section) {
            selectInstances.section.clear();
            selectInstances.section.disable();
        }
        if (selectInstances.subject) selectInstances.subject.clear();
        if (selectInstances.teacher) selectInstances.teacher.clear();
        
        const hoursInput = document.getElementById('hoursInput');
        if (hoursInput) hoursInput.value = 5;
        
        const primaryInput = document.getElementById('primaryInput');
        if (primaryInput) primaryInput.checked = false;
        
        const modal = document.getElementById('assignmentModal');
        if (modal) modal.classList.remove('hidden');
    }
    
    function closeModal() {
        const modal = document.getElementById('assignmentModal');
        const formErrors = document.getElementById('formErrors');
        if (modal) modal.classList.add('hidden');
        if (formErrors) formErrors.classList.add('hidden');
    }
    
    function showFormError(message) {
        const formErrors = document.getElementById('formErrors');
        const errorMessage = document.getElementById('errorMessage');
        if (formErrors && errorMessage) {
            errorMessage.innerText = message;
            formErrors.classList.remove('hidden');
            setTimeout(() => {
                formErrors.classList.add('hidden');
            }, 5000);
        } else {
            alert(message);
        }
    }
    
    function updatePagination(meta, q) {
        if (!meta) return;
        
        const pageInfo = document.getElementById('page-info');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        if (pageInfo) pageInfo.innerText = `Page ${meta.current_page} of ${meta.last_page}`;
        if (prevBtn) prevBtn.disabled = (meta.current_page === 1);
        if (nextBtn) nextBtn.disabled = (meta.current_page === meta.last_page);
        
        if (prevBtn) {
            const newPrevBtn = prevBtn.cloneNode(true);
            prevBtn.parentNode.replaceChild(newPrevBtn, prevBtn);
            newPrevBtn.onclick = () => {
                if (meta.current_page > 1) {
                    loadAssignments(meta.current_page - 1, q);
                }
            };
        }
        
        if (nextBtn) {
            const newNextBtn = nextBtn.cloneNode(true);
            nextBtn.parentNode.replaceChild(newNextBtn, nextBtn);
            newNextBtn.onclick = () => {
                if (meta.current_page < meta.last_page) {
                    loadAssignments(meta.current_page + 1, q);
                }
            };
        }
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    const form = document.getElementById('assignmentForm');
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const classValue = selectInstances.class ? selectInstances.class.getValue() : null;
            const sectionValue = selectInstances.section ? selectInstances.section.getValue() : null;
            const subjectValue = selectInstances.subject ? selectInstances.subject.getValue() : null;
            const teacherValue = selectInstances.teacher ? selectInstances.teacher.getValue() : null;
            const hoursValue = document.getElementById('hoursInput') ? document.getElementById('hoursInput').value : 5;
            
            if (!classValue) {
                showFormError('Please select a class');
                return;
            }
            if (!sectionValue) {
                showFormError('Please select a section');
                return;
            }
            if (!subjectValue) {
                showFormError('Please select a subject');
                return;
            }
            if (!teacherValue) {
                showFormError('Please select a teacher');
                return;
            }
            
            const hours = parseInt(hoursValue);
            if (isNaN(hours) || hours < 1) {
                showFormError('Teaching hours must be at least 1 hour per week');
                return;
            }
            if (hours > 40) {
                showFormError('Teaching hours cannot exceed 40 hours per week');
                return;
            }
            
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn ? btn.innerText : 'Save';
            if (btn) {
                btn.disabled = true;
                btn.innerText = 'Validating...';
            }
            
            const id = document.getElementById('assignmentId') ? document.getElementById('assignmentId').value : '';
            const primaryInput = document.getElementById('primaryInput');
            const isPrimary = primaryInput && primaryInput.checked ? 1 : 0;
            
            const workloadValidation = await validateTeacherWorkload(teacherValue, hours, id);
            if (!workloadValidation.valid) {
                showFormError(workloadValidation.message);
                if (btn) {
                    btn.disabled = false;
                    btn.innerText = originalText;
                }
                return;
            }
            
            if (btn) btn.innerText = 'Saving...';
            
            const data = {
                school_class_id: parseInt(classValue),
                section_id: parseInt(sectionValue),
                subject_id: parseInt(subjectValue),
                teacher_id: parseInt(teacherValue),
                teaching_hours_per_week: hours,
                is_primary_teacher: isPrimary,
                academic_year_id: currentYearId
            };
            
            const url = id ? `/api/class-subject-teachers/${id}` : '/api/class-subject-teachers';
            const method = id ? 'put' : 'post';
            
            axios({ method: method, url: url, data: data })
                .then(() => {
                    closeModal();
                    loadAssignments(currentPage, currentSearch);
                })
                .catch(err => {
                    let errorMsg = err.response?.data?.message || 'Failed to save assignment.';
                    if (err.response?.data?.errors) {
                        const errors = Object.values(err.response.data.errors).flat();
                        errorMsg = errors.join(', ');
                    }
                    showFormError(errorMsg);
                })
                .finally(() => {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerText = originalText;
                    }
                });
        });
    }
    
    window.handleSearch = handleSearch;
    window.openModal = openModal;
    window.closeModal = closeModal;
    window.editAssignment = editAssignment;
    window.deleteAssignment = deleteAssignment;
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/curriculum/assignments.blade.php ENDPATH**/ ?>