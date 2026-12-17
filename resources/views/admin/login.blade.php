@extends('layouts.app')

@section('title', 'Login Admin - KosFinder UIN Samata')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Login admin</h1>
    <div id="error-msg" class="hidden bg-red-100 text-red-700 text-sm p-3 rounded mb-4"></div>

    <form id="login-form" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" id="email" required value="admin@kosfinder.com"
                class="w-full border rounded-md px-3 py-2 bg-blue-50/50 focus:outline-none focus:ring-2 focus:ring-[#1b4332]">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" id="password" required value="admin123"
                class="w-full border rounded-md px-3 py-2 bg-blue-50/50 focus:outline-none focus:ring-2 focus:ring-[#1b4332]">
        </div>
        <button type="submit" class="w-full bg-[#1b4332] text-white py-2.5 rounded-md font-medium hover:bg-[#143326]">
            Masuk
        </button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('error-msg');
        errBox.classList.add('hidden');

        const res = await fetch('/api/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            })
        });

        const data = await res.json();
        if (res.ok) {
            localStorage.setItem('admin_token', data.token);
            window.location.href = '/admin/dashboard';
        } else {
            errBox.textContent = data.message || 'Login gagal';
            errBox.classList.remove('hidden');
        }
    });
</script>
@endsection