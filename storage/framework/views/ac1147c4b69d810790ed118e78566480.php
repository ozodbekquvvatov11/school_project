

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-8 bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
        <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4 flex items-center">
            <i class="fas fa-filter mr-2 text-indigo-500"></i> Filter Feed by Audience
        </h3>
        <div id="audience-pills" class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
            <button onclick="filterByAudience('', this)" class="audience-pill active px-6 py-3 rounded-2xl bg-indigo-600 text-white text-xs font-black whitespace-nowrap shadow-xl transition-all active:scale-95">
                All Messages
            </button>
            <button onclick="filterByAudience('all', this)" class="audience-pill px-6 py-3 rounded-2xl bg-white border border-gray-100 text-gray-500 text-xs font-black whitespace-nowrap transition-all shadow-sm">🌍 Everyone</button>
            <button onclick="filterByAudience('students', this)" class="audience-pill px-6 py-3 rounded-2xl bg-white border border-gray-100 text-gray-500 text-xs font-black whitespace-nowrap transition-all shadow-sm">🎓 Students</button>
            <button onclick="filterByAudience('teachers', this)" class="audience-pill px-6 py-3 rounded-2xl bg-white border border-gray-100 text-gray-500 text-xs font-black whitespace-nowrap transition-all shadow-sm">👨‍🏫 Teachers</button>
            <button onclick="filterByAudience('parents', this)" class="audience-pill px-6 py-3 rounded-2xl bg-white border border-gray-100 text-gray-500 text-xs font-black whitespace-nowrap transition-all shadow-sm">👪 Parents</button>
        </div>
    </div>
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-6">
        <div>
            <h2 class="text-3xl font-black text-gray-800 tracking-tight">📢 Announcements</h2>
            <p class="text-sm text-gray-500 mt-1">Broadcast official notices to the school community.</p>
        </div>
        <div class="flex gap-4 w-full md:w-auto">
            <div class="relative flex-1 md:flex-none">
                <input type="text" id="mainSearch" placeholder="Search notices..." 
                    class="pl-12 pr-4 py-4 border border-gray-100 bg-white rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none w-full md:w-80 shadow-sm transition-all text-sm"
                    onkeyup="debounceSearch()">
                <i class="fas fa-search absolute left-4 top-4 text-gray-300"></i>
            </div>
            <button onclick="openCreateModal()" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black hover:bg-indigo-700 shadow-2xl shadow-indigo-200 flex items-center transition-all active:scale-95 whitespace-nowrap">
                <i class="fas fa-bullhorn mr-2"></i> Post Message
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8" id="announcement-feed">
        <div class="text-center py-40 text-gray-400">
            <i class="fas fa-circle-notch fa-spin text-5xl mb-6 text-indigo-500/30"></i><br>
            <span class="font-black uppercase tracking-widest text-xs">Syncing Communication...</span>
        </div>
    </div>

    <div id="pagination-controls" class="mt-12 flex justify-between items-center bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hidden">
        <button id="prevBtn" class="px-6 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-black text-gray-600 disabled:opacity-20 transition-all" disabled>
            <i class="fas fa-chevron-left mr-2"></i> Previous
        </button>
        <div id="page-info" class="text-[10px] font-black text-gray-500 uppercase tracking-widest bg-gray-50 px-6 py-2 rounded-full border border-gray-100">
            Page 1
        </div>
        <button id="nextBtn" class="px-6 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-black text-gray-600 disabled:opacity-20 transition-all" disabled>
            Next <i class="fas fa-chevron-right ml-2"></i>
        </button>
    </div>
</div>

