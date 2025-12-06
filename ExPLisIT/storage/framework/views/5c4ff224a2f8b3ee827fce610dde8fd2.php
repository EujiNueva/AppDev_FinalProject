

<?php $__env->startSection('title', 'Boarder Dashboard - ExSPLicIT'); ?>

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
                <!-- Header -->
                <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'info','class' => 'mb-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'info','class' => 'mb-8']); ?>
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-green-900 mb-2">My Dashboard</h1>
                            <p class="text-gray-600">Welcome back! Here's your expense overview.</p>
                        </div>
                        <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('expenses.create')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('expenses.create')).'']); ?>
                            Add Expense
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

                <!-- Personal Stats -->
                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'metric','hover' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'metric','hover' => true]); ?>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600 mb-1"><?php echo e(number_format($myTotalExpenses, 2)); ?>

                            </div>
                            <div class="text-gray-600 text-sm">My Total Expenses</div>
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

                    <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'metric','hover' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'metric','hover' => true]); ?>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600 mb-1"><?php echo e(number_format($myBalance, 2)); ?></div>
                            <div class="text-gray-600 text-sm">My Balance</div>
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

                    <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'metric','hover' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'metric','hover' => true]); ?>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600 mb-1"><?php echo e($myTransactionsCount); ?></div>
                            <div class="text-gray-600 text-sm">My Transactions</div>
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

                <!-- Rent Status -->
                <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'info','class' => 'mb-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'info','class' => 'mb-8']); ?>
                    <h2 class="text-green-900 mb-6">Rent Status</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div
                            class="p-6 <?php echo e($currentRentPaid ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'); ?> rounded-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900"><?php echo e(now()->format('F Y')); ?></h3>
                                <span
                                    class="px-3 py-1 <?php echo e($currentRentPaid ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?> rounded-full text-sm font-medium"><?php echo e($currentRentPaid ? 'Paid' : 'Unpaid'); ?></span>
                            </div>
                            <div class="text-3xl font-bold <?php echo e($currentRentPaid ? 'text-green-600' : 'text-red-600'); ?> mb-2">
                                <?php echo e(number_format($rentAmount, 2)); ?></div>
                            <div class="text-gray-600">Due: 1st of each month</div>
                        </div>

                        <div
                            class="p-6 <?php echo e($nextRentPaid ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200'); ?> rounded-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900"><?php echo e(now()->addMonth()->format('F Y')); ?></h3>
                                <span
                                    class="px-3 py-1 <?php echo e($nextRentPaid ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'); ?> rounded-full text-sm font-medium"><?php echo e($nextRentPaid ? 'Paid' : 'Pending'); ?></span>
                            </div>
                            <div class="text-3xl font-bold <?php echo e($nextRentPaid ? 'text-green-600' : 'text-yellow-600'); ?> mb-2">
                                <?php echo e(number_format($rentAmount, 2)); ?></div>
                            <div class="text-gray-600">Due: <?php echo e(now()->addMonth()->format('M j, Y')); ?></div>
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

                <!-- My Recent Expenses -->
                <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'info','class' => 'mb-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'info','class' => 'mb-8']); ?>
                    <h2 class="text-green-900 mb-6">My Recent Expenses</h2>
                    <?php if($myRecentExpenses->count() > 0): ?>
                        <div class="space-y-4">
                            <?php $__currentLoopData = $myRecentExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-2xl bg-green-100 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900"><?php echo e($expense->description); ?></div>
                                            <div class="text-sm text-gray-600"><?php echo e($expense->created_at->diffForHumans()); ?> •
                                                <?php echo e($expense->split_type === 'equal' ? 'Split equally' : 'Custom split'); ?></div>
                                        </div>
                                    </div>
                                    <div class="text-lg font-semibold text-green-600"><?php echo e(number_format($expense->amount, 2)); ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            <p>No expenses yet.</p>
                        </div>
                    <?php endif; ?>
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

                <!-- Quick Actions -->
                <div class="grid md:grid-cols-2 gap-6">
                    <?php if (isset($component)) { $__componentOriginal454a3dea46f7eb62650c86a3c658fb32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal454a3dea46f7eb62650c86a3c658fb32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'interactive','hover' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'interactive','hover' => true]); ?>
                        <div class="text-center">
                            <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <h3 class="text-gray-900 mb-2">Add New Expense</h3>
                            <p class="text-gray-600 mb-4">Record a new shared expense.</p>
                        <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['variant' => 'secondary','class' => 'w-full','href' => ''.e(route('expenses.create')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','class' => 'w-full','href' => ''.e(route('expenses.create')).'']); ?>
                            Add Expense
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bento-card','data' => ['variant' => 'interactive','hover' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bento-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'interactive','hover' => true]); ?>
                        <div class="text-center">
                            <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-gray-900 mb-2">View My Reports</h3>
                            <p class="text-gray-600 mb-4">See your personal expense reports.</p>
                            <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['variant' => 'secondary','class' => 'w-full','href' => ''.e(route('reports.index')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'secondary','class' => 'w-full','href' => ''.e(route('reports.index')).'']); ?>
                                View Reports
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
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Exp\ExPLisIT\resources\views/boarder-dashboard.blade.php ENDPATH**/ ?>