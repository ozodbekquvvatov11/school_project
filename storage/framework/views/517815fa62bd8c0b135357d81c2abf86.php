

<?php $__env->startSection('content'); ?>
    <?php
        $days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday'];
    ?>

    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

    <div class="max-w-6xl mx-auto px-4 py-6">

        <div id="admin-search-panel" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8 hidden">
            <div class="flex flex-col md:flex-row gap-4 items-end">
                <div class="w-full md:w-1/3 relative" id="search-container">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Select Class</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400 z-10"></i>
                        <input type="text" id="class-search-input" placeholder="Type class name..." autocomplete="off"
                            class="w-full border border-gray-300 rounded-lg py-2.5 pl-10 pr-3 text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition-colors">
                    </div>
                    <div id="class-results-dropdown"
                        class="hidden absolute top-full left-0 right-0 bg-white border border-gray-200 rounded-lg shadow-xl mt-1 max-h-60 overflow-y-auto z-50">
                    </div>
                </div>

                <div class="w-full md:w-1/3">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Select Section</label>
                    <select id="section-select"
                        class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none bg-gray-50 disabled:opacity-50"
                        disabled>
                        <option value="">-- First Choose Class --</option>
                    </select>
                </div>

                <button onclick="loadTimetable()"
                    class="w-full md:w-auto bg-indigo-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-indigo-700 shadow-md transition">
                    <i class="fas fa-search mr-2"></i> Load Timetable
                </button>
            </div>
        </div>

        <div id="timetable-wrapper">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800" id="timetable-title">
                    📅 Weekly Schedule
                </h3>
                <button onclick="openAddModal()" id="add-entry-btn"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-sm transition items-center gap-2 hidden">
                    <i class="fas fa-plus"></i> Add Entry
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4" id="timetable-list">
                <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dayKey => $dayName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-200 h-full" data-day="<?php echo e($dayKey); ?>">
                        <h4
                            class="font-bold text-gray-400 border-b border-gray-200 pb-2 mb-3 text-center uppercase text-xs tracking-wider">
                            <?php echo e($dayName); ?>

                        </h4>
                        <div class="space-y-3" id="day-<?php echo e($dayKey); ?>-content">
                            <div
                                class="text-center py-6 text-gray-300 text-xs italic border-2 border-dashed border-gray-200 rounded-lg">
                                <i class="fas fa-spinner fa-spin mr-2"></i> Loading...
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div id="entryModal"
        class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50 backdrop-blur-sm"
        style="display: none;">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl mx-4">
            <div class="p-6 border-b border-gray-200">
                <h3 class="font-bold text-xl">Add Schedule Entry</h3>
            </div>
            <form id="entryForm" class="p-6 space-y-4">
                <input type="hidden" name="section_id" id="form-section-id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                    <select name="subject_id" id="subject-select"
                        class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500" required>
                        <option value="">Select Subject</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Teacher *</label>
                    <select name="teacher_id" id="teacher-select"
                        class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500" required>
                        <option value="">Select Teacher</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Day of Week *</label>
                    <select name="day_of_week"
                        class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500" required>
                        <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Time *</label>
                        <input type="time" name="start_time"
                            class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">End Time *</label>
                        <input type="time" name="end_time"
                            class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500"
                            required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Number</label>
                    <input type="text" name="room_number" placeholder="e.g., Room 101"
                        class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium transition">Cancel</button>
                    <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 shadow-sm transition">Save
                        Entry</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        const SCHOOL_TOKEN = localStorage.getItem('school_token');
        const USER_INFO = localStorage.getItem('user_info');

        let API_TOKEN = '';
        let isAdmin = false;
        let userRole = 4;
        let tomSelectSubject = null;
        let tomSelectTeacher = null;

        if (SCHOOL_TOKEN && SCHOOL_TOKEN.length >= 40) {
            API_TOKEN = SCHOOL_TOKEN;
        } else if (USER_INFO) {
            try {
                const userData = JSON.parse(USER_INFO);
                if (userData && userData.token) {
                    API_TOKEN = userData.token;
                }
            } catch (e) {}
        }

        if (API_TOKEN) {
            axios.defaults.headers.common['Authorization'] = 'Bearer ' + API_TOKEN;
        }

        axios.defaults.withCredentials = true;
        axios.defaults.headers.common['Accept'] = 'application/json';

        document.addEventListener('DOMContentLoaded', () => {
            if (!API_TOKEN) {
                showError(
                    'Not logged in. Please <a href="/login" class="underline text-indigo-600 font-medium">log in</a>.'
                    );
                return;
            }

            axios.get('/api/user')
                .then(res => {
                    const user = res.data;
                    userRole = user.role_id ?? 4;
                    isAdmin = (userRole === 1);

                    if (isAdmin) {
                        document.getElementById('admin-search-panel').classList.remove('hidden');
                        const btn = document.getElementById('add-entry-btn');
                        btn.classList.remove('hidden');
                        btn.classList.add('flex');
                        initAdminSearch();

                        // Initialize Tom Select for modal
                        initTomSelect();

                        axios.get('/api/classes').then(res => {
                            const classes = res.data.data || res.data;
                            if (classes && classes.length > 0) {
                                const firstClass = classes[0];
                                document.getElementById('class-search-input').value = firstClass.name ||
                                    firstClass.class_name;

                                axios.get(`/api/sections?school_class_id=${firstClass.id}`).then(
                                sRes => {
                                    const sections = sRes.data.data || sRes.data;
                                    const sel = document.getElementById('section-select');
                                    sel.innerHTML =
                                        '<option value="">-- Select Section --</option>';

                                    if (sections && sections.length > 0) {
                                        sections.forEach(s => {
                                            sel.innerHTML +=
                                                `<option value="${s.id}">${escapeHtml(s.name)}</option>`;
                                        });
                                        sel.disabled = false;
                                        sel.value = sections[0].id;
                                        loadTimetable();
                                    }
                                });
                            }
                        }).catch(() => {});
                    } else {
                        loadMyTimetable();
                    }
                })
                .catch(() => {
                    showError(
                        'Could not verify session. Please <a href="/login" class="underline text-indigo-600 font-medium">log in again</a>.'
                        );
                });
        });

        function initTomSelect() {
            // Load subjects into Tom Select
            axios.get('/api/subjects').then(r => {
                const subjects = r.data.data || r.data;
                const subjectSelect = document.getElementById('subject-select');
                subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                subjects.forEach(s => {
                    subjectSelect.innerHTML += `<option value="${s.id}">${escapeHtml(s.name)}</option>`;
                });

                if (tomSelectSubject) tomSelectSubject.destroy();
                tomSelectSubject = new TomSelect('#subject-select', {
                    create: false,
                    sortField: {
                        field: "text",
                        order: "asc"
                    },
                    placeholder: "Search subject...",
                    searchField: ["text"],
                    maxOptions: 50
                });
            }).catch(() => {});

            // Load teachers into Tom Select
            axios.get('/api/teachers').then(r => {
                const teachers = r.data.data || r.data;
                const teacherSelect = document.getElementById('teacher-select');
                teacherSelect.innerHTML = '<option value="">Select Teacher</option>';
                teachers.forEach(t => {
                    const name = t.full_name || t.user?.full_name || 'Unknown';
                    teacherSelect.innerHTML += `<option value="${t.id}">${escapeHtml(name)}</option>`;
                });

                if (tomSelectTeacher) tomSelectTeacher.destroy();
                tomSelectTeacher = new TomSelect('#teacher-select', {
                    create: false,
                    sortField: {
                        field: "text",
                        order: "asc"
                    },
                    placeholder: "Search teacher...",
                    searchField: ["text"],
                    maxOptions: 50
                });
            }).catch(() => {});
        }

        async function loadMyTimetable() {
            showLoadingState();
            try {
                const response = await axios.get('/api/timetables/my');
                const data = response.data?.data || response.data || [];

                if (data.length === 0) {
                    showError('No timetable found. Please contact your administrator to assign classes.');
                } else {
                    renderTimetable(data, userRole === 2 ? 'teacher' : 'student');
                }
            } catch (error) {
                const status = error.response?.status;
                if (status === 404) {
                    showError('No timetable has been assigned to your account yet.');
                } else if (status === 401) {
                    showError(
                        'Session expired. Please <a href="/login" class="underline text-indigo-600 font-medium">log in again</a>.'
                        );
                } else {
                    showError('Could not load your schedule. Please refresh the page.');
                }
            }
        }

        async function loadTimetable() {
            if (!isAdmin) return;
            const sectionId = document.getElementById('section-select')?.value;
            if (!sectionId) {
                alert('Please select a class and section first.');
                return;
            }
            showLoadingState();
            try {
                const response = await axios.get(`/api/timetables/section/${sectionId}`);
                const data = response.data?.data || response.data || [];
                renderTimetable(data, 'student');
                updateTitle();
            } catch (error) {
                showError(error.response?.status === 404 ? 'No timetable found for this section.' :
                    'Failed to load timetable.');
            }
        }

        function renderTimetable(entries, viewMode) {
            const days = {
                1: 'Monday',
                2: 'Tuesday',
                3: 'Wednesday',
                4: 'Thursday',
                5: 'Friday'
            };

            for (let dayKey = 1; dayKey <= 5; dayKey++) {
                const container = document.getElementById(`day-${dayKey}-content`);
                if (!container) continue;

                const dayEntries = entries
                    .filter(e => (e.day && e.day.index == dayKey) || e.day_of_week == dayKey)
                    .sort((a, b) => {
                        const tA = a.time_slot?.start || a.start_time || '00:00';
                        const tB = b.time_slot?.start || b.start_time || '00:00';
                        return tA.localeCompare(tB);
                    });

                if (!dayEntries.length) {
                    container.innerHTML = `
                    <div class="text-center py-8 text-gray-400 text-sm border-2 border-dashed border-gray-200 rounded-lg bg-white">
                        <i class="fas fa-clock mb-2 block text-gray-300"></i>No classes scheduled
                    </div>`;
                    continue;
                }

                container.innerHTML = dayEntries.map(entry => {
                    const subject = entry.subject?.name || 'N/A';
                    const startTime = (entry.time_slot?.start || entry.start_time || '00:00').substring(0, 5);
                    const endTime = (entry.time_slot?.end || entry.end_time || '00:00').substring(0, 5);
                    const room = entry.room_number ?
                        `<div class="text-xs text-gray-400 mt-1"><i class="fas fa-door-open mr-1"></i>${escapeHtml(entry.room_number)}</div>` :
                        '';

                    let info = '';
                    if (viewMode === 'teacher' || userRole === 2) {
                        const raw = entry.section?.schoolClass?.name ?
                            `${entry.section.schoolClass.name} - ${entry.section.name}` :
                            (entry.section?.name || 'Class');
                        info = `<i class="fas fa-users mr-1 text-gray-400"></i>${escapeHtml(raw)}`;
                    } else {
                        info =
                            `<i class="fas fa-user mr-1 text-gray-400"></i>${escapeHtml(entry.teacher?.full_name || entry.teacher?.user?.full_name || 'Not Assigned')}`;
                    }

                    const del = isAdmin && entry.id ?
                        `<button onclick="deleteEntry(${entry.id})" class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition p-1"><i class="fas fa-trash-alt text-xs"></i></button>` :
                        '';

                    return `
                    <div class="bg-white p-3 rounded-lg shadow-sm border-l-4 border-indigo-500 relative group hover:shadow-md transition">
                        ${del}
                        <div class="font-semibold text-gray-800 text-sm pr-6">${escapeHtml(subject)}</div>
                        <div class="text-xs text-indigo-600 font-medium mt-1">${startTime} – ${endTime}</div>
                        <div class="text-xs text-gray-500 mt-1">${info}</div>
                        ${room}
                    </div>`;
                }).join('');
            }
        }

        function showLoadingState() {
            for (let d = 1; d <= 5; d++) {
                const c = document.getElementById(`day-${d}-content`);
                if (c) c.innerHTML =
                    `<div class="text-center py-8 text-indigo-500"><i class="fas fa-spinner fa-spin mr-2"></i>Loading...</div>`;
            }
        }

        function showError(message) {
            for (let d = 1; d <= 5; d++) {
                const c = document.getElementById(`day-${d}-content`);
                if (c) c.innerHTML =
                    `<div class="text-center py-8 text-red-500 text-sm"><i class="fas fa-exclamation-circle mr-2"></i>${message}</div>`;
            }
        }

        function updateTitle() {
            const title = document.getElementById('timetable-title');
            const cinput = document.getElementById('class-search-input');
            const ssel = document.getElementById('section-select');
            if (title && cinput?.value && ssel?.value) {
                title.innerHTML =
                    `📅 Weekly Schedule — ${escapeHtml(cinput.value)} › ${escapeHtml(ssel.options[ssel.selectedIndex]?.text)}`;
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const d = document.createElement('div');
            d.textContent = text;
            return d.innerHTML;
        }

        window.deleteEntry = function() {};
        window.openAddModal = function() {};
        window.closeModal = function() {};

        function initAdminSearch() {
            const searchInput = document.getElementById('class-search-input');
            let searchTimeout;

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    clearTimeout(searchTimeout);
                    const query = e.target.value.trim();
                    const dropdown = document.getElementById('class-results-dropdown');
                    if (query.length < 2) {
                        dropdown.classList.add('hidden');
                        return;
                    }
                    searchTimeout = setTimeout(() => {
                        axios.get(`/api/classes?search=${encodeURIComponent(query)}`)
                            .then(res => {
                                const classes = res.data.data || res.data;
                                dropdown.innerHTML = '';
                                dropdown.classList.remove('hidden');
                                if (!classes.length) {
                                    dropdown.innerHTML =
                                        '<div class="p-3 text-gray-500 text-sm">No classes found</div>';
                                    return;
                                }
                                classes.forEach(cls => {
                                    const div = document.createElement('div');
                                    div.className =
                                        'p-3 hover:bg-indigo-50 cursor-pointer text-sm border-b';
                                    div.innerHTML =
                                        `<i class="fas fa-graduation-cap mr-2 text-indigo-400"></i>${escapeHtml(cls.name || cls.class_name)}`;
                                    div.onclick = () => {
                                        searchInput.value = cls.name || cls.class_name;
                                        dropdown.classList.add('hidden');
                                        loadSections(cls.id);
                                    };
                                    dropdown.appendChild(div);
                                });
                            })
                            .catch(() => {
                                document.getElementById('class-results-dropdown').innerHTML =
                                    '<div class="p-3 text-red-500 text-sm">Error loading classes</div>';
                            });
                    }, 300);
                });

                document.addEventListener('click', e => {
                    const dd = document.getElementById('class-results-dropdown');
                    const sc = document.getElementById('search-container');
                    if (dd && sc && !sc.contains(e.target)) dd.classList.add('hidden');
                });
            }

            function loadSections(classId) {
                const sel = document.getElementById('section-select');
                sel.innerHTML = '<option value="">Loading sections...</option>';
                sel.disabled = true;
                axios.get(`/api/sections?school_class_id=${classId}`)
                    .then(res => {
                        const sections = res.data.data || res.data;
                        sel.innerHTML = '<option value="">-- Select Section --</option>';
                        if (!sections.length) {
                            sel.innerHTML = '<option value="">No sections available</option>';
                            sel.disabled = true;
                        } else {
                            sections.forEach(s => {
                                sel.innerHTML += `<option value="${s.id}">${escapeHtml(s.name)}</option>`;
                            });
                            sel.disabled = false;
                        }
                    })
                    .catch(() => {
                        sel.innerHTML = '<option value="">Error loading sections</option>';
                        sel.disabled = true;
                    });
            }

            window.openAddModal = function() {
                const sectionId = document.getElementById('section-select')?.value;
                if (!sectionId) {
                    alert('Please select a class and section first.');
                    return;
                }
                document.getElementById('form-section-id').value = sectionId;
                const modal = document.getElementById('entryModal');
                modal.style.display = 'flex';
                modal.classList.remove('hidden');

                // Refresh Tom Select options
                initTomSelect();
            };

            window.closeModal = function() {
                const modal = document.getElementById('entryModal');
                modal.style.display = 'none';
                modal.classList.add('hidden');
                document.getElementById('entryForm')?.reset();
            };

            const entryForm = document.getElementById('entryForm');
            if (entryForm) {
                entryForm.onsubmit = function(e) {
                    e.preventDefault();
                    const btn = this.querySelector('button[type="submit"]');
                    const orig = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
                    btn.disabled = true;

                    const formData = new FormData(this);
                    const data = {};
                    formData.forEach((value, key) => data[key] = value);

                    axios.post('/api/timetables', data)
                        .then(() => {
                            window.closeModal();
                            loadTimetable();
                        })
                        .catch(err => {
                            let errorMsg = 'Failed to save entry.';

                            // Handle duplicate entry error
                            if (err.response?.data?.message && err.response.data.message.includes(
                                    'Integrity constraint violation')) {
                                if (err.response.data.message.includes('teacher_time_unique')) {
                                    errorMsg =
                                        'This teacher is already scheduled for another class at the same time. Please choose a different time or teacher.';
                                } else if (err.response.data.message.includes('section_time_unique')) {
                                    errorMsg =
                                        'This section already has a class scheduled at this time. Please choose a different time slot.';
                                } else {
                                    errorMsg =
                                        'A scheduling conflict exists. Please check the teacher\'s availability and section schedule.';
                                }
                            } else if (err.response?.data?.message) {
                                errorMsg = err.response.data.message;
                            } else if (err.response?.data?.errors) {
                                const errors = err.response.data.errors;
                                errorMsg = Object.values(errors).flat().join('\n');
                            }

                            alert(errorMsg);
                        })
                        .finally(() => {
                            btn.innerHTML = orig;
                            btn.disabled = false;
                        });
                };
            }

            window.deleteEntry = function(id) {
                if (!confirm('Delete this entry?')) return;
                axios.delete(`/api/timetables/${id}`)
                    .then(() => loadTimetable())
                    .catch(() => {
                        alert('Failed to delete entry.');
                    });
            };
        }

        window.loadTimetable = loadTimetable;
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/academic/timetable.blade.php ENDPATH**/ ?>