<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e($_SESSION['csrf_token'] ?? '') ?>">
    <title>Login - SI Jemaat HKBP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="h-full">
    <div class="min-h-full flex">
        <!-- Left: Form -->
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-md animate-fade-in">
                <!-- Logo -->
                <div class="text-center mb-8">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center mx-auto shadow-xl shadow-blue-500/30">
                        <i data-lucide="church" class="w-8 h-8 text-white"></i>
                    </div>
                    <h1 class="mt-6 text-3xl font-bold text-gray-900">Selamat Datang</h1>
                    <p class="mt-2 text-gray-500">Sistem Informasi Jemaat HKBP</p>
                </div>
                
                <!-- Flash Message -->
                <?php if ($flash = flash()): ?>
                <div class="mb-6 rounded-xl p-4 <?= $flash['type'] === 'success' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' ?>">
                    <div class="flex items-center gap-3">
                        <i data-lucide="<?= $flash['type'] === 'success' ? 'check-circle' : 'alert-circle' ?>" 
                           class="w-5 h-5 <?= $flash['type'] === 'success' ? 'text-green-600' : 'text-red-600' ?>"></i>
                        <p class="text-sm font-medium <?= $flash['type'] === 'success' ? 'text-green-800' : 'text-red-800' ?>">
                            <?= e($flash['message']) ?>
                        </p>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Login Form -->
                <form action="/login" method="POST" class="space-y-6">
                    <?= csrf() ?>
                    
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <div class="relative">
                            <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                            <input type="email" name="email" value="<?= e(old('email')) ?>" required
                                   class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                                   placeholder="admin@gereja.com">
                        </div>
                        <?php if (isset($_SESSION['errors']['email'])): ?>
                        <p class="mt-1.5 text-sm text-red-500"><?= $_SESSION['errors']['email'][0] ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                            <input type="password" name="password" required id="password"
                                   class="w-full pl-12 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                                   placeholder="••••••••">
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i data-lucide="eye" id="eyeIcon" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-600">Ingat saya</span>
                        </label>
                    </div>
                    
                    <!-- Submit -->
                    <button type="submit" 
                            class="w-full py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-semibold transition-all shadow-lg shadow-blue-500/30 flex items-center justify-center gap-2">
                        <i data-lucide="log-in" class="w-5 h-5"></i>
                        Masuk
                    </button>
                </form>
                
                <!-- Demo Credentials -->
                <div class="mt-8 p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-sm text-gray-500 text-center">
                        <strong>Demo:</strong> admin@gereja.com / password
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Right: Banner -->
        <div class="hidden lg:flex lg:flex-1 bg-gradient-to-br from-blue-600 to-blue-800 bg-pattern items-center justify-center p-12">
            <div class="max-w-lg text-center text-white">
                <div class="w-24 h-24 rounded-3xl bg-white/10 backdrop-blur flex items-center justify-center mx-auto mb-8">
                    <i data-lucide="church" class="w-12 h-12"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">SI Jemaat HKBP</h2>
                <p class="text-blue-100 text-lg leading-relaxed">
                    Sistem informasi pengelolaan data jemaat dan kegiatan Gereja HKBP Kota Pekanbaru
                </p>
                
                <div class="mt-12 grid grid-cols-3 gap-6">
                    <div class="p-4 rounded-2xl bg-white/10 backdrop-blur">
                        <div class="text-3xl font-bold">1.2K+</div>
                        <div class="text-sm text-blue-200 mt-1">Jemaat</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/10 backdrop-blur">
                        <div class="text-3xl font-bold">340+</div>
                        <div class="text-sm text-blue-200 mt-1">Keluarga</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/10 backdrop-blur">
                        <div class="text-3xl font-bold">5</div>
                        <div class="text-sm text-blue-200 mt-1">Sektor</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
        
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
    <?php unset($_SESSION['errors'], $_SESSION['old_input']); ?>
</body>
</html>
