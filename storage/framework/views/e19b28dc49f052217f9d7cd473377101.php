

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">📝 Examination Management</h2>
            <p class="text-sm text-gray-500">Schedule exams and manage details.</p>
        </div>
        <div class="flex gap-2">
            <div class="relative">
                <input type="text" id="mainSearch" placeholder="Search exams..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none w-64"
                    onkeyup="debounceSearch()">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <button id="scheduleExamBtn" onclick="openModal()" class="hidden bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow items-center transition">
                <i class="fas fa-plus mr-2"></i> Schedule Exam
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Exam Name</th>
                    <th class="px-6 py-4">Class & Subject</th>
                    <th class="px-6 py-4">Date & Time</th>
                    <th class="px-6 py-4">Marks (Pass/Total)</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-right action-col hidden">Actions</th>
                </tr>
            </thead>
            <tbody id="exam-list" class="divide-y divide-gray-100 text-sm">
                <tr><td colspan="6" class="p-8 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl text-indigo-500"></i> Loading exams...<\/td><\/tr>
            </tbody>
        </table>

        <div class="p-4 bg-gray-50 border-t flex justify-between items-center" id="pagination-controls">
            <button id="prevBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50" disabled><i class="fas fa-chevron-left"></i> Previous</button>
            <span id="page-info" class="text-xs text-gray-500">Page 1</span>
            <button id="nextBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50" disabled>Next <i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</div>

