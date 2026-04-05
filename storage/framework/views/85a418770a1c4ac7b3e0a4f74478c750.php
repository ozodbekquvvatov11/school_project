

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">📅 Academic Years</h2>
            <p class="text-sm text-gray-500">Manage academic sessions.</p>
        </div>
        
        <div id="admin-buttons" class="hidden">
            <button onclick="openModal('yearModal')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 shadow flex items-center gap-2 transition">
                <i class="fas fa-plus"></i> Add Year
            </button>
        </div>
    </div>

    <div id="alert-box" class="hidden mb-4 p-4 rounded-lg text-sm font-bold"></div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Session Name</th>
                    <th class="px-6 py-3">Start Date</th>
                    <th class="px-6 py-3">End Date</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th id="actions-header" class="px-6 py-3 text-right hidden">Actions</th>
                </tr>
            </thead>
            <tbody id="year-list" class="divide-y divide-gray-100 text-sm">
                </tbody>
        </table>
        
        <div class="p-4 bg-gray-50 border-t flex justify-between items-center" id="pagination-controls">
            <button id="prevBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50 hover:bg-gray-50 transition" disabled>
                <i class="fas fa-chevron-left mr-1"></i> Previous
            </button>
            <span id="page-info" class="text-xs text-gray-500">Page 1</span>
            <button id="nextBtn" class="px-3 py-1 bg-white border rounded text-xs font-bold disabled:opacity-50 hover:bg-gray-50 transition" disabled>
                Next <i class="fas fa-chevron-right ml-1"></i>
            </button>
        </div>
    </div>
</div>

