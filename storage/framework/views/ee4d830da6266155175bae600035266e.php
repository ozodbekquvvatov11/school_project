

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">🎓 Grading Systems</h2>
            <p class="text-sm text-gray-500">Select the active grading system for the institution.</p>
        </div>
        <?php if(auth()->check() && auth()->user()->role_id == 1): ?>
            <button onclick="openModal()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow flex items-center transition">
                <i class="fas fa-plus mr-2"></i> Create New Scheme
            </button>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="scheme-list">
        </div>
</div>

<?php if(auth()->check() && auth()->user()->role_id == 1): ?>
<div id="schemeModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl transform transition-all m-4">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50 rounded-t-2xl">
            <h3 class="font-bold text-xl text-gray-800">New Grading Scheme</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>

        <div class="p-6">
            <form id="schemeForm">
                
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Choose Template</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="fillTemplate('letter')" class="border p-2 rounded hover:bg-indigo-50 text-sm font-bold text-gray-600">🅰️ Letter (A-F)</button>
                        <button type="button" onclick="fillTemplate('gpa')" class="border p-2 rounded hover:bg-indigo-50 text-sm font-bold text-gray-600">📊 GPA (4.0)</button>
                        <button type="button" onclick="fillTemplate('percent')" class="border p-2 rounded hover:bg-indigo-50 text-sm font-bold text-gray-600">💯 Percentage</button>
                        <button type="button" onclick="fillTemplate('passfail')" class="border p-2 rounded hover:bg-indigo-50 text-sm font-bold text-gray-600">✅ Pass/Fail</button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Scheme Name</label>
                    <input type="text" id="nameInput" name="name" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Description</label>
                    <textarea id="descInput" name="description" rows="2" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                </div>

                <input type="hidden" name="ranges_config" id="rangesConfig">

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-bold">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md">Save Scheme</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', loadSchemes);

    function loadSchemes() {
        const list = document.getElementById('scheme-list');
        list.innerHTML = '<div class="col-span-3 text-center py-10 text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i></div>';

        axios.get('/api/grading-schemes').then(res => {
            list.innerHTML = '';
            const schemes = res.data.data;

            schemes.forEach(scheme => {
                const isActive = scheme.is_active;
                const borderClass = isActive ? 'border-green-500 ring-4 ring-green-50' : 'border-gray-200 hover:border-indigo-300';
                
                let statusBadge = '';
                if (isActive) {
                    statusBadge = `<span class="absolute top-4 right-4 bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-bold uppercase tracking-wide"><i class="fas fa-check-circle mr-1"></i> Active System</span>`;
                } else {
                    statusBadge = `<button onclick="activateScheme(${scheme.id})" class="absolute top-4 right-4 bg-white border border-gray-300 text-gray-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 text-xs px-3 py-1 rounded-full font-bold transition shadow-sm">Set Active</button>`;
                }
                
                const opacityClass = isActive ? '' : 'opacity-80 hover:opacity-100';

                list.innerHTML += `
                    <div class="bg-white rounded-xl shadow-sm border-2 ${borderClass} p-6 relative transition transform hover:-translate-y-1 ${opacityClass}">
                        ${statusBadge}
                        
                        <div class="pr-12">
                            <h3 class="text-xl font-bold text-gray-800 mb-1">${escapeHtml(scheme.name)}</h3>
                            <p class="text-sm text-gray-500 line-clamp-2 h-10">${escapeHtml(scheme.description || 'No description provided.')}</p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Configuration</span>
                                ${isActive ? '' : `<button onclick="deleteScheme(${scheme.id})" class="text-red-400 hover:text-red-600 text-sm font-bold">
                                    <i class="fas fa-trash"></i>
                                </button>`}
                            </div>
                            <div class="mt-2 flex gap-1 flex-wrap">
                                ${renderPreview(scheme.name)}
                            </div>
                        </div>
                    </div>
                `;
            });
        });
    }

    function renderPreview(name) {
        if (name.toLowerCase().includes('letter')) return '<span class="bg-gray-100 text-gray-600 text-xs px-2 rounded">A</span><span class="bg-gray-100 text-gray-600 text-xs px-2 rounded">B</span><span class="bg-gray-100 text-gray-600 text-xs px-2 rounded">C</span>...';
        if (name.toLowerCase().includes('gpa')) return '<span class="bg-gray-100 text-gray-600 text-xs px-2 rounded">4.0</span><span class="bg-gray-100 text-gray-600 text-xs px-2 rounded">3.7</span>...';
        if (name.toLowerCase().includes('pass')) return '<span class="bg-green-100 text-green-600 text-xs px-2 rounded">Pass</span><span class="bg-red-100 text-red-600 text-xs px-2 rounded">Fail</span>';
        return '<span class="bg-gray-100 text-gray-600 text-xs px-2 rounded">0-100%</span>';
    }

    function activateScheme(id) {
        if (confirm('Are you sure? This will change the grading calculation for the entire system immediately.')) {
            axios.post(`/api/grading-schemes/${id}/activate`)
                .then(() => {
                    alert('Grading System Updated Successfully!');
                    loadSchemes();
                })
                .catch(() => alert('Failed to activate scheme.'));
        }
    }

    function fillTemplate(type) {
        const name = document.getElementById('nameInput');
        const desc = document.getElementById('descInput');
        
        if (type === 'letter') {
            name.value = 'Standard Letter Grading';
            desc.value = 'Traditional A, B, C, D, F system based on percentage ranges.';
        } else if (type === 'gpa') {
            name.value = 'GPA 4.0 Scale';
            desc.value = 'Standard 4.0 scale used for higher education.';
        } else if (type === 'percent') {
            name.value = 'Direct Percentage';
            desc.value = 'Raw score out of 100.';
        } else if (type === 'passfail') {
            name.value = 'Pass / Fail';
            desc.value = 'Simple binary grading system.';
        }
    }

    document.getElementById('schemeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        axios.post('/api/grading-schemes', Object.fromEntries(formData))
            .then(() => { 
                closeModal(); 
                loadSchemes(); 
            })
            .catch(() => alert('Error creating scheme'));
    });

    function deleteScheme(id) {
        if (confirm('Permanently delete this scheme?')) {
            axios.delete(`/api/grading-schemes/${id}`)
                .then(() => loadSchemes())
                .catch(() => alert('Cannot delete active scheme or scheme in use.'));
        }
    }

    function openModal() { 
        document.getElementById('schemeModal').classList.remove('hidden'); 
        document.getElementById('schemeForm').reset(); 
    }
    
    function closeModal() { 
        document.getElementById('schemeModal').classList.add('hidden'); 
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ozodbek\Desktop\school_project\Project_School\resources\views/admin/exam/grading.blade.php ENDPATH**/ ?>