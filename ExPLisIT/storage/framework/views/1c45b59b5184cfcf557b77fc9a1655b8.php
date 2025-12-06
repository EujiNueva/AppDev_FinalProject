<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'info',
    'hover' => false,
    'class' => ''
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'variant' => 'info',
    'hover' => false,
    'class' => ''
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $baseStyles = 'rounded-3xl p-8 bg-white transition-all duration-200 ease-out';

    $variantStyles = [
        'info' => 'shadow-md',
        'form' => 'shadow-lg',
        'metric' => 'shadow-md border border-gray-100',
        'interactive' => 'shadow-md hover:shadow-xl cursor-pointer'
    ];

    $hoverStyles = $hover ? 'hover:shadow-xl hover:-translate-y-0.5' : '';

    $classes = $baseStyles . ' ' . ($variantStyles[$variant] ?? $variantStyles['info']) . ' ' . $hoverStyles . ' ' . $class;
?>

<div <?php echo e($attributes->merge(['class' => $classes])); ?>>
    <?php echo e($slot); ?>

</div>

<?php /**PATH C:\xampp\htdocs\Exp\ExPLisIT\resources\views/components/bento-card.blade.php ENDPATH**/ ?>