<div id="yearModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-[500px] shadow-2xl transform transition-all">
        <div class="flex justify-between items-center mb-4 border-b pb-2">
            <h3 class="font-bold text-lg text-gray-800" id="modalTitle">Add Academic Year</h3>
            <button onclick="closeModal('yearModal')" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="yearForm" class="space-y-4">
            <input type="hidden" name="id" id="yearId">
            
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Session Name</label>
                <input type="text" name="name" id="name" placeholder="e.g. 2025-2026" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="w-full border border-gray-300 p-2.5 rounded-lg" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="w-full border border-gray-300 p-2.5 rounded-lg" required>
                </div>
            </div>

            <div class="flex items-center mt-2">
                <input type="checkbox" name="is_current" id="is_current" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                <label for="is_current" class="ml-2 block text-sm text-gray-700 font-bold">Set as Current Active Year</label>
            </div>
            
            <p class="text-xs text-yellow-600 bg-yellow-50 p-2 rounded mt-2">
                <i class="fas fa-exclamation-triangle mr-1"></i> Setting this as current will deactivate all other years.
            </p>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeModal('yearModal')" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg transition">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 shadow transition">
                    <i class="fas fa-save mr-1"></i> Save Year
                </button>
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
    let currentPage = 1;
    let lastPage = 1;
    let tableColSpan = 5;
    
    if (SCHOOL_TOKEN && SCHOOL_TOKEN.length >= 40) {
        API_TOKEN = SCHOOL_TOKEN;
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + API_TOKEN;
    }
    
    if (USER_INFO) {
        try {
            const userData = JSON.parse(USER_INFO);
            currentUserRole = userData.role_id || 0;
            isAdmin = (currentUserRole === 1);
            tableColSpan = isAdmin ? 6 : 5;
        } catch (e) {}
    }
    
    if (!USER_INFO && API_TOKEN) {
        axios.get('/api/me')
            .then(res => {
                if (res.data.user) {
                    currentUserRole = res.data.user.role_id || 0;
                    isAdmin = (currentUserRole === 1);
                    tableColSpan = isAdmin ? 6 : 5;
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
            document.getElementById('admin-buttons').classList.remove('hidden');
            document.getElementById('actions-header').classList.remove('hidden');
        }
        loadYears();
    }
    
    function loadYears(page = 1) {
        const list = document.getElementById('year-list');
        list.innerHTML = `<tr><td colspan="${tableColSpan}" class="p-4 text-center text-gray-400">
            <i class="fas fa-spinner fa-spin mr-2"></i> Loading data...
        <\/td><\/tr>`;

        axios.get(`/api/academic-years?page=${page}`)
            .then(res => {
                list.innerHTML = '';
                const years = res.data.data;
                const meta = res.data.meta;

                if (years.length === 0) {
                    list.innerHTML = `<tr><td colspan="${tableColSpan}" class="p-6 text-center text-gray-400">
                        <i class="fas fa-calendar-alt mr-2"></i> No records found.
                    <\/td><\/tr>`;
                    return;
                }

                currentPage = meta.current_page;
                lastPage = meta.last_page;
                document.getElementById('page-info').innerText = `Page ${currentPage} of ${lastPage}`;
                document.getElementById('prevBtn').disabled = (currentPage === 1);
                document.getElementById('nextBtn').disabled = (currentPage === lastPage);

                years.forEach(y => {
                    const isCurrent = y.status.is_current;
                    const statusBadge = isCurrent
                        ? '<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold border border-green-200"><i class="fas fa-check-circle mr-1"></i>Active Session</span>'
                        : '<span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-clock mr-1"></i>Inactive</span>';

                    let actionHtml = '';
                    if (isAdmin) {
                        actionHtml = `
                            <td class="px-6 py-4 text-right space-x-2">
                                <button onclick="editYear(${y.id}, '${escapeHtml(y.year_name)}', '${escapeHtml(y.period.start)}', '${escapeHtml(y.period.end)}', ${isCurrent})" 
                                    class="text-indigo-500 hover:text-indigo-700 hover:bg-indigo-50 px-2 py-1 rounded transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                ${!isCurrent ? `<button onclick="deleteYear(${y.id})" 
                                    class="text-red-400 hover:text-red-600 hover:bg-red-50 px-2 py-1 rounded transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>` : '<span class="text-gray-300 cursor-not-allowed" title="Cannot delete active year"><i class="fas fa-trash-alt"></i></span>'}
                             <\/td>
                        `;
                    }

                    list.innerHTML += `
                        <tr class="hover:bg-indigo-50 transition">
                            <td class="px-6 py-4 text-gray-500 font-mono text-xs">#${y.id}<\/td>
                            <td class="px-6 py-4 font-bold text-gray-800">${escapeHtml(y.year_name)}<\/td>
                            <td class="px-6 py-4 text-gray-600"><i class="far fa-calendar-alt mr-1"></i> ${escapeHtml(y.period.start)}<\/td>
                            <td class="px-6 py-4 text-gray-600"><i class="far fa-calendar-alt mr-1"></i> ${escapeHtml(y.period.end)}<\/td>
                            <td class="px-6 py-4 text-center">${statusBadge}<\/td>
                            ${actionHtml}
                         </tr>
                    `;
                });
            })
            .catch(() => {
                list.innerHTML = `<tr><td colspan="${tableColSpan}" class="p-4 text-center text-red-500 font-bold">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Error loading data.
                <\/td><\/tr>`;
            });
    }
    
    if (isAdmin) {
        document.getElementById('yearForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('yearId').value;
            const formData = new FormData(this);
            formData.set('is_current', document.getElementById('is_current').checked ? 1 : 0);
            
            const jsonData = Object.fromEntries(formData.entries());
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Saving...';

            const promise = id ? axios.put(`/api/academic-years/${id}`, jsonData) : axios.post('/api/academic-years', jsonData);

            promise.then(() => {
                closeModal('yearModal');
                loadYears(currentPage);
                showAlert('success', 'Saved successfully!');
            }).catch(err => {
                showAlert('error', err.response?.data?.message || 'Error saving data');
            }).finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        });

        window.deleteYear = function(id) {
            if(confirm('Are you sure you want to delete this?')) {
                const btn = event.target.closest('button');
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.disabled = true;
                
                axios.delete(`/api/academic-years/${id}`)
                    .then(() => {
                        loadYears(currentPage);
                        showAlert('success', 'Deleted successfully.');
                    })
                    .catch(err => showAlert('error', err.response?.data?.message || 'Failed to delete.'))
                    .finally(() => {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                    });
            }
        };

        window.editYear = function(id, name, start, end, isCurrent) {
            document.getElementById('yearId').value = id;
            document.getElementById('name').value = name;
            document.getElementById('start_date').value = start;
            document.getElementById('end_date').value = end;
            document.getElementById('is_current').checked = (isCurrent === true || isCurrent === 1 || isCurrent === "1");
            
            document.getElementById('modalTitle').innerText = 'Edit Academic Year';
            openModal('yearModal');
        };

        window.openModal = function(id) { 
            document.getElementById(id).classList.remove('hidden');
            if(!document.getElementById('yearId').value) {
                document.getElementById('yearForm').reset();
                document.getElementById('modalTitle').innerText = 'Add Academic Year';
            }
        };
        
        window.closeModal = function(id) { 
            document.getElementById(id).classList.add('hidden');
            document.getElementById('yearForm').reset();
            document.getElementById('yearId').value = '';
        };
    }
    
    function showAlert(type, msg) {
        const box = document.getElementById('alert-box');
        const icon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
        box.className = `mb-4 p-4 rounded-lg text-sm font-bold flex items-center gap-2 ${type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`;
        box.innerHTML = `<i class="${icon}"></i> ${msg}`;
        box.classList.remove('hidden');
        setTimeout(() => box.classList.add('hidden'), 3000);
    }
    
    document.getElementById('prevBtn').addEventListener('click', () => {
        if (currentPage > 1) loadYears(currentPage - 1);
    });
    document.getElementById('nextBtn').addEventListener('click', () => {
        if (currentPage < lastPage) loadYears(currentPage + 1);
    });
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/academic/academic-years.blade.php ENDPATH**/ ?>