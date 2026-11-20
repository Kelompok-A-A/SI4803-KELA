<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['active']));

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

foreach (array_filter((['active']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg bg-teal-50 px-3 py-2 text-start text-base font-semibold text-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-500/10 dark:text-teal-300 transition duration-150 ease-in-out'
            : 'block w-full rounded-lg px-3 py-2 text-start text-base font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-100 transition duration-150 ease-in-out';
?>

<a <?php echo e($attributes->merge(['class' => $classes])); ?> <?php if($active ?? false): ?> aria-current="page" <?php endif; ?>>
    <?php echo e($slot); ?>

</a>
<?php /**PATH D:\PPL-PROYEK\SI4803-KELA\resources\views/components/responsive-nav-link.blade.php ENDPATH**/ ?>