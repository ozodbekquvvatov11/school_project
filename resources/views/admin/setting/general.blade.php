@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">⚙️ General Settings</h2>
        <p class="text-sm text-gray-500">Manage school details, branding, and system configurations.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <nav class="flex flex-col">
                    <a href="#" class="px-6 py-3 border-l-4 border-blue-600 bg-blue-50 text-blue-700 font-bold text-sm">General Information</a>
                    <a href="#" class="px-6 py-3 border-l-4 border-transparent text-gray-600 hover:bg-gray-50 text-sm opacity-50 cursor-not-allowed">Email Configuration (Pro)</a>
                    <a href="#" class="px-6 py-3 border-l-4 border-transparent text-gray-600 hover:bg-gray-50 text-sm opacity-50 cursor-not-allowed">Payment Gateways (Pro)</a>
                </nav>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <form id="settingsForm" class="p-6 space-y-6">
                    
                    <div>
                        <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">🏫 School Identity</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-600 mb-1">School Name</label>
                                <input type="text" name="school_name" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="e.g. Springfield High School">
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Established Year</label>
                                    <input type="number" name="established_year" class="w-full border rounded-lg p-2" placeholder="1995">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Academic Session</label>
                                    <input type="text" name="current_session" class="w-full border rounded-lg p-2" placeholder="2025-2026">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">📞 Contact Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-600 mb-1">Phone Number</label>
                                <input type="text" name="phone" class="w-full border rounded-lg p-2" placeholder="+1 234 567 890">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-600 mb-1">Email Address</label>
                                <input type="email" name="email" class="w-full border rounded-lg p-2" placeholder="info@school.com">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-bold text-gray-600 mb-1">School Address</label>
                                <textarea name="address" rows="3" class="w-full border rounded-lg p-2" placeholder="123 Education Lane..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">🔧 System Configuration</h3>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <input type="hidden" name="allow_registration" value="0">
                                <input type="checkbox" name="allow_registration" value="1" id="regCheck" class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                                <label for="regCheck" class="ml-2 text-sm text-gray-700">Allow Online Student Registration</label>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">If unchecked, only Admins can create students.</p>
                    </div>

                    <div class="pt-4 border-t flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow transition transform active:scale-95 flex items-center">
                            <span id="btnText">Save Changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function loadSettings() {
        axios.get('/api/settings').then(res => {
            const data = res.data.data || res.data;
            const form = document.getElementById('settingsForm');

            Object.keys(data).forEach(key => {
                const input = form.querySelector(`[name="${key}"]`);
                if (input) {
                    if (input.type === 'checkbox') {
                        input.checked = data[key] == 1 || data[key] == 'true';
                    } else {
                        input.value = data[key];
                    }
                }
            });
        }).catch(() => {});
    }

    document.getElementById('settingsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const btn = document.getElementById('btnText');
        const originalText = btn.innerText;
        btn.innerText = 'Saving...';

        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());

        axios.post('/api/settings/update', data)
            .then(() => {
                alert('Settings updated successfully!');
            })
            .catch(() => {
                alert('Failed to update settings.');
            })
            .finally(() => {
                btn.innerText = originalText;
            });
    });

    loadSettings();
</script>
@endsection