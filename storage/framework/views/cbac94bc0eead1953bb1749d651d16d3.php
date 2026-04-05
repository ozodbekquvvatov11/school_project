

<?php $__env->startSection('content'); ?>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-8">
        <h2 class="text-3xl font-black text-gray-800 tracking-tight" id="page-title">📊 Exam Scores</h2>
        <p class="text-sm text-gray-500 mt-1" id="page-subtitle">Loading your data...</p>
    </div>

    <div id="loading-state" class="text-center py-20">
        <i class="fas fa-circle-notch fa-spin text-4xl text-indigo-500 mb-4"></i>
        <p class="text-gray-400">Loading exam scores...</p>
    </div>

    <div id="admin-view" class="hidden">
        <div class="mb-6 flex justify-end">
            <button onclick="openCreateModal()" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-md transition flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> Create Exam Score
            </button>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Student</th>
                            <th class="px-6 py-4">Exam</th>
                            <th class="px-6 py-4">Class</th>
                            <th class="px-6 py-4">Score</th>
                            <th class="px-6 py-4">Grade</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="admin-scores-list">
                        <tr><td colspan="6" class="p-12 text-center text-gray-400">Loading...<\/td><\/tr>
                    </tbody>
                </table>
            </div>
            <div class="p-4 bg-gray-50 border-t flex justify-between items-center">
                <button id="prevBtn" class="px-4 py-2 bg-white border rounded-lg text-xs font-bold disabled:opacity-50" disabled>Previous</button>
                <span id="page-info" class="text-xs text-gray-500">Page 1</span>
                <button id="nextBtn" class="px-4 py-2 bg-white border rounded-lg text-xs font-bold disabled:opacity-50" disabled>Next</button>
            </div>
        </div>
    </div>

    <div id="student-view" class="hidden">
        <div id="student-scores-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="col-span-full text-center py-20 text-gray-400">Loading your scores...</div>
        </div>
    </div>

    <div id="parent-view" class="hidden">
        <div id="parent-scores-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="col-span-full text-center py-20 text-gray-400">Loading your children's scores...</div>
        </div>
    </div>

    <div id="teacher-view" class="hidden">
        <div class="mb-6 flex justify-end">
            <button onclick="openCreateModal()" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-md transition flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> Create Exam Score
            </button>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Student</th>
                            <th class="px-6 py-4">Exam</th>
                            <th class="px-6 py-4">Class</th>
                            <th class="px-6 py-4">Score</th>
                            <th class="px-6 py-4">Grade</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="teacher-scores-list">
                        <tr><td colspan="6" class="p-12 text-center text-gray-400">Loading...<\/td><\/tr>
                    </tbody>
                </table>
            </div>
            <div class="p-4 bg-gray-50 border-t flex justify-between items-center">
                <button id="teacherPrevBtn" class="px-4 py-2 bg-white border rounded-lg text-xs font-bold disabled:opacity-50" disabled>Previous</button>
                <span id="teacherPageInfo" class="text-xs text-gray-500">Page 1</span>
                <button id="teacherNextBtn" class="px-4 py-2 bg-white border rounded-lg text-xs font-bold disabled:opacity-50" disabled>Next</button>
            </div>
        </div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div id="scoreModal" class="fixed inset-0 bg-gray-900/50 hidden items-center justify-center z-50 overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 my-8">
        <h3 class="font-bold text-xl mb-4" id="modalTitle">Create Exam Score</h3>
        <form id="scoreForm">
            <input type="hidden" id="scoreId">
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Student *</label>
                <select id="studentId" class="w-full border rounded-lg p-3" required>
                    <option value="">Type to search student...</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Exam *</label>
                <select id="examId" class="w-full border rounded-lg p-3" required>
                    <option value="">Type to search exam...</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Score *</label>
                <input type="number" id="scoreValue" class="w-full border rounded-lg p-3" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Remarks</label>
                <textarea id="remarksValue" rows="3" class="w-full border rounded-lg p-3"></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-500">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-bold">Save</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const SCHOOL_TOKEN = localStorage.getItem('school_token');
    let API_TOKEN = '';
    let userRole = null;
    let currentPage = 1;
    let totalPages = 1;
    let studentTomSelect = null;
    let examTomSelect = null;

    if (SCHOOL_TOKEN && SCHOOL_TOKEN.length >= 40) {
        API_TOKEN = SCHOOL_TOKEN;
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + API_TOKEN;
    }

    axios.defaults.withCredentials = true;
    axios.defaults.headers.common['Accept'] = 'application/json';

    document.addEventListener('DOMContentLoaded', () => {
        if (!API_TOKEN) {
            document.getElementById('loading-state').innerHTML = `
                <div class="text-center py-20 text-red-500">
                    <i class="fas fa-exclamation-circle text-4xl mb-4"></i>
                    <p>Not logged in. Please <a href="/login" class="underline text-indigo-600">log in</a>.</p>
                </div>`;
            return;
        }

        axios.get('/api/user')
            .then(res => {
                const user = res.data;
                userRole = user.role_id;
                
                document.getElementById('loading-state').classList.add('hidden');
                
                if (userRole === 1) {
                    document.getElementById('admin-view').classList.remove('hidden');
                    document.getElementById('page-title').innerText = '🏆 Exam Score Management';
                    document.getElementById('page-subtitle').innerText = 'Full control over all exam scores.';
                    initTomSelects();
                    loadAdminScores();
                } else if (userRole === 2) {
                    document.getElementById('teacher-view').classList.remove('hidden');
                    document.getElementById('page-title').innerText = '📝 My Exam Scores';
                    document.getElementById('page-subtitle').innerText = 'Manage scores for your subjects.';
                    initTomSelects();
                    loadTeacherScores();
                } else if (userRole === 3) {
                    document.getElementById('parent-view').classList.remove('hidden');
                    document.getElementById('page-title').innerText = '👪 My Children\'s Results';
                    document.getElementById('page-subtitle').innerText = 'Track your children\'s academic progress.';
                    loadParentScores();
                } else if (userRole === 4) {
                    document.getElementById('student-view').classList.remove('hidden');
                    document.getElementById('page-title').innerText = '🎓 My Exam Results';
                    document.getElementById('page-subtitle').innerText = 'Track your personal academic progress.';
                    loadStudentScores();
                }
            })
            .catch(err => {
                document.getElementById('loading-state').innerHTML = `
                    <div class="text-center py-20 text-red-500">
                        <i class="fas fa-exclamation-circle text-4xl mb-4"></i>
                        <p>Session expired. Please <a href="/login" class="underline text-indigo-600">log in again</a>.</p>
                    </div>`;
            });
    });

    function initTomSelects() {
        // Student TomSelect with search
        studentTomSelect = new TomSelect('#studentId', {
            create: false,
            sortField: { field: "text", order: "asc" },
            placeholder: "Search student by name...",
            searchField: ["text"],
            maxOptions: 50,
            load: function(query, callback) {
                if (!query || query.length < 2) {
                    callback();
                    return;
                }
                
                axios.get('/api/students', {
                    params: {
                        search: query,
                        per_page: 20
                    }
                })
                .then(res => {
                    const students = res.data.data || res.data;
                    const options = students.map(s => ({
                        value: s.id,
                        text: s.full_name || s.name || `Student #${s.id}`
                    }));
                    callback(options);
                })
                .catch(err => {
                    console.error('Failed to search students:', err);
                    callback();
                });
            }
        });

        // Exam TomSelect with search
        examTomSelect = new TomSelect('#examId', {
            create: false,
            sortField: { field: "text", order: "asc" },
            placeholder: "Search exam by name...",
            searchField: ["text"],
            maxOptions: 50,
            load: function(query, callback) {
                if (!query || query.length < 2) {
                    callback();
                    return;
                }
                
                axios.get('/api/exams', {
                    params: {
                        search: query,
                        per_page: 20
                    }
                })
                .then(res => {
                    const exams = res.data.data || res.data;
                    const options = exams.map(e => ({
                        value: e.id,
                        text: e.name
                    }));
                    callback(options);
                })
                .catch(err => {
                    console.error('Failed to search exams:', err);
                    callback();
                });
            }
        });
    }

    function openCreateModal() {
        document.getElementById('modalTitle').innerText = 'Create Exam Score';
        document.getElementById('scoreId').value = '';
        document.getElementById('scoreValue').value = '';
        document.getElementById('remarksValue').value = '';
        
        if (studentTomSelect) studentTomSelect.clear();
        if (examTomSelect) examTomSelect.clear();
        
        document.getElementById('scoreModal').classList.add('flex');
        document.getElementById('scoreModal').classList.remove('hidden');
    }

    function openEditModal(id, studentName, examTitle, score, remarks) {
        document.getElementById('modalTitle').innerText = 'Edit Exam Score';
        document.getElementById('scoreId').value = id;
        document.getElementById('scoreValue').value = score;
        document.getElementById('remarksValue').value = remarks;
        
        // For edit, we need to add the current student and exam as options
        if (studentTomSelect) {
            studentTomSelect.clear();
            studentTomSelect.addOption({ value: 0, text: studentName });
            studentTomSelect.setValue(0);
        }
        
        if (examTomSelect) {
            examTomSelect.clear();
            examTomSelect.addOption({ value: 0, text: examTitle });
            examTomSelect.setValue(0);
        }
        
        // Fetch the actual IDs for the selected student and exam
        axios.get('/api/students', { params: { search: studentName, per_page: 1 } })
            .then(res => {
                const students = res.data.data || res.data;
                if (students.length > 0 && studentTomSelect) {
                    studentTomSelect.clear();
                    studentTomSelect.addOption({ value: students[0].id, text: studentName });
                    studentTomSelect.setValue(students[0].id);
                }
            });
            
        axios.get('/api/exams', { params: { search: examTitle, per_page: 1 } })
            .then(res => {
                const exams = res.data.data || res.data;
                if (exams.length > 0 && examTomSelect) {
                    examTomSelect.clear();
                    examTomSelect.addOption({ value: exams[0].id, text: examTitle });
                    examTomSelect.setValue(exams[0].id);
                }
            });
        
        document.getElementById('scoreModal').classList.add('flex');
        document.getElementById('scoreModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('scoreModal').classList.add('hidden');
        document.getElementById('scoreModal').classList.remove('flex');
    }

    document.getElementById('scoreForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('scoreId').value;
        const studentId = studentTomSelect ? studentTomSelect.getValue() : null;
        const examId = examTomSelect ? examTomSelect.getValue() : null;
        const score = document.getElementById('scoreValue').value;
        const remarks = document.getElementById('remarksValue').value;
        
        if (!studentId || !examId || !score) {
            alert('Please select a student, exam, and enter a score.');
            return;
        }
        
        const data = {
            student_id: parseInt(studentId),
            exam_id: parseInt(examId),
            score: parseFloat(score),
            teacher_remarks: remarks
        };
        
        const method = id ? 'put' : 'post';
        const url = id ? `/api/exam-scores/${id}` : '/api/exam-scores';
        
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerText;
        btn.disabled = true;
        btn.innerText = 'Saving...';
        
        axios({ method, url, data })
            .then(() => {
                closeModal();
                if (userRole === 1) {
                    loadAdminScores(currentPage);
                } else {
                    loadTeacherScores(currentPage);
                }
            })
            .catch(err => {
                alert('Error: ' + (err.response?.data?.message || err.message));
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerText = originalText;
            });
    });

    function loadAdminScores(page = 1) {
        const tbody = document.getElementById('admin-scores-list');
        tbody.innerHTML = '<tr><td colspan="6" class="p-12 text-center"><i class="fas fa-spinner fa-spin"></i> Loading...<\/td><\/tr>';
        
        axios.get(`/api/exam-scores?page=${page}&per_page=20`)
            .then(res => {
                const scores = res.data.data;
                const meta = res.data.meta;
                
                if (!scores || scores.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="p-12 text-center text-gray-400">No exam scores found.<\/td><\/tr>';
                    return;
                }
                
                if (meta) {
                    currentPage = meta.current_page;
                    totalPages = meta.last_page;
                    updatePagination('admin');
                }
                
                tbody.innerHTML = '';
                scores.forEach(s => {
                    const gradeClass = s.grade === 'F' ? 'text-red-500 bg-red-50' : 'text-green-500 bg-green-50';
                    tbody.innerHTML += `
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-bold">${escapeHtml(s.student_name)}</div>
                                <div class="text-xs text-gray-400">ID: ${escapeHtml(s.student_id)}</div>
                             <\/td>
                            <td class="px-6 py-4 font-bold">${escapeHtml(s.exam_title)}<\/td>
                            <td class="px-6 py-4">${escapeHtml(s.class_name)}<\/td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-indigo-600">${escapeHtml(s.obtained_marks)}</span>
                                <span class="text-xs text-gray-400">/ ${escapeHtml(s.total_marks)}</span>
                             <\/td>
                            <td class="px-6 py-4"><span class="${gradeClass} px-3 py-1 rounded-xl text-xs font-bold">${escapeHtml(s.grade)}</span><\/td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick='openEditModal(${s.id}, "${escapeHtml(s.student_name)}", "${escapeHtml(s.exam_title)}", ${s.obtained_marks}, "${escapeHtml(s.teacher_remarks || '')}")' class="p-2 text-indigo-500 hover:bg-indigo-50 rounded-lg">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteScore(${s.id})" class="p-2 text-red-400 hover:bg-red-50 rounded-lg">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                             <\/td>
                         <\/tr>
                    `;
                });
            })
            .catch(err => {
                tbody.innerHTML = `<tr><td colspan="6" class="p-12 text-center text-red-500">Error: ${err.response?.data?.message || err.message}<\/td><\/tr>`;
            });
    }

    function loadTeacherScores(page = 1) {
        const tbody = document.getElementById('teacher-scores-list');
        tbody.innerHTML = '<tr><td colspan="6" class="p-12 text-center"><i class="fas fa-spinner fa-spin"></i> Loading...<\/td><\/tr>';
        
        axios.get(`/api/exam-scores?page=${page}&per_page=20`)
            .then(res => {
                const scores = res.data.data;
                const meta = res.data.meta;
                
                if (!scores || scores.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="p-12 text-center text-gray-400">No exam scores found for your subjects.<\/td><\/tr>';
                    return;
                }
                
                if (meta) {
                    currentPage = meta.current_page;
                    totalPages = meta.last_page;
                    updatePagination('teacher');
                }
                
                tbody.innerHTML = '';
                scores.forEach(s => {
                    const gradeClass = s.grade === 'F' ? 'text-red-500 bg-red-50' : 'text-green-500 bg-green-50';
                    tbody.innerHTML += `
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-bold">${escapeHtml(s.student_name)}</div>
                                <div class="text-xs text-gray-400">ID: ${escapeHtml(s.student_id)}</div>
                             <\/td>
                            <td class="px-6 py-4 font-bold">${escapeHtml(s.exam_title)}<\/td>
                            <td class="px-6 py-4">${escapeHtml(s.class_name)}<\/td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-indigo-600">${escapeHtml(s.obtained_marks)}</span>
                                <span class="text-xs text-gray-400">/ ${escapeHtml(s.total_marks)}</span>
                             <\/td>
                            <td class="px-6 py-4"><span class="${gradeClass} px-3 py-1 rounded-xl text-xs font-bold">${escapeHtml(s.grade)}</span><\/td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick='openEditModal(${s.id}, "${escapeHtml(s.student_name)}", "${escapeHtml(s.exam_title)}", ${s.obtained_marks}, "${escapeHtml(s.teacher_remarks || '')}")' class="p-2 text-indigo-500 hover:bg-indigo-50 rounded-lg">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteScore(${s.id})" class="p-2 text-red-400 hover:bg-red-50 rounded-lg">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                             <\/td>
                         <\/tr>
                    `;
                });
            })
            .catch(err => {
                tbody.innerHTML = `<td><td colspan="6" class="p-12 text-center text-red-500">Error: ${err.response?.data?.message || err.message}<\/td><\/tr>`;
            });
    }

    function loadStudentScores() {
        const grid = document.getElementById('student-scores-grid');
        grid.innerHTML = '<div class="col-span-full text-center py-20"><i class="fas fa-spinner fa-spin text-3xl"></i><br>Loading...</div>';
        
        axios.get('/api/exam-scores/my-scores')
            .then(res => {
                const scores = res.data.data || res.data;
                
                if (!scores || scores.length === 0) {
                    grid.innerHTML = '<div class="col-span-full text-center py-20 text-gray-400">No exam scores found.</div>';
                    return;
                }
                
                grid.innerHTML = '';
                scores.forEach(s => {
                    const gradeClass = s.grade === 'F' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600';
                    grid.innerHTML += `
                        <div class="bg-white rounded-2xl p-6 shadow-sm border">
                            <div class="flex justify-between items-start mb-4">
                                <span class="${gradeClass} px-3 py-1 rounded-xl text-xs font-bold">${escapeHtml(s.grade || '-')}</span>
                                <span class="text-xs text-gray-400">${escapeHtml(s.class_name || 'Class')}</span>
                            </div>
                            <h3 class="font-bold text-xl mb-1">${escapeHtml(s.exam_title || 'Exam')}</h3>
                            <div class="flex items-end gap-2 mb-4">
                                <span class="text-3xl font-bold text-indigo-600">${escapeHtml(s.obtained_marks || 0)}</span>
                                <span class="text-sm text-gray-400">/ ${escapeHtml(s.total_marks || 100)}</span>
                            </div>
                            ${s.teacher_remarks ? `<div class="text-sm text-gray-500 bg-gray-50 p-3 rounded-xl">${escapeHtml(s.teacher_remarks)}</div>` : ''}
                        </div>
                    `;
                });
            })
            .catch(err => {
                grid.innerHTML = `<div class="col-span-full text-center py-20 text-red-500">Error: ${err.response?.data?.message || err.message}</div>`;
            });
    }

    function loadParentScores() {
        const grid = document.getElementById('parent-scores-grid');
        grid.innerHTML = '<div class="col-span-full text-center py-20"><i class="fas fa-spinner fa-spin text-3xl"></i><br>Loading...</div>';
        
        axios.get('/api/exam-scores/parent-scores')
            .then(res => {
                const scores = res.data.data || res.data;
                
                if (!scores || scores.length === 0) {
                    grid.innerHTML = '<div class="col-span-full text-center py-20 text-gray-400">No exam scores found for your children.</div>';
                    return;
                }
                
                grid.innerHTML = '';
                scores.forEach(s => {
                    const gradeClass = s.grade === 'F' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600';
                    grid.innerHTML += `
                        <div class="bg-white rounded-2xl p-6 shadow-sm border">
                            <div class="flex justify-between items-start mb-4">
                                <span class="${gradeClass} px-3 py-1 rounded-xl text-xs font-bold">${escapeHtml(s.grade || '-')}</span>
                                <span class="text-xs text-gray-400">${escapeHtml(s.class_name || 'Class')}</span>
                            </div>
                            <h3 class="font-bold text-xl mb-1">${escapeHtml(s.exam_title || 'Exam')}</h3>
                            <p class="text-sm text-gray-500 mb-2">Student: ${escapeHtml(s.student_name)}</p>
                            <div class="flex items-end gap-2 mb-4">
                                <span class="text-3xl font-bold text-indigo-600">${escapeHtml(s.obtained_marks || 0)}</span>
                                <span class="text-sm text-gray-400">/ ${escapeHtml(s.total_marks || 100)}</span>
                            </div>
                            ${s.teacher_remarks ? `<div class="text-sm text-gray-500 bg-gray-50 p-3 rounded-xl">${escapeHtml(s.teacher_remarks)}</div>` : ''}
                        </div>
                    `;
                });
            })
            .catch(err => {
                grid.innerHTML = `<div class="col-span-full text-center py-20 text-red-500">Error: ${err.response?.data?.message || err.message}</div>`;
            });
    }

    function updatePagination(viewType) {
        const prevBtn = document.getElementById(viewType === 'admin' ? 'prevBtn' : 'teacherPrevBtn');
        const nextBtn = document.getElementById(viewType === 'admin' ? 'nextBtn' : 'teacherNextBtn');
        const pageInfo = document.getElementById(viewType === 'admin' ? 'page-info' : 'teacherPageInfo');
        
        if (pageInfo) pageInfo.innerText = `Page ${currentPage} of ${totalPages}`;
        if (prevBtn) prevBtn.disabled = (currentPage === 1);
        if (nextBtn) nextBtn.disabled = (currentPage === totalPages);
        
        if (prevBtn) {
            const newPrev = prevBtn.cloneNode(true);
            prevBtn.parentNode.replaceChild(newPrev, prevBtn);
            newPrev.onclick = () => {
                if (viewType === 'admin') loadAdminScores(currentPage - 1);
                else loadTeacherScores(currentPage - 1);
            };
        }
        
        if (nextBtn) {
            const newNext = nextBtn.cloneNode(true);
            nextBtn.parentNode.replaceChild(newNext, nextBtn);
            newNext.onclick = () => {
                if (viewType === 'admin') loadAdminScores(currentPage + 1);
                else loadTeacherScores(currentPage + 1);
            };
        }
    }

    function deleteScore(id) {
        if (confirm('Are you sure you want to delete this score?')) {
            axios.delete(`/api/exam-scores/${id}`)
                .then(() => {
                    if (userRole === 1) {
                        loadAdminScores(currentPage);
                    } else {
                        loadTeacherScores(currentPage);
                    }
                })
                .catch(err => alert('Error: ' + (err.response?.data?.message || err.message)));
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    window.openCreateModal = openCreateModal;
    window.openEditModal = openEditModal;
    window.closeModal = closeModal;
    window.deleteScore = deleteScore;
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/exam/scores.blade.php ENDPATH**/ ?>