<div id="examModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl transform transition-all m-4">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <div>
                <h3 class="font-bold text-xl text-gray-800" id="modalTitle">Schedule Exam</h3>
                <p class="text-xs text-gray-500">Set exam details, class, and subject.</p>
            </div>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div class="p-8">
            <form id="examForm">
                <input type="hidden" name="id" id="examId">
                <input type="hidden" name="academic_year_id" id="yearId">

                <div class="grid grid-cols-3 gap-6 mb-6">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Exam Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" placeholder="e.g. Mid-Term Mathematics" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Status</label>
                        <select name="status" id="status" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="scheduled">Scheduled</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="relative group">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Class <span class="text-red-500">*</span></label>
                        <div id="classContainer">
                            <div class="text-sm text-gray-500" id="classLoading">Loading your classes...</div>
                        </div>
                        <input type="hidden" name="school_class_id" id="classId" required>
                    </div>

                    <div class="relative group">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Subject <span class="text-red-500">*</span></label>
                        <div id="subjectContainer">
                            <div class="text-sm text-gray-500" id="subjectLoading">Select a class first</div>
                        </div>
                        <input type="hidden" name="subject_id" id="subjectId" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Exam Date <span class="text-red-500">*</span></label>
                        <input type="date" name="exam_date" id="examDate" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Start Time</label>
                        <input type="time" name="start_time" id="startTime" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Total Marks</label>
                        <input type="number" name="total_marks" id="totalMarks" value="100" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Passing Marks</label>
                        <input type="number" name="passing_marks" id="passingMarks" value="35" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Description (Optional)</label>
                    <textarea name="description" id="description" rows="2" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                </div>

                <div class="pt-6 mt-6 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-bold">Cancel</button>
                    <button type="submit" id="submitBtn" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md">Save Exam</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let currentPage = 1, searchTimer = null, currentYearId = null;
    let allSubjects = [];
    let globalUserRole = 4;
    let teacherClasses = [];
    let selectedClassId = null;

    document.addEventListener('DOMContentLoaded', () => {
        axios.get('/api/academic-years/current')
            .then(res => {
                const data = res.data.data || res.data;
                if (data?.id) {
                    currentYearId = data.id;
                    const yearInput = document.getElementById('yearId');
                    if (yearInput) yearInput.value = currentYearId;
                }
            })
            .finally(() => {
                loadExams(1);
            });

        const form = document.getElementById('examForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const id = document.getElementById('examId').value;
                const data = Object.fromEntries(new FormData(this).entries());
                const btn = document.getElementById('submitBtn');
                
                if (!document.getElementById('classId').value) {
                    alert('Please select a class');
                    return;
                }
                if (!document.getElementById('subjectId').value) {
                    alert('Please select a subject');
                    return;
                }
                
                btn.disabled = true;
                btn.innerText = 'Saving...';

                const method = id ? 'put' : 'post';
                const url = id ? `/api/exams/${id}` : '/api/exams';

                axios({ method, url, data }).then(() => {
                    closeModal(); 
                    loadExams(currentPage);
                }).catch(err => {
                    alert(err.response?.data?.message || 'Failed to save.');
                }).finally(() => {
                    btn.disabled = false;
                    btn.innerText = 'Save Exam';
                });
            });
        }
        
        document.getElementById('prevBtn').onclick = () => loadExams(currentPage - 1, document.getElementById('mainSearch').value);
        document.getElementById('nextBtn').onclick = () => loadExams(currentPage + 1, document.getElementById('mainSearch').value);
    });

    function loadExams(page = 1, query = '') {
        const list = document.getElementById('exam-list');
        list.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-gray-400"><i class="fas fa-spinner fa-spin text-2xl text-indigo-500"></i> Loading exams...<\/td><\/tr>';

        axios.get(`/api/exams?page=${page}&search=${query}`)
            .then(res => {
                if (res.data && res.data.user_role) {
                    globalUserRole = parseInt(res.data.user_role);
                }

                if (globalUserRole === 1 || globalUserRole === 2) {
                    const btn = document.getElementById('scheduleExamBtn');
                    if (btn) {
                        btn.classList.remove('hidden');
                        btn.classList.add('flex');
                    }
                    document.querySelectorAll('.action-col').forEach(el => el.classList.remove('hidden'));
                    
                    if (!window.dataLoaded) {
                        loadTeacherClasses();
                        if (globalUserRole !== 2) {
                            loadSubjects();
                        }
                        window.dataLoaded = true;
                    }
                }

                list.innerHTML = '';
                const exams = res.data.data;
                const meta = res.data.meta;
                const colSpan = (globalUserRole === 1 || globalUserRole === 2) ? 6 : 5;

                if (!exams || !exams.length) {
                    list.innerHTML = `<tr><td colspan="${colSpan}" class="p-8 text-center text-gray-400">No exams scheduled.<\/td><\/tr>`;
                    return;
                }

                if (meta) {
                    currentPage = meta.current_page;
                    document.getElementById('page-info').innerText = `Page ${meta.current_page} of ${meta.last_page}`;
                    document.getElementById('prevBtn').disabled = (meta.current_page === 1);
                    document.getElementById('nextBtn').disabled = (meta.current_page === meta.last_page);
                }

                exams.forEach(exam => {
                    const classInfo = exam.class ? (exam.class.class_name || exam.class.name) : 'N/A';
                    const subjectInfo = exam.subject ? exam.subject.name : 'N/A';
                    const examDate = exam.date || 'TBD';
                    
                    const statusBadge = {
                        'scheduled': 'bg-blue-100 text-blue-700 border-blue-200',
                        'completed': 'bg-green-100 text-green-700 border-green-200',
                        'cancelled': 'bg-red-100 text-red-700 border-red-200'
                    }[exam.status] || 'bg-gray-100 text-gray-700 border-gray-200';

                    let actionButtons = '';
                    if (globalUserRole === 1 || globalUserRole === 2) {
                        actionButtons = `
                            <td class="px-6 py-4 text-right space-x-3 action-col">
                                <button onclick="editExam(${exam.id})" class="text-indigo-500 hover:text-indigo-700 transition bg-indigo-50 p-2 rounded">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteExam(${exam.id})" class="text-red-500 hover:text-red-700 transition bg-red-50 p-2 rounded">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        `;
                    }

                    list.innerHTML += `
                        <tr class="hover:bg-gray-50 transition border-b border-gray-100 last:border-0">
                            <td class="px-6 py-4 font-bold text-gray-800">${escapeHtml(exam.name)}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-700">${escapeHtml(classInfo)}</div>
                                <div class="text-xs text-gray-500">${escapeHtml(subjectInfo)}</div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <div class="font-bold text-gray-700"><i class="far fa-calendar-alt mr-1 text-indigo-400"></i> ${escapeHtml(examDate)}</div>
                                <div class="text-gray-500 mt-1"><i class="far fa-clock mr-1 text-gray-400"></i> ${exam.start_time || '-'}</div>
                            </td>
                            <td class="px-6 py-4 font-mono text-sm">
                                <span class="text-green-600 font-bold">${exam.passing_marks}</span> <span class="text-gray-400">/ ${exam.total_marks}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="${statusBadge} border text-[10px] px-2.5 py-1 rounded-full font-bold uppercase tracking-wider">${escapeHtml(exam.status)}</span>
                            </td>
                            ${actionButtons}
                        </tr>
                    `;
                });
            })
            .catch(() => {
                list.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-red-500 border border-red-100 bg-red-50 rounded-lg font-bold">Failed to load exams. Please try again.<\/td><\/tr>';
            });
    }

    function loadTeacherClasses() {
        if (globalUserRole === 2) {
            axios.get('/api/teachers/my-assigned-classes')
                .then(res => {
                    const classIds = res.data.class_ids || [];
                    axios.get('/api/classes')
                        .then(classRes => {
                            const allClassesData = classRes.data.data || classRes.data;
                            teacherClasses = allClassesData.filter(c => classIds.includes(c.id));
                            renderClassButtons();
                        })
                        .catch(() => {});
                })
                .catch(() => {
                    renderClassButtons();
                });
        } else {
            axios.get('/api/classes')
                .then(res => {
                    teacherClasses = res.data.data || res.data;
                    renderClassButtons();
                })
                .catch(() => {});
        }
    }

    function renderClassButtons() {
        const container = document.getElementById('classContainer');
        if (!container) return;
        
        if (!teacherClasses || teacherClasses.length === 0) {
            container.innerHTML = '<div class="text-sm text-red-500">No classes assigned to you.</div>';
            return;
        }
        
        let buttonsHtml = '<div class="flex flex-wrap gap-2">';
        teacherClasses.forEach(cls => {
            const className = cls.class_name || cls.name;
            buttonsHtml += `
                <button type="button" 
                    onclick="selectClass(${cls.id}, '${escapeHtml(className)}')"
                    class="class-btn px-4 py-2 border border-gray-300 rounded-lg hover:bg-indigo-50 hover:border-indigo-500 transition text-sm">
                    ${escapeHtml(className)}
                </button>
            `;
        });
        buttonsHtml += '</div>';
        container.innerHTML = buttonsHtml;
    }

    function selectClass(classId, className) {
        document.querySelectorAll('.class-btn').forEach(btn => {
            btn.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600');
            btn.classList.add('border-gray-300', 'hover:bg-indigo-50');
        });
        document.querySelectorAll('.class-btn').forEach(btn => {
            if (btn.innerText === className) {
                btn.classList.remove('border-gray-300', 'hover:bg-indigo-50');
                btn.classList.add('bg-indigo-600', 'text-white', 'border-indigo-600');
            }
        });
        document.getElementById('classId').value = classId;
        selectedClassId = classId;

        if (globalUserRole === 2) {
            loadSubjectsForClass(classId);
        } else {
            renderSubjectButtons(allSubjects);
        }
    }

    function loadSubjectsForClass(classId) {
        const container = document.getElementById('subjectContainer');
        if (container) {
            container.innerHTML = '<div class="text-sm text-gray-500">Loading subjects...</div>';
        }
        axios.get(`/api/teachers/my-subjects/${classId}`)
            .then(res => {
                let subjects = res.data.subjects || res.data.data || res.data;
                if (Array.isArray(subjects) && subjects.length > 0 && subjects[0].subject) {
                    subjects = subjects.map(s => s.subject);
                }
                if (!Array.isArray(subjects)) {
                    subjects = [];
                }
                renderSubjectButtons(subjects);
            })
            .catch(() => {
                if (container) {
                    container.innerHTML = '<div class="text-sm text-red-500">Failed to load subjects.</div>';
                }
            });
    }

    function loadSubjects() {
        axios.get('/api/subjects')
            .then(res => { 
                allSubjects = res.data.data || res.data;
                renderSubjectButtons(allSubjects);
            })
            .catch(() => {});
    }

    function renderSubjectButtons(subjects) {
        const container = document.getElementById('subjectContainer');
        if (!container) return;
        
        if (!subjects || subjects.length === 0) {
            container.innerHTML = '<div class="text-sm text-red-500">No subjects available for this class.</div>';
            return;
        }
        
        let buttonsHtml = '<div class="flex flex-wrap gap-2">';
        subjects.forEach(subject => {
            const subjectId = subject.id;
            const subjectName = subject.name;
            buttonsHtml += `
                <button type="button" 
                    onclick="selectSubject(${subjectId}, '${escapeHtml(subjectName)}')"
                    class="subject-btn px-4 py-2 border border-gray-300 rounded-lg hover:bg-indigo-50 hover:border-indigo-500 transition text-sm">
                    ${escapeHtml(subjectName)}
                </button>
            `;
        });
        buttonsHtml += '</div>';
        container.innerHTML = buttonsHtml;
    }

    function selectSubject(subjectId, subjectName) {
        document.querySelectorAll('.subject-btn').forEach(btn => {
            btn.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600');
            btn.classList.add('border-gray-300', 'hover:bg-indigo-50');
        });
        document.querySelectorAll('.subject-btn').forEach(btn => {
            if (btn.innerText === subjectName) {
                btn.classList.remove('border-gray-300', 'hover:bg-indigo-50');
                btn.classList.add('bg-indigo-600', 'text-white', 'border-indigo-600');
            }
        });
        document.getElementById('subjectId').value = subjectId;
    }

    function deleteExam(id) {
        if (confirm('Delete this exam?')) {
            axios.delete(`/api/exams/${id}`)
                .then(() => {
                    loadExams(currentPage, document.getElementById('mainSearch').value);
                })
                .catch(() => {
                    alert('Failed to delete exam.');
                });
        }
    }

    window.editExam = function(id) {
        axios.get(`/api/exams/${id}`)
            .then(res => {
                const exam = res.data.data || res.data;
                
                document.getElementById('examId').value = exam.id;
                document.getElementById('name').value = exam.name;
                document.getElementById('status').value = exam.status;
                document.getElementById('examDate').value = exam.date;
                document.getElementById('startTime').value = exam.start_time;
                document.getElementById('totalMarks').value = exam.total_marks;
                document.getElementById('passingMarks').value = exam.passing_marks;
                document.getElementById('description').value = exam.description;
                
                const classId = exam.class?.id;
                const className = exam.class?.class_name || exam.class?.name;
                const subjectId = exam.subject?.id;
                const subjectName = exam.subject?.name;
                
                if (classId) {
                    selectClass(classId, className);
                    if (globalUserRole === 2) {
                        axios.get(`/api/teachers/my-subjects/${classId}`)
                            .then(res => {
                                let subjects = res.data.subjects || res.data.data || res.data;
                                if (Array.isArray(subjects) && subjects.length > 0 && subjects[0].subject) {
                                    subjects = subjects.map(s => s.subject);
                                }
                                if (!Array.isArray(subjects)) subjects = [];
                                renderSubjectButtons(subjects);
                                setTimeout(() => {
                                    if (subjectId) {
                                        selectSubject(subjectId, subjectName);
                                    }
                                }, 100);
                            })
                            .catch(() => {});
                    } else {
                        if (subjectId) {
                            selectSubject(subjectId, subjectName);
                        }
                    }
                }

                document.getElementById('modalTitle').innerText = 'Edit Exam';
                const modal = document.getElementById('examModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            })
            .catch(() => {
                alert('Failed to load exam details.');
            });
    };

    function debounceSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadExams(1, document.getElementById('mainSearch').value), 500);
    }

    function openModal() {
        const modal = document.getElementById('examModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        document.getElementById('examForm').reset();
        document.getElementById('examId').value = '';
        document.getElementById('classId').value = '';
        document.getElementById('subjectId').value = '';
        document.getElementById('modalTitle').innerText = 'Schedule Exam';
        if (currentYearId) document.getElementById('yearId').value = currentYearId;
        
        document.querySelectorAll('.class-btn, .subject-btn').forEach(btn => {
            btn.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600');
            btn.classList.add('border-gray-300', 'hover:bg-indigo-50');
        });
        
        const subjectContainer = document.getElementById('subjectContainer');
        if (subjectContainer) {
            subjectContainer.innerHTML = '<div class="text-sm text-gray-500">Select a class first</div>';
        }
    }

    function closeModal() { 
        const modal = document.getElementById('examModal');
        modal.classList.add('hidden'); 
        modal.classList.remove('flex');
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/exam/exams.blade.php ENDPATH**/ ?>