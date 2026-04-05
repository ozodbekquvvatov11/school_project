

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                <span class="mr-2">📚</span> Subjects
            </h2>
            <p class="text-sm text-gray-500">Manage curriculum subjects and course codes.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <div class="relative">
                <input type="text" id="subjectSearch" placeholder="Search name or code..." 
                    class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition"
                    onkeyup="debounceSearch()">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            <div id="admin-add-btn" class="hidden">
                <button onclick="openModal('subjectModal')" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-700 shadow-sm transition flex items-center justify-center">
                    <i class="fas fa-plus mr-2"></i> Add Subject
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="subjects-grid">
        </div>
</div>

<div id="subjectModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white p-6 rounded-xl w-full max-w-md shadow-2xl">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-xl text-gray-800">Add New Subject</h3>
            <button onclick="closeModal('subjectModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="subjectForm" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Subject Name</label>
                <input type="text" name="name" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Subject Code</label>
                <input type="text" name="code" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Type</label>
                <select name="type" class="w-full border border-gray-300 p-2.5 rounded-lg bg-white outline-none">
                    <option value="theory">Theory</option>
                    <option value="practical">Practical</option>
                    <option value="both">Both</option>
                    <option value="elective">Elective</option>
                </select>
            </div>
            <div class="flex justify-end pt-2">
                <button type="button" onclick="closeModal('subjectModal')" class="text-gray-500 font-bold px-4 py-2 mr-2">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700">Save</button>
            </div>
        </form>
    </div>
</div>

<div id="updateSubjectModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white p-6 rounded-xl w-full max-w-md shadow-2xl">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-xl text-gray-800">Edit Subject</h3>
            <button onclick="closeModal('updateSubjectModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="updateSubjectForm" class="space-y-4">
            <input type="hidden" id="edit_id">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Subject Name</label>
                <input type="text" id="edit_name" name="name" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Subject Code</label>
                <input type="text" id="edit_code" name="code" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Type</label>
                <select id="edit_type" name="type" class="w-full border border-gray-300 p-2.5 rounded-lg bg-white outline-none">
                    <option value="theory">Theory</option>
                    <option value="practical">Practical</option>
                    <option value="both">Both</option>
                    <option value="elective">Elective</option>
                </select>
            </div>
            <div class="flex justify-end pt-2">
                <button type="button" onclick="closeModal('updateSubjectModal')" class="text-gray-500 font-bold px-4 py-2 mr-2">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700">Update Subject</button>
            </div>
        </form>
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
        }
        loadSubjects();
    }
    
    let searchTimer;
    let allSubjects = [];

    function loadSubjects(query = '') {
        const grid = document.getElementById('subjects-grid');
        grid.innerHTML = '<div class="col-span-full text-center py-10 text-gray-400">Loading...</div>';

        axios.get(`/api/subjects?search=${query}`).then(res => {
            allSubjects = res.data.data;
            grid.innerHTML = '';
            
            if (allSubjects.length === 0) {
                grid.innerHTML = '<div class="col-span-full text-center py-10 text-gray-500">No subjects found.</div>';
                return;
            }

            allSubjects.forEach(sub => {
                const typeColor = sub.type === 'theory' ? 'bg-indigo-100 text-indigo-700' : 'bg-orange-100 text-orange-700';
                
                let actionButtons = '';
                if (isAdmin) {
                    actionButtons = `
                        <div class="flex justify-end gap-2 border-t pt-4 opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <button onclick="editSubject(${sub.id})" class="text-blue-500 hover:bg-blue-50 p-2 rounded-lg transition" title="Edit">
                                <i class="fas fa-edit text-lg"></i>
                            </button>
                            <button onclick="deleteSubject(${sub.id})" class="text-red-400 hover:bg-red-50 p-2 rounded-lg transition" title="Delete">
                                <i class="fas fa-trash-alt text-lg"></i>
                            </button>
                        </div>
                    `;
                }
                
                grid.innerHTML += `
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative group">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-bold text-lg text-gray-800">${escapeHtml(sub.name)}</h4>
                                <p class="text-xs font-mono text-gray-400 uppercase tracking-wider">${escapeHtml(sub.code)}</p>
                            </div>
                            <span class="text-[10px] px-2 py-1 rounded-md uppercase font-black ${typeColor}">${escapeHtml(sub.type)}</span>
                        </div>
                        ${actionButtons}
                    </div>
                `;
            });
        });
    }

    if (isAdmin) {
        document.getElementById('subjectForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Saving...';
            
            axios.post('/api/subjects', new FormData(this))
                .then(() => { 
                    closeModal('subjectModal'); 
                    loadSubjects(); 
                    this.reset(); 
                })
                .catch(err => alert('Error: ' + (err.response?.data?.message || 'Failed to save subject')))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerText = originalText;
                });
        });

        window.editSubject = function(id) {
            const sub = allSubjects.find(s => s.id === id);
            if (!sub) return;

            document.getElementById('edit_id').value = sub.id;
            document.getElementById('edit_name').value = sub.name;
            document.getElementById('edit_code').value = sub.code;
            document.getElementById('edit_type').value = sub.type;
            
            openModal('updateSubjectModal');
        };

        document.getElementById('updateSubjectForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('edit_id').value;
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Updating...';
            
            const data = {
                name: document.getElementById('edit_name').value,
                code: document.getElementById('edit_code').value,
                type: document.getElementById('edit_type').value,
            };

            axios.put(`/api/subjects/${id}`, data)
                .then(() => {
                    closeModal('updateSubjectModal');
                    loadSubjects();
                })
                .catch(err => alert('Error: ' + (err.response?.data?.message || 'Failed to update subject')))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerText = originalText;
                });
        });

        window.deleteSubject = function(id) {
            if (confirm('Delete this subject permanently?')) {
                axios.delete(`/api/subjects/${id}`).then(() => loadSubjects());
            }
        };
    }

    function debounceSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            loadSubjects(document.getElementById('subjectSearch').value);
        }, 400);
    }

    window.openModal = function(id) { 
        document.getElementById(id).classList.remove('hidden'); 
    };
    
    window.closeModal = function(id) { 
        document.getElementById(id).classList.add('hidden'); 
    };

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    loadSubjects();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/curriculum/subjects.blade.php ENDPATH**/ ?>