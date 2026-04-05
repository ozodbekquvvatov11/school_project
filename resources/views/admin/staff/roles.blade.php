@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">🛡️ System Roles</h2>
        <p class="text-sm text-gray-500">Overview of access levels defined in the system.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6" id="role-list">
        </div>
</div>

<script>
    function loadRoles() {
        axios.get('/api/roles').then(res => {
            const container = document.getElementById('role-list');
            container.innerHTML = '';

            res.data.data.forEach(role => {
                let colorClass = 'bg-gray-100 text-gray-600 border-gray-200';
                let icon = 'fas fa-user';

                if (role.slug === 'admin') { 
                    colorClass = 'bg-purple-100 text-purple-700 border-purple-200'; 
                    icon = 'fas fa-shield-alt'; 
                }
                if (role.slug === 'teacher') { 
                    colorClass = 'bg-blue-100 text-blue-700 border-blue-200'; 
                    icon = 'fas fa-chalkboard-teacher'; 
                }
                if (role.slug === 'student') { 
                    colorClass = 'bg-green-100 text-green-700 border-green-200'; 
                    icon = 'fas fa-user-graduate'; 
                }
                if (role.slug === 'parent') { 
                    colorClass = 'bg-orange-100 text-orange-700 border-orange-200'; 
                    icon = 'fas fa-users'; 
                }

                container.innerHTML += `
                    <div class="bg-white rounded-xl shadow-sm p-6 border-t-4 ${colorClass.split(' ')[2]}">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold capitalize">${escapeHtml(role.name)}</h3>
                            <div class="p-2 rounded-full ${colorClass}">
                                <i class="${icon}"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Slug</p>
                        <p class="font-mono text-sm text-gray-600 mb-2">${escapeHtml(role.slug)}</p>
                        
                        <div class="mt-4 pt-4 border-t border-gray-100 text-xs text-gray-400">
                            System ID: ${escapeHtml(role.id)}
                        </div>
                    </div>
                `;
            });
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    loadRoles();
</script>
@endsection