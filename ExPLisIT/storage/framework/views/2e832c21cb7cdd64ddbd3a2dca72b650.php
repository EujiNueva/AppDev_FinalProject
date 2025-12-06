<nav class="fixed top-0 left-0 right-0 z-40 bg-white/80 backdrop-blur-md border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 px-4 py-2 rounded-2xl bg-gradient-to-br from-green-50 to-green-100 hover:scale-[1.02] transition-all duration-180 ease-out hover:shadow-md">
                <span class="text-green-900 font-semibold">ExSPLicIT</span>
            </a>

            <?php if(auth()->guard()->check()): ?>
                <div class="flex items-center gap-4">
                    <span class="text-gray-700"><?php echo e(Auth::user()->name); ?></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-gray-700 hover:text-green-600 transition-colors duration-180 px-4 py-2 rounded-2xl hover:bg-green-50">
                            Logout
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="flex items-center gap-3">
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" class="text-gray-700 hover:text-green-600 transition-colors duration-180 px-4 py-2 rounded-2xl hover:bg-green-50 flex items-center gap-1">
                            Register
                            <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                            <a href="<?php echo e(route('register.group')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-180">
                                Register Group
                            </a>
                            <a href="<?php echo e(route('register.boarder')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-180">
                                Register Boarder
                            </a>
                        </div>
                    </div>

                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" class="text-gray-700 hover:text-green-600 transition-colors duration-180 px-4 py-2 rounded-2xl hover:bg-green-50 flex items-center gap-1">
                            Login
                            <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                            <a href="<?php echo e(route('boarder.login')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-180">
                                Boarder Login
                            </a>
                            <a href="<?php echo e(route('admin.login')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-180">
                                Admin Login
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\Exp\ExPLisIT\resources\views/components/navbar.blade.php ENDPATH**/ ?>