<div id="announcementModal" class="fixed inset-0 bg-gray-900/80 hidden flex items-center justify-center z-[100] backdrop-blur-md p-4 overflow-y-auto">
    <div class="bg-white rounded-[3rem] w-full max-w-xl shadow-2xl overflow-hidden transform transition-all border border-white/20">
        <div class="p-10 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-black text-2xl text-gray-800 tracking-tighter" id="modalTitle">Compose Notice</h3>
            <button onclick="closeModal('announcementModal')" class="text-gray-300 hover:text-red-500 transition-all"><i class="fas fa-times-circle text-3xl"></i></button>
        </div>
        <form id="announcementForm" class="p-10 space-y-8">
            <input type="hidden" name="id" id="announcementId">
            <div>
                <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3">Notice Title</label>
                <input type="text" name="title" id="annTitle" class="w-full border border-gray-100 bg-gray-50 p-5 rounded-2xl focus:ring-8 focus:ring-indigo-500/5 focus:bg-white outline-none transition-all font-bold text-gray-700 text-lg" required>
            </div>
            <div>
                <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-3">Detailed Message Content</label>
                <textarea name="content" id="annContent" rows="5" class="w-full border border-gray-100 bg-gray-50 p-5 rounded-2xl focus:ring-8 focus:ring-indigo-500/5 focus:bg-white outline-none transition-all text-sm font-medium leading-relaxed" required></textarea>
            </div>
            <div>
                <label class="block text-[11px] font-black text-gray-400 uppercase tracking-widest mb-4">Target Audience <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="flex items-center p-5 border border-gray-100 rounded-3xl cursor-pointer hover:bg-indigo-50 transition-all group">
                        <input type="radio" name="target_audience" value="all" class="text-indigo-600 focus:ring-indigo-500 w-5 h-5" checked>
                        <span class="ml-4 text-xs font-black text-gray-700 uppercase tracking-tighter group-hover:text-indigo-600">🌍 Everyone</span>
                    </label>
                    <label class="flex items-center p-5 border border-gray-100 rounded-3xl cursor-pointer hover:bg-indigo-50 transition-all group">
                        <input type="radio" name="target_audience" value="students" class="text-indigo-600 focus:ring-indigo-500 w-5 h-5">
                        <span class="ml-4 text-xs font-black text-gray-700 uppercase tracking-tighter group-hover:text-indigo-600">🎓 Students</span>
                    </label>
                    <label class="flex items-center p-5 border border-gray-100 rounded-3xl cursor-pointer hover:bg-indigo-50 transition-all group">
                        <input type="radio" name="target_audience" value="teachers" class="text-indigo-600 focus:ring-indigo-500 w-5 h-5">
                        <span class="ml-4 text-xs font-black text-gray-700 uppercase tracking-tighter group-hover:text-indigo-600">👨‍🏫 Teachers</span>
                    </label>
                    <label class="flex items-center p-5 border border-gray-100 rounded-3xl cursor-pointer hover:bg-indigo-50 transition-all group">
                        <input type="radio" name="target_audience" value="parents" class="text-indigo-600 focus:ring-indigo-500 w-5 h-5">
                        <span class="ml-4 text-xs font-black text-gray-700 uppercase tracking-tighter group-hover:text-indigo-600">👪 Parents</span>
                    </label>
                </div>
            </div>
            <button type="submit" id="saveBtn" class="w-full bg-indigo-600 text-white py-5 rounded-[1.5rem] font-black text-lg shadow-2xl shadow-indigo-200 hover:bg-indigo-700 transition-all active:scale-95">
                Commit Publication
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const SCHOOL_TOKEN = localStorage.getItem('school_token');
    const USER_INFO = localStorage.getItem('user_info');
    
    let API_TOKEN = '';
    let currentAudience = '';
    let currentPage = 1;
    let searchTimer = null;
    let currentUserRole = null;
    
    if (SCHOOL_TOKEN && SCHOOL_TOKEN.length >= 40) {
        API_TOKEN = SCHOOL_TOKEN;
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + API_TOKEN;
    }
    
    if (USER_INFO) {
        try {
            const userData = JSON.parse(USER_INFO);
            currentUserRole = userData.role_id;
        } catch (e) {}
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        loadAnnouncements();
    });

    function loadAnnouncements(page = 1) {
        const query = document.getElementById('mainSearch') ? document.getElementById('mainSearch').value : '';
        const feed = document.getElementById('announcement-feed');
        
        if (!feed) return;
        
        feed.innerHTML = '<div class="text-center py-40 text-gray-400"><i class="fas fa-circle-notch fa-spin text-5xl mb-6 text-indigo-500/30"></i><br><span class="font-black uppercase tracking-widest text-xs">Loading announcements...</span></div>';

        const params = {
            page: page,
            per_page: 10
        };
        
        if (query) params.search = query;
        if (currentAudience) params.target_audience = currentAudience;
        
        axios.get(`/api/announcements`, { params })
        .then(res => {
            feed.innerHTML = '';
            const items = res.data.data;
            const meta = res.data.meta;

            if (!items || items.length === 0) {
                feed.innerHTML = `
                    <div class="p-32 text-center text-gray-300 italic bg-white rounded-[3rem] border-4 border-dashed border-gray-50">
                        <i class="fas fa-comment-slash text-6xl mb-6 opacity-20"></i><br>
                        <span class="font-black uppercase tracking-widest text-xs">No active notices match your filters</span>
                    </div>`;
                const paginationControls = document.getElementById('pagination-controls');
                if (paginationControls) paginationControls.classList.add('hidden');
                return;
            }

            if (meta) {
                updatePagination(meta, page);
            }

            items.forEach(item => {
                const badgeColor = getBadgeColor(item.target_audience || item.audience || 'all');
                const postDate = item.created_at ? new Date(item.created_at).toLocaleDateString() : 'Just now';
                const authorName = item.author?.name || item.author?.full_name || 'Administrator';
                const audience = item.target_audience || item.audience || 'all';
                
                let actionButtons = '';
                if (currentUserRole == 1 || currentUserRole == 2) {
                    actionButtons = `
                        <div class="flex gap-3 bg-gray-50 p-2 rounded-2xl">
                            <button onclick='editAnnouncement(${item.id})' class="p-3 bg-white text-indigo-400 hover:text-indigo-600 hover:shadow-md rounded-xl transition-all active:scale-90">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <button onclick="deleteAnnouncement(${item.id})" class="p-3 bg-white text-red-300 hover:text-red-500 hover:shadow-md rounded-xl transition-all active:scale-90">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    `;
                }
                
                feed.innerHTML += `
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl hover:border-indigo-100 transition-all group">
                        <div class="p-10">
                            <div class="flex flex-col sm:flex-row justify-between items-start mb-8 gap-4">
                                <div class="flex items-center gap-4 flex-wrap">
                                    <span class="${badgeColor} px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] border shadow-sm">Recipient: ${escapeHtml(audience)}</span>
                                    <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest flex items-center">
                                        <i class="far fa-clock mr-2 text-indigo-500"></i> ${escapeHtml(postDate)}
                                    </span>
                                </div>
                                ${actionButtons}
                            </div>
                            <h3 class="text-3xl font-black text-gray-800 mb-4 group-hover:text-indigo-600 transition-colors tracking-tighter">${escapeHtml(item.title)}</h3>
                            <p class="text-gray-500 leading-loose text-base font-medium whitespace-pre-wrap">${escapeHtml(item.content)}</p>
                            
                            <div class="mt-10 pt-8 border-t border-gray-50 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-black shadow-lg shadow-indigo-200">
                                        ${escapeHtml(authorName.charAt(0))}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs font-black text-gray-800">Authorized by ${escapeHtml(authorName)}</span>
                                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">School Communications</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;
            });
        })
        .catch(error => {
            console.error('Load error:', error);
            feed.innerHTML = `
                <div class="p-32 text-center text-red-400 bg-white rounded-[3rem] border-4 border-dashed border-red-50">
                    <i class="fas fa-exclamation-triangle text-6xl mb-6 opacity-50"></i><br>
                    <span class="font-black uppercase tracking-widest text-xs">Failed to load announcements</span>
                    <div class="mt-4">
                        <button onclick="loadAnnouncements(1)" class="mt-4 bg-indigo-600 text-white px-6 py-3 rounded-xl text-sm font-bold">
                            <i class="fas fa-sync-alt mr-2"></i> Try Again
                        </button>
                    </div>
                </div>`;
        });
    }

    document.getElementById('announcementForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('announcementId').value;
        const title = document.getElementById('annTitle').value;
        const content = document.getElementById('annContent').value;
        const targetAudience = document.querySelector('input[name="target_audience"]:checked').value;
        
        const data = {
            title: title,
            content: content,
            target_audience: targetAudience
        };
        
        const btn = document.getElementById('saveBtn');
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> PUBLISHING...';

        const method = id ? 'put' : 'post';
        const url = id ? `/api/announcements/${id}` : '/api/announcements';

        axios({ method, url, data })
            .then(() => {
                closeModal('announcementModal');
                loadAnnouncements(currentPage);
            })
            .catch(err => {
                const errorMsg = err.response?.data?.message || 'Failed to save announcement.';
                alert('Error: ' + errorMsg);
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerText = id ? 'COMMIT CHANGES' : 'COMMIT PUBLICATION';
            });
    });

    window.openCreateModal = function() {
        document.getElementById('modalTitle').innerText = 'Compose Notice';
        document.getElementById('saveBtn').innerText = 'COMMIT PUBLICATION';
        document.getElementById('announcementId').value = '';
        document.getElementById('annTitle').value = '';
        document.getElementById('annContent').value = '';
        document.querySelector('input[name="target_audience"][value="all"]').checked = true;
        document.getElementById('announcementModal').classList.remove('hidden');
    };

    window.editAnnouncement = function(id) {
        axios.get(`/api/announcements/${id}`)
            .then(res => {
                const item = res.data.data || res.data;
                document.getElementById('modalTitle').innerText = 'Modify Notice';
                document.getElementById('saveBtn').innerText = 'COMMIT CHANGES';
                document.getElementById('announcementId').value = item.id;
                document.getElementById('annTitle').value = item.title;
                document.getElementById('annContent').value = item.content;
                
                const audience = item.target_audience || item.audience || 'all';
                document.querySelectorAll('input[name="target_audience"]').forEach(rb => {
                    if (rb.value === audience) rb.checked = true;
                });
                
                document.getElementById('announcementModal').classList.remove('hidden');
            })
            .catch(err => {
                alert('Error loading announcement: ' + (err.response?.data?.message || err.message));
            });
    };

    window.deleteAnnouncement = function(id) {
        if (confirm('Are you sure you want to delete this announcement? This action cannot be undone.')) {
            axios.delete(`/api/announcements/${id}`)
                .then(() => {
                    loadAnnouncements(currentPage);
                })
                .catch(err => {
                    alert('Failed to delete: ' + (err.response?.data?.message || 'Unknown error'));
                });
        }
    };

    window.filterByAudience = function(type, el) {
        currentAudience = type;
        currentPage = 1;
        
        document.querySelectorAll('.audience-pill').forEach(p => {
            p.classList.remove('bg-indigo-600', 'text-white', 'shadow-xl');
            p.classList.add('bg-white', 'border', 'border-gray-100', 'text-gray-500');
        });
        
        if (el) {
            el.classList.remove('bg-white', 'border', 'border-gray-100', 'text-gray-500');
            el.classList.add('bg-indigo-600', 'text-white', 'shadow-xl');
        }
        
        loadAnnouncements(1);
    };

    function updatePagination(meta, page) {
        if (!meta) return;
        
        const paginationControls = document.getElementById('pagination-controls');
        const pageInfo = document.getElementById('page-info');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        if (paginationControls) paginationControls.classList.remove('hidden');
        if (pageInfo) pageInfo.innerText = `RECORDS PAGE ${meta.current_page} OF ${meta.last_page}`;
        if (prevBtn) prevBtn.disabled = (page === 1);
        if (nextBtn) nextBtn.disabled = (page === meta.last_page);
        
        if (prevBtn) {
            const newPrevBtn = prevBtn.cloneNode(true);
            prevBtn.parentNode.replaceChild(newPrevBtn, prevBtn);
            newPrevBtn.onclick = () => loadAnnouncements(page - 1);
        }
        
        if (nextBtn) {
            const newNextBtn = nextBtn.cloneNode(true);
            nextBtn.parentNode.replaceChild(newNextBtn, nextBtn);
            newNextBtn.onclick = () => loadAnnouncements(page + 1);
        }
    }

    function getBadgeColor(type) {
        const colors = {
            'all': 'bg-purple-50 text-purple-600 border-purple-100',
            'students': 'bg-blue-50 text-blue-600 border-blue-100',
            'teachers': 'bg-orange-50 text-orange-600 border-orange-100',
            'parents': 'bg-green-50 text-green-600 border-green-100'
        };
        return colors[type] || 'bg-gray-50 text-gray-500';
    }

    function debounceSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadAnnouncements(1), 500);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    window.closeModal = function(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.add('hidden');
    };
    
    window.debounceSearch = debounceSearch;
    window.loadAnnouncements = loadAnnouncements;
</script>

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/communication/announcements.blade.php ENDPATH**/ ?>