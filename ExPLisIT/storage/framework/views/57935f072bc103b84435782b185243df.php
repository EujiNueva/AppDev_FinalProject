

<?php $__env->startSection('title', 'Home - ExSPLicIT'); ?>

<?php $__env->startSection('content'); ?>
    <div class="min-h-screen bg-gradient-to-br from-white via-green-50/30 to-white">
        <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

        <div class="pt-24 pb-16 px-6">
            <div class="max-w-7xl mx-auto">
                <!-- Hero Section -->
                <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'info','class' => 'mb-12 bg-gradient-to-br from-green-50 to-white border border-green-100 animate-slide-up']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'info','class' => 'mb-12 bg-gradient-to-br from-green-50 to-white border border-green-100 animate-slide-up']); ?>
                    <div class="grid md:grid-cols-2 gap-12 items-center">
                        <div>
                            <h1 class="text-green-900 mb-4">
                                Welcome to ExSPLicIT
                            </h1>
                            <p class="text-gray-600 mb-8">
                                The modern way for boarding house groups to
                                track shared expenses, manage budgets, and
                                keep everyone on the same page. Simple,
                                transparent, and built for students.
                            </p>
                            <div class="flex gap-3">
                                <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['onclick' => 'window.location.href=\''.e(route('register.group')).'\';']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['onclick' => 'window.location.href=\''.e(route('register.group')).'\';']); ?>
                                    Create a Group
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['variant' => 'secondary','onclick' => 'window.location.href=\''.e(route('boarder.login')).'\';']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','onclick' => 'window.location.href=\''.e(route('boarder.login')).'\';']); ?>
                                    Join Group
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                            </div>
                        </div>
                        <div class="hidden md:block">
                            <div
                                class="w-full h-64 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center">
                                <span class="text-green-600 text-lg font-medium">Expense Tracking System</span>
                            </div>
                        </div>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $attributes = $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $component = $__componentOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>

                <!-- Features Grid -->
                <div class="grid md:grid-cols-3 gap-6">
                    <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'metric','hover' => 'true','class' => 'animate-slide-up','style' => 'animation-delay: 100ms']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'metric','hover' => 'true','class' => 'animate-slide-up','style' => 'animation-delay: 100ms']); ?>
                        <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-gray-900 mb-2">
                            Group Management
                        </h3>
                        <p class="text-gray-600">
                            Create and manage your boarding house group with
                            ease. Set group limits and manage members.
                        </p>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $attributes = $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $component = $__componentOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'metric','hover' => 'true','class' => 'animate-slide-up','style' => 'animation-delay: 200ms']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'metric','hover' => 'true','class' => 'animate-slide-up','style' => 'animation-delay: 200ms']); ?>
                        <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <h3 class="text-gray-900 mb-2">
                            Expense Tracking
                        </h3>
                        <p class="text-gray-600">
                            Track all shared expenses in real-time. See who
                            paid for what and when.
                        </p>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $attributes = $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $component = $__componentOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'metric','hover' => 'true','class' => 'animate-slide-up','style' => 'animation-delay: 300ms']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'metric','hover' => 'true','class' => 'animate-slide-up','style' => 'animation-delay: 300ms']); ?>
                        <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-gray-900 mb-2">
                            Secure & Private
                        </h3>
                        <p class="text-gray-600">
                            Your data is protected with secure
                            authentication and group-level access control.
                        </p>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $attributes = $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $component = $__componentOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>
                </div>

                <!-- CTA Section -->
                <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'info','class' => 'mt-12 bg-gradient-to-br from-green-500 to-green-600 text-white animate-slide-up']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'info','class' => 'mt-12 bg-gradient-to-br from-green-500 to-green-600 text-white animate-slide-up']); ?>
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                </path>
                            </svg>
                        </div>
                        <h2 class="mb-3">Ready to get started?</h2>
                        <p class="text-green-50 mb-6 max-w-2xl mx-auto">
                            Join hundreds of students already managing their
                            shared expenses with ExSPLicIT.
                        </p>
                        <div class="flex gap-3 justify-center">
                            <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['variant' => 'secondary','onclick' => 'window.location.href=\''.e(route('register.group')).'\';','class' => 'bg-white text-green-600 hover:bg-green-50']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','onclick' => 'window.location.href=\''.e(route('register.group')).'\';','class' => 'bg-white text-green-600 hover:bg-green-50']); ?>
                                Create Your Group
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                        </div>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $attributes = $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__attributesOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32)): ?>
<?php $component = $__componentOriginal454a3dea46f7eb62650c86a3c658fb32; ?>
<?php unset($__componentOriginal454a3dea46f7eb62650c86a3c658fb32); ?>
<?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Exp\ExPLisIT\resources\views/home.blade.php ENDPATH**/ ?>