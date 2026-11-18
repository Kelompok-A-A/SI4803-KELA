<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            <?php echo e(__('Penugasan Pencatat')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <?php
        $unassigned = $regions->filter(fn ($region) => $region->assignment === null);
        $assignedCount = $regions->count() - $unassigned->count();
        $hasDummy = $regions->contains(fn ($region) => str_contains($region->name, '(dummy)'));
    ?>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>

            <?php if(session('error') || $errors->any()): ?>
                <div class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:bg-red-500/10 dark:text-red-300">
                    <?php echo e(session('error') ?? $errors->first()); ?>

                </div>
            <?php endif; ?>

            <?php if($hasDummy): ?>
                <div class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                    Data wilayah pada halaman ini masih <strong>dummy</strong> untuk pengembangan, bukan data wilayah resmi.
                </div>
            <?php endif; ?>

            <!-- Ringkasan cakupan -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Cakupan penugasan</p>
                <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                    <?php echo e($assignedCount); ?> dari <?php echo e($regions->count()); ?> wilayah sudah memiliki pencatat
                </p>
            </div>

            <!-- Form penugasan -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-base font-semibold text-slate-900 dark:text-slate-100">Tugaskan pencatat ke wilayah</h3>

                <?php if($chroniclers->isEmpty()): ?>
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
                        Belum ada akun berperan Community Chronicler. Minta Admin menetapkan peran tersebut pada sebuah akun.
                    </p>
                <?php elseif($unassigned->isEmpty()): ?>
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
                        Semua wilayah sudah memiliki pencatat. Cabut penugasan terlebih dahulu bila ingin memindahkan.
                    </p>
                <?php else: ?>
                    <form method="POST" action="<?php echo e(route('region-assignments.store')); ?>" class="mt-4 grid gap-4 sm:grid-cols-3 sm:items-end">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label for="region_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Wilayah</label>
                            <select id="region_id" name="region_id" required
                                    class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2 text-sm text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                                <option value="" disabled <?php if(old('region_id') === null): echo 'selected'; endif; ?>>Pilih wilayah</option>
                                <?php $__currentLoopData = $unassigned; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $region): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($region->id); ?>" <?php if((int) old('region_id') === $region->id): echo 'selected'; endif; ?>><?php echo e($region->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label for="chronicler_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Pencatat</label>
                            <select id="chronicler_id" name="chronicler_id" required
                                    class="mt-1 block w-full rounded-xl border-slate-300 bg-white py-2 text-sm text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                                <option value="" disabled <?php if(old('chronicler_id') === null): echo 'selected'; endif; ?>>Pilih pencatat</option>
                                <?php $__currentLoopData = $chroniclers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chronicler): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($chronicler->id); ?>" <?php if((int) old('chronicler_id') === $chronicler->id): echo 'selected'; endif; ?>>
                                        <?php echo e($chronicler->name); ?> (<?php echo e($chronicler->region_assignments_count); ?> wilayah)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Tugaskan <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
                        </div>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Daftar wilayah -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Kode</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Wilayah</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Pencatat</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Ditugaskan</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            <?php $__empty_1 = true; $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $region): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-500 dark:text-slate-400"><?php echo e($region->code); ?></td>
                                    <td class="px-6 py-4 font-semibold text-slate-900 dark:text-slate-100"><?php echo e($region->name); ?></td>
                                    <td class="px-6 py-4">
                                        <?php if($region->assignment): ?>
                                            <span class="font-medium text-slate-900 dark:text-slate-100"><?php echo e($region->assignment->chronicler?->name); ?></span>
                                            <?php if($region->assignment->chronicler && ! $region->assignment->chronicler->isChronicler()): ?>
                                                <span class="ms-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">bukan pencatat lagi</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">Belum ditugaskan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        <?php echo e($region->assignment?->created_at?->format('d M Y') ?? '-'); ?>

                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if($region->assignment): ?>
                                            <form method="POST" action="<?php echo e(route('region-assignments.destroy', $region->assignment)); ?>"
                                                  onsubmit="return confirm('Cabut penugasan pencatat dari wilayah ini?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>

                                                <button type="submit"
                                                        class="rounded-xl border border-red-300 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-500/10">
                                                    Cabut
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-slate-500 dark:text-slate-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada data wilayah.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pemerataan: jumlah wilayah per pencatat -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="border-b border-slate-200 px-6 py-4 dark:border-slate-800">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-slate-100">Jumlah wilayah per pencatat</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Dipakai untuk memantau agar beban pencatatan merata.</p>
                </div>

                <ul class="divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <?php $__empty_1 = true; $__currentLoopData = $chroniclers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chronicler): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="flex items-center justify-between px-6 py-3">
                            <span class="text-slate-900 dark:text-slate-100"><?php echo e($chronicler->name); ?></span>
                            <span class="font-semibold text-slate-700 dark:text-slate-300"><?php echo e($chronicler->region_assignments_count); ?> wilayah</span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="px-6 py-6 text-center text-slate-500 dark:text-slate-400">Belum ada pencatat.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH D:\PPL-PROYEK\SI4803-KELA\resources\views/region-assignments/index.blade.php ENDPATH**/ ?>