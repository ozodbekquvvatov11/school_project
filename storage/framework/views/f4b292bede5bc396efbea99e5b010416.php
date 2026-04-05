

<?php $__env->startSection('content'); ?>
<div class="container mx-auto space-y-8" id="dashboard-container">
    
    <div id="loading" class="flex justify-center items-center h-64">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div x-cloak x-show="userRole === 1" class="space-y-8">
        
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-8 rounded-2xl shadow-xl text-white relative overflow-visible">
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-5 pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h2 class="text-3xl font-bold flex items-center gap-3">
                        Executive Overview 
                        <span id="current-session-badge" class="bg-white/20 text-xs px-3 py-1 rounded-full border border-white/30 hidden"></span>
                    </h2>
                    <p class="text-slate-400 opacity-90 mt-1">Real-time school data & insights.</p>
                </div>
                
                <div class="relative w-full md:w-1/2 flex gap-2 z-50">
                    <select id="searchFilter" onchange="performGlobalSearch()" class="bg-white text-slate-800 font-bold rounded-xl px-4 py-3 outline-none shadow-lg focus:ring-4 focus:ring-indigo-500/50 cursor-pointer border-none text-sm w-1/3">
                        <option value="all">All</option>
                        <option value="users">Users</option>
                        <option value="classes">Classes</option>
                    </select>
                    
                    <div class="relative flex-1">
                        <input type="text" id="adminGlobalSearch" placeholder="Find user, class, or record..." 
                            class="w-full pl-12 pr-4 py-3 rounded-xl text-slate-800 bg-white focus:ring-4 focus:ring-indigo-500/50 outline-none shadow-lg text-sm"
                            onkeyup="performGlobalSearch()" autocomplete="off">
                        <i class="fas fa-search absolute left-4 top-3.5 text-slate-400 text-lg"></i>
                        
                        <div id="searchResults" class="absolute w-full mt-2 bg-white rounded-xl shadow-2xl border border-slate-100 hidden max-h-[400px] overflow-y-auto">
                            </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Students</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1" id="adm-students">0</h3>
                </div>
                <div class="h-12 w-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 text-xl"><i class="fas fa-user-graduate"></i></div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Faculty Staff</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1" id="adm-teachers">0</h3>
                </div>
                <div class="h-12 w-12 bg-purple-50 rounded-full flex items-center justify-center text-purple-600 text-xl"><i class="fas fa-chalkboard-teacher"></i></div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Active Classes</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1" id="adm-classes">0</h3>
                </div>
                <div class="h-12 w-12 bg-orange-50 rounded-full flex items-center justify-center text-orange-600 text-xl"><i class="fas fa-school"></i></div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Avg Attendance</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1"><span id="adm-attendance">0</span>%</h3>
                </div>
                <div class="h-12 w-12 bg-green-50 rounded-full flex items-center justify-center text-green-600 text-xl"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Recently Added Users</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-slate-400 border-b border-slate-100">
                                <th class="pb-3 font-medium">Name</th>
                                <th class="pb-3 font-medium">Role</th>
                                <th class="pb-3 font-medium text-right">Joined</th>
                            </tr>
                        </thead>
                        <tbody id="recent-users-table">
                            </tbody>
                     </table>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 mb-4">School Notices</h3>
                <div id="notice-board-list" class="space-y-4"></div>
            </div>
        </div>
    </div>

    <div x-cloak x-show="userRole === 2" class="space-y-8">
        <div class="bg-gradient-to-r from-indigo-600 to-blue-500 p-8 rounded-2xl shadow-xl text-white">
            <h2 class="text-3xl font-bold">Teacher Portal</h2>
            <p class="text-indigo-100 mt-1">Manage your classes, students, and schedules.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-t-4 border-t-indigo-500">
                <h3 class="text-slate-500 text-sm font-bold uppercase">My Classes</h3>
                <p class="text-4xl font-bold text-slate-800 mt-2" id="teacher-classes-count">0</p>
                <a href="/admin/academic/timetable" class="text-indigo-500 text-sm font-bold mt-4 inline-block hover:underline">View Timetable &rarr;</a>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-t-4 border-t-purple-500">
                <h3 class="text-slate-500 text-sm font-bold uppercase">Pending Homework</h3>
                <p class="text-4xl font-bold text-slate-800 mt-2" id="teacher-homework-count">0</p>
                <a href="/admin/curriculum/homework" class="text-purple-500 text-sm font-bold mt-4 inline-block hover:underline">Grade Assignments &rarr;</a>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-t-4 border-t-emerald-500">
                <h3 class="text-slate-500 text-sm font-bold uppercase">Today's Attendance</h3>
                <p class="text-4xl font-bold text-slate-800 mt-2">Ready</p>
                <a href="/admin/tracking/attendance" class="text-emerald-500 text-sm font-bold mt-4 inline-block hover:underline">Take Register &rarr;</a>
            </div>
        </div>
    </div>

    <div x-cloak x-show="userRole === 3" class="space-y-8">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-500 p-8 rounded-2xl shadow-xl text-white">
            <h2 class="text-3xl font-bold">Parent Dashboard</h2>
            <p class="text-emerald-100 mt-1">Monitor your children's progress and school updates.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center space-x-4">
                <div class="h-14 w-14 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center text-2xl"><i class="fas fa-child"></i></div>
                <div>
                    <h3 class="text-slate-500 text-xs font-bold uppercase">Linked Children</h3>
                    <p class="text-2xl font-bold text-slate-800" id="parent-children-count">0</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center space-x-4">
                <div class="h-14 w-14 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center text-2xl"><i class="fas fa-star"></i></div>
                <div>
                    <h3 class="text-slate-500 text-xs font-bold uppercase">Recent Grades</h3>
                    <p class="text-sm font-bold text-amber-600 mt-1">View Report Cards</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center space-x-4">
                <div class="h-14 w-14 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-2xl"><i class="fas fa-file-invoice-dollar"></i></div>
                <div>
                    <h3 class="text-slate-500 text-xs font-bold uppercase">Pending Fees</h3>
                    <p class="text-2xl font-bold text-slate-800">$0.00</p>
                </div>
            </div>
        </div>
    </div>

    <div x-cloak x-show="userRole === 4" class="space-y-8">
        <div class="bg-gradient-to-r from-amber-500 to-orange-400 p-8 rounded-2xl shadow-xl text-white">
            <h2 class="text-3xl font-bold">Student Hub</h2>
            <p class="text-amber-100 mt-1">Stay on top of your assignments and exams.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 text-center">
                <div class="inline-block p-4 bg-orange-50 text-orange-500 rounded-full text-2xl mb-3"><i class="fas fa-book-open"></i></div>
                <h3 class="text-slate-800 font-bold text-xl" id="student-homework-count">0</h3>
                <p class="text-slate-500 text-xs font-bold uppercase mt-1">Due Homework</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 text-center">
                <div class="inline-block p-4 bg-red-50 text-red-500 rounded-full text-2xl mb-3"><i class="fas fa-file-alt"></i></div>
                <h3 class="text-slate-800 font-bold text-xl" id="student-exams-count">0</h3>
                <p class="text-slate-500 text-xs font-bold uppercase mt-1">Upcoming Exams</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 text-center">
                <div class="inline-block p-4 bg-green-50 text-green-500 rounded-full text-2xl mb-3"><i class="fas fa-calendar-check"></i></div>
                <h3 class="text-slate-800 font-bold text-xl"><span id="student-attendance">0</span>%</h3>
                <p class="text-slate-500 text-xs font-bold uppercase mt-1">My Attendance</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 text-center">
                <div class="inline-block p-4 bg-blue-50 text-blue-500 rounded-full text-2xl mb-3"><i class="fas fa-medal"></i></div>
                <h3 class="text-slate-800 font-bold text-xl">View</h3>
                <p class="text-slate-500 text-xs font-bold uppercase mt-1">Latest Grades</p>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', loadDashboardData);

    function loadDashboardData() {
        axios.get('/api/dashboard')
            .then(res => {
                document.getElementById('loading').classList.add('hidden');
                const data = res.data.data;
                const role = data.role;
                
                if (role === 'admin') {
                    animateValue('adm-students', data.counts?.students || 0);
                    animateValue('adm-teachers', data.counts?.teachers || 0);
                    animateValue('adm-classes', data.counts?.classes || 0);
                    animateValue('adm-attendance', data.attendance_rate || 0);

                    const tbody = document.getElementById('recent-users-table');
                    if (data.recent_users && data.recent_users.length > 0) {
                        tbody.innerHTML = data.recent_users.map(u => {
                            let roleColor = u.role_id === 1 ? 'red' : (u.role_id === 2 ? 'purple' : (u.role_id === 3 ? 'blue' : 'green'));
                            let roleName = u.role_id === 1 ? 'Admin' : (u.role_id === 2 ? 'Teacher' : (u.role_id === 3 ? 'Parent' : 'Student'));
                            return `
                                <tr class="border-b border-slate-50 last:border-0 hover:bg-slate-50">
                                    <td class="py-3 font-bold text-slate-700">
                                        ${escapeHtml(u.name || u.full_name)} <br> <span class="text-xs text-slate-400 font-normal">${escapeHtml(u.email)}</span>
                                     </td>
                                    <td class="py-3"><span class="bg-${roleColor}-100 text-${roleColor}-700 text-[10px] font-bold px-2 py-1 rounded-full uppercase">${escapeHtml(roleName)}</span></td>
                                    <td class="py-3 text-right text-xs text-slate-400">${escapeHtml(u.joined)}</td>
                                 </tr>
                            `;
                        }).join('');
                    } else {
                        tbody.innerHTML = '<tr><td colspan="3" class="py-4 text-center text-slate-400">No recent users.<\/td><\/tr>';
                    }
                }

                if (role === 'teacher') {
                    animateValue('teacher-classes-count', data.counts?.classes || 0);
                    animateValue('teacher-homework-count', data.counts?.pending_homework || 0);
                }

                if (role === 'parent') {
                    animateValue('parent-children-count', data.counts?.children || 0);
                }

                if (role === 'student') {
                    animateValue('student-homework-count', data.counts?.due_homework || 0);
                    animateValue('student-exams-count', data.counts?.upcoming_exams || 0);
                    animateValue('student-attendance', data.attendance_rate || 0);
                }

                loadSharedWidgets();
            })
            .catch(() => {
                document.getElementById('loading').innerHTML = '<p class="text-red-500 font-bold">Failed to load data.</p>';
            });
    }

    function loadSharedWidgets() {
        axios.get('/api/announcements?per_page=4').then(res => {
            const list = document.getElementById('notice-board-list');
            if (!list) return;
            const notices = res.data.data || res.data;
            if (notices.length === 0) return list.innerHTML = '<div class="text-sm text-slate-400">No notices posted.</div>';
            
            list.innerHTML = notices.map(n => {
                const date = new Date(n.created_at).toLocaleDateString();
                return `
                    <div class="p-3 bg-slate-50 rounded-lg border-l-4 border-indigo-500">
                        <p class="text-[10px] font-bold uppercase text-slate-400 mb-1">${escapeHtml(date)}</p>
                        <h5 class="font-bold text-slate-800 text-sm">${escapeHtml(n.title)}</h5>
                    </div>`;
            }).join('');
        }).catch(() => {});
    }

    function animateValue(id, end) { 
        const obj = document.getElementById(id);
        if (!obj) return;
        obj.innerHTML = end; 
    }

    let globalSearchTimer = null;

    function performGlobalSearch() {
        clearTimeout(globalSearchTimer);
        const query = document.getElementById('adminGlobalSearch').value;
        const filter = document.getElementById('searchFilter').value;
        const resultsBox = document.getElementById('searchResults');

        if (query.length < 2) {
            resultsBox.classList.add('hidden');
            return;
        }

        globalSearchTimer = setTimeout(() => {
            resultsBox.innerHTML = '<div class="p-6 text-center text-slate-400 text-sm font-bold"><i class="fas fa-spinner fa-spin mr-2 text-indigo-500"></i> Searching...</div>';
            resultsBox.classList.remove('hidden');

            axios.get(`/api/dashboard/search?query=${query}&filter=${filter}`)
                .then(res => {
                    const data = res.data.data;
                    if (data.length === 0) {
                        resultsBox.innerHTML = '<div class="p-6 text-center text-slate-400 text-sm font-bold">No matching records found.</div>';
                        return;
                    }

                    resultsBox.innerHTML = data.map(item => `
                        <a href="${escapeHtml(item.url)}" class="flex items-center gap-4 p-4 hover:bg-slate-50 border-b border-slate-50 last:border-0 transition cursor-pointer">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0 shadow-inner">
                                <i class="fas ${escapeHtml(item.icon)}"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-black text-slate-800">${escapeHtml(item.title)}</h4>
                                <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold mt-0.5">${escapeHtml(item.type)} &bull; ${escapeHtml(item.subtitle)}</p>
                            </div>
                        </a>
                    `).join('');
                })
                .catch(() => {
                    resultsBox.innerHTML = '<div class="p-6 text-center text-red-400 text-sm font-bold">Search completed with no direct matches.</div>';
                });
        }, 400);
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.z-50')) {
            const resultsBox = document.getElementById('searchResults');
            if (resultsBox) resultsBox.classList.add('hidden');
        }
    });

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>