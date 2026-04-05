<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCore - Next Generation School Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .gradient-text {
            background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <nav class="fixed w-full z-50 transition-all duration-300 glass-card shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-gradient-to-br from-brand-500 to-sky-400 text-white p-2.5 rounded-xl shadow-lg">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                    <span class="font-black text-2xl tracking-tight text-slate-900">EduCore</span>
                    <span class="bg-amber-100 text-amber-700 text-[10px] font-black px-2 py-1 rounded-md uppercase tracking-widest ml-2">Beta</span>
                </div>
                <div class="hidden md:flex space-x-8 font-bold text-sm text-slate-500">
                    <a href="#roles" class="hover:text-brand-600 transition">4 Portals</a>
                    <a href="#live-features" class="hover:text-brand-600 transition">Live Features</a>
                    <a href="#roadmap" class="hover:text-brand-600 transition">Future Roadmap</a>
                </div>
                <div>
                    <a href="<?php echo e(route('login')); ?>" class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg transition-all active:scale-95 ml-2">Access Portal</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03]"></div>
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-brand-500/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 rounded-full bg-sky-500/10 blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-50 text-brand-600 font-bold text-xs uppercase tracking-widest border border-brand-100 mb-8 shadow-sm">
                <span class="flex h-2 w-2 rounded-full bg-brand-500 animate-pulse"></span>
                Constantly Evolving Platform
            </div>
            <h1 class="text-5xl md:text-7xl font-black tracking-tighter mb-6 leading-tight">
                One Smart Platform.<br>
                <span class="gradient-text">Four Unique Experiences.</span>
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-lg md:text-xl text-slate-500 font-medium mb-10">
                A unified digital campus designed with specific tools for <strong>Admins, Teachers, Students, and Parents</strong>. Everything is connected, but everyone gets exactly what they need.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="<?php echo e(route('login')); ?>" class="bg-brand-600 hover:bg-brand-700 text-white px-8 py-4 rounded-2xl font-black text-lg shadow-xl shadow-brand-500/30 transition-all hover:-translate-y-1 active:scale-95">
                    Log In Now <i class="fas fa-arrow-right ml-2"></i>
                </a>
                <a href="#developer-note" class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-8 py-4 rounded-2xl font-black text-lg shadow-sm transition-all hover:-translate-y-1 active:scale-95">
                    Request a Feature
                </a>
            </div>
        </div>
    </div>

    <div id="roles" class="py-20 bg-slate-900 text-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-black tracking-tight mb-4">Secure Access for Everyone</h2>
                <p class="text-slate-400">Our role-based architecture ensures data privacy while keeping the whole community connected.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl text-center hover:bg-white/10 transition">
                    <div class="w-16 h-16 mx-auto bg-red-500/20 text-red-400 rounded-full flex items-center justify-center text-2xl mb-4"><i class="fas fa-shield-alt"></i></div>
                    <h3 class="font-black text-xl mb-2">1. Admin</h3>
                    <p class="text-sm text-slate-400">Full system control. Manage academic years, settings, grading schemes, and school-wide announcements.</p>
                </div>
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl text-center hover:bg-white/10 transition">
                    <div class="w-16 h-16 mx-auto bg-blue-500/20 text-blue-400 rounded-full flex items-center justify-center text-2xl mb-4"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h3 class="font-black text-xl mb-2">2. Teacher</h3>
                    <p class="text-sm text-slate-400">Classroom command center. Upload exam scores, assign homework, take attendance, and log behavior.</p>
                </div>
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl text-center hover:bg-white/10 transition">
                    <div class="w-16 h-16 mx-auto bg-emerald-500/20 text-emerald-400 rounded-full flex items-center justify-center text-2xl mb-4"><i class="fas fa-user-graduate"></i></div>
                    <h3 class="font-black text-xl mb-2">3. Student</h3>
                    <p class="text-sm text-slate-400">Personal dashboard. View personal exam results, download homework, and check weekly timetables safely.</p>
                </div>
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl text-center hover:bg-white/10 transition">
                    <div class="w-16 h-16 mx-auto bg-purple-500/20 text-purple-400 rounded-full flex items-center justify-center text-2xl mb-4"><i class="fas fa-user-friends"></i></div>
                    <h3 class="font-black text-xl mb-2">4. Parent</h3>
                    <p class="text-sm text-slate-400">Family tracking. Monitor multiple children's grades, attendance, and teacher remarks from one account.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="live-features" class="py-24 bg-white border-b border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand-50 rounded-full mix-blend-multiply filter blur-3xl opacity-50 -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-emerald-50 rounded-full mix-blend-multiply filter blur-3xl opacity-50 translate-y-1/2 -translate-x-1/2"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-brand-600 font-bold tracking-widest uppercase text-sm mb-3">Live & Functioning</h2>
                <h3 class="text-3xl md:text-5xl font-black tracking-tight text-slate-900 mb-4">What's already built inside?</h3>
                <p class="text-lg text-slate-500">These modules are currently live, connected to the database, and ready to use.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-[2rem] bg-white border border-slate-200 shadow-lg shadow-slate-200/20 hover:shadow-2xl hover:shadow-indigo-200/40 hover:-translate-y-2 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-6">
                        <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4 class="text-2xl font-black text-slate-800">Academic</h4>
                    </div>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0 group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                                <i class="fas fa-calendar-alt text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Academic Years & Classes</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0 group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                                <i class="fas fa-layer-group text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Sections & Sub-divisions</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0 group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                                <i class="fas fa-clock text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Conflict-Free Timetables</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0 group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                                <i class="fas fa-book-open text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Subjects & Assignments</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0 group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                                <i class="fas fa-cloud-upload-alt text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Interactive Homework Uploads</span>
                        </li>
                    </ul>
                </div>

                <div class="p-8 rounded-[2rem] bg-white border border-slate-200 shadow-lg shadow-slate-200/20 hover:shadow-2xl hover:shadow-emerald-200/40 hover:-translate-y-2 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-6">
                        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4 class="text-2xl font-black text-slate-800">Grading</h4>
                    </div>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <i class="fas fa-calendar-check text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Exam Scheduling</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <i class="fas fa-sort-numeric-up-alt text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Bulk Score/Marks Entry</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <i class="fas fa-percentage text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Custom Grading Schemes</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <i class="fas fa-id-card text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Personal Student Result Cards</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <i class="fas fa-comment-dots text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Teacher Performance Remarks</span>
                        </li>
                    </ul>
                </div>

                <div class="p-8 rounded-[2rem] bg-white border border-slate-200 shadow-lg shadow-slate-200/20 hover:shadow-2xl hover:shadow-purple-200/40 hover:-translate-y-2 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-6">
                        <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="text-2xl font-black text-slate-800">Tracking</h4>
                    </div>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                                <i class="fas fa-user-check text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Daily Attendance Logs</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                                <i class="fas fa-clipboard-list text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Student Behavior Records</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                                <i class="fas fa-bullhorn text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Global Announcements</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                                <i class="fas fa-folder-open text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Student Documents Storage</span>
                        </li>
                        <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                                <i class="fas fa-users text-sm"></i>
                            </div>
                            <span class="text-slate-700 font-bold text-sm">Staff & Parent Management</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div id="developer-note" class="py-16 bg-brand-50 relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 relative z-10">
            <div class="bg-white rounded-[2.5rem] shadow-xl p-10 md:p-14 border border-brand-100 text-center relative">
                <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 bg-amber-400 text-amber-900 font-black px-6 py-2 rounded-full shadow-lg border-2 border-white flex items-center gap-2 whitespace-nowrap">
                    <i class="fas fa-laptop-code"></i> Developer's Note
                </div>
                
                <h3 class="text-2xl md:text-3xl font-black text-slate-800 mt-4 mb-4">I am updating this platform every single day.</h3>
                <p class="text-slate-600 mb-8 leading-relaxed font-medium">
                    Because this project is in heavy, active development, <strong>you might encounter a few bugs or errors</strong> while using the system. Please bear with me—I am actively hunting them down and fixing them daily to make this the best platform possible.
                </p>

                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                    <h4 class="font-black text-slate-800 mb-2">Need a custom feature for your school?</h4>
                    <p class="text-sm text-slate-500 mb-4">If your school needs a specific module, tool, or feature that isn't here yet, let me know! I will build it for you.</p>
                    <a href="mailto:ozodbekquvvatov22@gmail.com" class="inline-flex items-center gap-3 bg-slate-900 text-white px-6 py-3 rounded-xl font-bold hover:bg-brand-600 transition shadow-md">
                        <i class="fas fa-envelope text-brand-300"></i> ozodbekquvvatov22@gmail.com
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="roadmap" class="py-24 bg-slate-900 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/20 text-sky-400 font-bold text-xs uppercase tracking-widest border border-sky-500/30 mb-4">
                    <i class="fas fa-rocket"></i> Development Roadmap
                </div>
                <h2 class="text-4xl md:text-5xl font-black tracking-tighter text-white">Upcoming Features.</h2>
                <p class="text-slate-400 mt-4 text-lg max-w-2xl">This is just the beginning. Look at what is coming in the next few major updates.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white/5 border border-white/10 rounded-[2rem] p-8 hover:bg-white/10 transition">
                    <div class="flex justify-between mb-4">
                        <i class="fas fa-comments text-3xl text-indigo-400"></i>
                        <span class="text-[10px] font-black uppercase text-indigo-300 bg-indigo-500/20 px-3 py-1 rounded-full">Planned</span>
                    </div>
                    <h3 class="text-xl font-black mb-2">Unified Chat System</h3>
                    <p class="text-slate-400 text-sm">Instant, secure messaging allowing Students, Teachers, and Parents to communicate directly within the platform.</p>
                </div>

                <div class="bg-white/5 border border-white/10 rounded-[2rem] p-8 hover:bg-white/10 transition">
                    <div class="flex justify-between mb-4">
                        <i class="fas fa-book-reader text-3xl text-emerald-400"></i>
                        <span class="text-[10px] font-black uppercase text-emerald-300 bg-emerald-500/20 px-3 py-1 rounded-full">Planned</span>
                    </div>
                    <h3 class="text-xl font-black mb-2">Digital Library System</h3>
                    <p class="text-slate-400 text-sm">Organize books, track student borrowing times, manage due dates, and explore the school's catalog.</p>
                </div>

                <div class="bg-white/5 border border-white/10 rounded-[2rem] p-8 hover:bg-white/10 transition">
                    <div class="flex justify-between mb-4">
                        <i class="fas fa-photo-video text-3xl text-pink-400"></i>
                        <span class="text-[10px] font-black uppercase text-pink-300 bg-pink-500/20 px-3 py-1 rounded-full">Future Update</span>
                    </div>
                    <h3 class="text-xl font-black mb-2">Student Social Hub</h3>
                    <p class="text-slate-400 text-sm">A moderated social feed where students can upload posts, share achievements, and engage with campus life.</p>
                </div>

                <div class="bg-white/5 border border-white/10 rounded-[2rem] p-8 hover:bg-white/10 transition">
                    <div class="flex justify-between mb-4">
                        <i class="fas fa-project-diagram text-3xl text-amber-400"></i>
                        <span class="text-[10px] font-black uppercase text-amber-300 bg-amber-500/20 px-3 py-1 rounded-full">Future Update</span>
                    </div>
                    <h3 class="text-xl font-black mb-2">Team Workspaces</h3>
                    <p class="text-slate-400 text-sm">Students can form teams for group projects, assign tasks, and discuss assignments in dedicated spaces.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-slate-50 border-t border-slate-200 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center gap-2 mb-4">
                <i class="fas fa-graduation-cap text-brand-600 text-xl"></i>
                <span class="font-black text-xl tracking-tight text-slate-900">EduCore</span>
            </div>
            <p class="text-sm text-slate-500 font-bold mb-2">Developed with ❤️ by Ozodbek</p>
            <p class="text-xs text-slate-400">&copy; <?php echo e(date('Y')); ?> All rights reserved.</p>
        </div>
    </footer>

</body>
</html><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/landing.blade.php ENDPATH**/ ?>