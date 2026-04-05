<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        .sidebar-scroll::-webkit-scrollbar { width: 6px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: #1e293b; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: #475569; }
        .notify-scroll::-webkit-scrollbar { width: 4px; }
        .notify-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        [x-cloak] { display: none !important; }
    </style>

    <script>
        const token = localStorage.getItem('school_token');

        if (token) {
            axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
            axios.defaults.headers.common['Accept'] = 'application/json';
        } else {
            if (window.location.pathname !== '/login' && window.location.pathname !== '/admin/login') {
                window.location.href = '/login';
            }
        }

        axios.interceptors.response.use(
            response => response,
            error => {
                if (error.response && (error.response.status === 401 || error.response.status === 419)) {
                    if (window.location.pathname !== '/login') {
                        alert('Session expired. Please login again.');
                        localStorage.removeItem('school_token');
                        window.location.href = '/login';
                    }
                }
                return Promise.reject(error);
            }
        );

        function logout() {
            axios.post('/api/logout').finally(() => {
                localStorage.removeItem('school_token');
                window.location.href = '/login';
            });
        }
    </script>
</head>

<body class="bg-gray-100 font-sans antialiased" x-data="appController()" x-init="initApp()">

    <div class="flex h-screen overflow-hidden">

        <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-slate-900 text-white flex flex-col transition-all duration-300 ease-in-out shadow-xl z-20">
            <div class="h-16 flex items-center justify-center border-b border-slate-800 bg-slate-950">
                <div class="flex items-center space-x-2 font-bold text-xl tracking-wider">
                    <i class="fas fa-graduation-cap text-indigo-500"></i>
                    <span x-show="sidebarOpen" class="transition-opacity duration-300">SCHOOL<span class="text-indigo-500">SYS</span></span>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto sidebar-scroll py-4">
                <ul class="space-y-1">

                    <li>
                        <a href="/admin/dashboard" class="flex items-center px-6 py-3 text-slate-300 hover:bg-slate-800 hover:text-white hover:border-r-4 hover:border-indigo-500 transition-all <?php echo e(request()->is('admin/dashboard') ? 'bg-slate-800 text-white border-r-4 border-indigo-500' : ''); ?>">
                            <i class="fas fa-th-large w-6 text-center"></i>
                            <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Dashboard</span>
                        </a>
                    </li>

                    <div x-cloak x-show="userRole === 1">
                        <li x-show="sidebarOpen" class="px-6 pt-6 pb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">Academic</li>
                        <li>
                            <a href="/admin/academic/academic-years" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-calendar-alt w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Academic Years</span>
                            </a>
                        </li>
                        <li>
                            <a href="/admin/academic/classes" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-school w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Classes & Sections</span>
                            </a>
                        </li>
                    </div>

                    <li>
                        <a href="/admin/academic/timetable" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <i class="fas fa-clock w-6 text-center"></i>
                            <span x-show="sidebarOpen" class="ml-3 text-sm">Timetable</span>
                        </a>
                    </li>

                    <div x-cloak x-show="userRole === 1 || userRole === 2">
                        <li x-show="sidebarOpen" class="px-6 pt-6 pb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">People</li>
                        <li>
                            <a href="/admin/students" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-user-graduate w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Students</span>
                            </a>
                        </li>
                        
                        <div x-show="userRole === 1">
                            <li>
                                <a href="/admin/staff/teachers" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                    <i class="fas fa-chalkboard-teacher w-6 text-center"></i>
                                    <span x-show="sidebarOpen" class="ml-3 text-sm">Teachers</span>
                                </a>
                            </li>
                            <li>
                                <a href="/admin/staff/parents" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                    <i class="fas fa-users w-6 text-center"></i>
                                    <span x-show="sidebarOpen" class="ml-3 text-sm">Parents</span>
                                </a>
                            </li>
                        </div>
                    </div>

                    <li x-show="sidebarOpen" class="px-6 pt-6 pb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">Curriculum</li>
                    
                    <div x-cloak x-show="userRole === 1">
                        <li>
                            <a href="/admin/curriculum/subjects" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-book w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Subjects</span>
                            </a>
                        </li>
                        <li>
                            <a href="/admin/curriculum/assignments" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-link w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Allocations</span>
                            </a>
                        </li>
                    </div>
                    
                    <li>
                        <a href="/admin/curriculum/homework" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <i class="fas fa-pencil-alt w-6 text-center"></i>
                            <span x-show="sidebarOpen" class="ml-3 text-sm">Homework</span>
                        </a>
                    </li>

                    <li x-show="sidebarOpen" class="px-6 pt-6 pb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">Examination</li>
                    
                    <div x-cloak x-show="userRole === 1 || userRole === 2">
                        <li>
                            <a href="/admin/exam/exams" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-file-contract w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Schedule Exams</span>
                            </a>
                        </li>
                        <li>
                            <a href="/admin/exam/grading" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-sort-numeric-up-alt w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Grading</span>
                            </a>
                        </li>
                    </div>
                    
                    <li>
                        <a href="/admin/exam/scores" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <i class="fas fa-star-half-alt w-6 text-center"></i>
                            <span x-show="sidebarOpen" class="ml-3 text-sm">Marks Register</span>
                        </a>
                    </li>

                    <li x-show="sidebarOpen" class="px-6 pt-6 pb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">Management</li>
                    <li>
                        <a href="/admin/communication/announcements" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                            <i class="fas fa-bullhorn w-6 text-center"></i>
                            <span x-show="sidebarOpen" class="ml-3 text-sm">Announcements</span>
                        </a>
                    </li>

                    <div x-cloak x-show="userRole === 1 || userRole === 2">
                        <li>
                            <a href="/admin/tracking/attendance" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-user-check w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Attendance</span>
                            </a>
                        </li>
                        <li>
                            <a href="/admin/tracking/behavior" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-thumbs-up w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Behavior</span>
                            </a>
                        </li>
                    </div>

                    <div x-cloak x-show="userRole === 1">
                        <li x-show="sidebarOpen" class="px-6 pt-6 pb-2 text-xs font-bold text-slate-500 uppercase tracking-wider">System</li>
                        <li>
                            <a href="/admin/setting/general" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-cogs w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Settings</span>
                            </a>
                        </li>
                        <li>
                            <a href="/admin/staff/roles" class="flex items-center px-6 py-2 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                                <i class="fas fa-shield-alt w-6 text-center"></i>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Roles & Perms</span>
                            </a>
                        </li>
                    </div>

                </ul>
            </nav>

            <div class="p-4 border-t border-slate-800 bg-slate-950">
                <button onclick="logout()" class="flex items-center justify-center w-full px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-sign-out-alt"></i>
                    <span x-show="sidebarOpen" class="ml-2">Logout</span>
                </button>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden">

            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10">
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500 hover:text-slate-700 focus:outline-none">
                    <i class="fas fa-bars fa-lg"></i>
                </button>

                <div class="flex items-center space-x-4">
                    
                    <div class="relative" x-data="{ notifyOpen: false }">
                        <button @click="notifyOpen = !notifyOpen" @click.outside="notifyOpen = false" class="relative text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i class="fas fa-bell fa-lg"></i>
                            <span id="notification-count" class="hidden absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[9px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-600 rounded-full">0</span>
                        </button>

                        <div x-show="notifyOpen" x-transition x-cloak class="absolute right-0 mt-3 w-80 bg-white rounded-xl shadow-2xl border border-slate-100 z-50 overflow-hidden">
                            <div class="p-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                                <h3 class="text-sm font-bold text-slate-800">Notifications</h3>
                                <button @click="markAllNotificationsRead()" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 focus:outline-none">Clear All</button>
                            </div>
                            <div id="notification-list" class="max-h-72 overflow-y-auto divide-y divide-slate-50 notify-scroll bg-white">
                                <div class="p-6 text-center text-sm text-slate-400">Loading...</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2 border-l border-slate-200 pl-4" x-cloak x-show="userName">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-bold text-slate-700" x-text="userName"></p>
                            <p class="text-xs text-slate-500" x-text="roleString"></p>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold border border-indigo-200 uppercase" x-text="userInitial">
                        </div>
                    </div>

                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>
        function appController() {
            return {
                sidebarOpen: true,
                userRole: null,
                userName: '',
                roleString: '',
                userInitial: '',
                
                initApp() {
                    // Fetch Current Logged-in User Info
                    axios.get('/api/user')
                        .then(res => {
                            this.userRole = res.data.role_id;
                            this.userName = res.data.full_name;
                            this.userInitial = res.data.full_name.charAt(0).toUpperCase();
                            
                            if (this.userRole === 1) this.roleString = 'Administrator';
                            else if (this.userRole === 2) this.roleString = 'Teacher';
                            else if (this.userRole === 3) this.roleString = 'Parent';
                            else if (this.userRole === 4) this.roleString = 'Student';
                        })
                        .catch(err => console.error("Could not fetch user data."));

                    this.fetchNotifications();
                },

                fetchNotifications() {
                    axios.get('/api/notifications/unread')
                        .then(res => {
                            const notifications = res.data;
                            const countBadge = document.getElementById('notification-count');
                            const list = document.getElementById('notification-list');
                            
                            if(notifications.length > 0) {
                                countBadge.innerText = notifications.length > 9 ? '9+' : notifications.length;
                                countBadge.classList.remove('hidden');
                            } else {
                                countBadge.classList.add('hidden');
                                list.innerHTML = '<div class="p-8 text-center text-sm text-slate-400">No new notifications</div>';
                                return;
                            }

                            list.innerHTML = '';
                            notifications.forEach(n => {
                                const icon = n.data.icon || 'fas fa-bell text-indigo-500';
                                const title = n.data.title || 'Alert';
                                const message = n.data.message || 'You have a new alert.';
                                const url = n.data.url || '#';
                                const time = new Date(n.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});

                                list.innerHTML += `
                                    <div class="p-4 hover:bg-slate-50 cursor-pointer flex gap-3 transition-colors" onclick="readNotification('${n.id}', '${url}')">
                                        <div class="mt-1"><i class="${icon} text-lg"></i></div>
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-800">${title}</h4>
                                            <p class="text-xs text-slate-500 mt-0.5 leading-snug">${message}</p>
                                            <span class="text-[10px] text-slate-400 mt-1 block">${time}</span>
                                        </div>
                                    </div>
                                `;
                            });
                        })
                        .catch(err => {
                            document.getElementById('notification-list').innerHTML = '<div class="p-6 text-center text-sm text-red-400">Failed to load notifications.</div>';
                        });
                },

                markAllNotificationsRead() {
                    axios.post('/api/notifications/read-all').then(() => { this.fetchNotifications(); });
                }
            }
        }

        // Must stay global for the inline onclick handler in the notification dropdown
        function readNotification(id, url) {
            axios.post(`/api/notifications/${id}/read`)
                .then(() => { window.location.href = url; })
                .catch(() => { window.location.href = url; });
        }
    </script>
</body>
</html><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/layouts/app.blade.php ENDPATH**/ ?>