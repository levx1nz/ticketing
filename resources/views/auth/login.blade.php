<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Admin Login - Ticketing Hub</title> <script src="https://cdn.tailwindcss.com"></script> <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"> <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style> </head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center p-6"> 
    
    <div class="max-w-md w-full bg-white rounded-[2rem] p-8 shadow-xl border border-slate-100"> <div class="text-center mb-8"> <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4 shadow-lg shadow-indigo-200"> <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
            </div>
            <h1 class="text-3xl font-black text-slate-800">Login</h1> <p class="text-slate-500 mt-2">Masuk untuk kelola sistem ticketing.</p> </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 font-semibold text-sm text-center border border-red-100">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6"> @csrf <div>
                <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">Alamat Email</label> <input type="email" name="email" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition font-medium text-slate-800 placeholder-slate-400" placeholder="Masukkan Email" required autofocus> </div>
            
            <div>
                <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">Kata Sandi</label> <input type="password" name="password" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition font-medium text-slate-800 placeholder-slate-400" placeholder="Masukkan Password" required> </div>
            
            <button type="submit" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300">Login</button> </form>
    </div>
</body>
</html>