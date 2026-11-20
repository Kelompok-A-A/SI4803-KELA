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
            <?php echo e(__('Data Kronologis Kejadian')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <?php
        $input = 'mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 focus:border-teal-600 focus:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
        $label = 'block text-xs font-semibold text-slate-500 dark:text-slate-400';
    ?>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <p class="text-sm text-slate-600 dark:text-slate-400">
                Menampilkan kejadian yang sudah disetujui, berurutan berdasarkan waktu kejadian.
                Total: <span class="font-semibold text-slate-900 dark:text-slate-100"><?php echo e($events->total()); ?></span> event.
            </p>

            
            <form method="GET" action="<?php echo e(route('events.chronology.index')); ?>"
                  class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
                    <div class="lg:col-span-2">
                        <label for="q" class="<?php echo e($label); ?>">Cari judul</label>
                        <input id="q" type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Judul event" class="<?php echo e($input); ?>">
                    </div>

                    <div>
                        <label for="klasifikasi" class="<?php echo e($label); ?>">Klasifikasi</label>
                        <select id="klasifikasi" name="klasifikasi" class="<?php echo e($input); ?>">
                            <option value="">Semua</option>
                            <?php $__currentLoopData = $klasifikasiList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id); ?>" <?php if((string) request('klasifikasi') === (string) $k->id): echo 'selected'; endif; ?>><?php echo e($k->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="wilayah" class="<?php echo e($label); ?>">Wilayah</label>
                        <select id="wilayah" name="wilayah" class="<?php echo e($input); ?>">
                            <option value="">Semua</option>
                            <?php $__currentLoopData = $wilayahList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($w->id); ?>" <?php if((string) request('wilayah') === (string) $w->id): echo 'selected'; endif; ?>><?php echo e($w->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="dari" class="<?php echo e($label); ?>">Dari tanggal</label>
                        <input id="dari" type="date" name="dari" value="<?php echo e(request('dari')); ?>" class="<?php echo e($input); ?>">
                    </div>

                    <div>
                        <label for="sampai" class="<?php echo e($label); ?>">Sampai tanggal</label>
                        <input id="sampai" type="date" name="sampai" value="<?php echo e(request('sampai')); ?>" class="<?php echo e($input); ?>">
                    </div>
                </div>

                <?php if($errors->any()): ?>
                    <p class="mt-3 text-sm font-medium text-red-700 dark:text-red-300"><?php echo e($errors->first()); ?></p>
                <?php endif; ?>

                <div class="mt-4 flex flex-wrap items-end gap-3">
                    <div>
                        <label for="urutan" class="<?php echo e($label); ?>">Urutan waktu</label>
                        <select id="urutan" name="urutan" class="<?php echo e($input); ?>">
                            <option value="asc" <?php if($urutan === 'asc'): echo 'selected'; endif; ?>>Terlama ke terbaru</option>
                            <option value="desc" <?php if($urutan === 'desc'): echo 'selected'; endif; ?>>Terbaru ke terlama</option>
                        </select>
                    </div>
                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                        Terapkan
                    </button>
                    <a href="<?php echo e(route('events.chronology.index')); ?>"
                       class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        Reset
                    </a>
                </div>
            </form>

            
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50 text-left text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">No</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Waktu kejadian</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Event</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Klasifikasi</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Wilayah</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Koordinat</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Pencatat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-500 dark:text-slate-400"><?php echo e($events->firstItem() + $loop->index); ?></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400"><?php echo e($event->occurred_at?->format('d M Y H:i') ?? '-'); ?></td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900 dark:text-slate-100"><?php echo e($event->title); ?></div>
                                        <?php if($event->description): ?>
                                            <div class="mt-0.5 text-xs text-slate-500 dark:text-slate-400"><?php echo e(\Illuminate\Support\Str::limit($event->description, 90)); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400"><?php echo e($event->classification?->name ?? '-'); ?></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400"><?php echo e($event->region?->name ?? '-'); ?></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400">
                                        <?php if($event->latitude !== null && $event->longitude !== null): ?>
                                            <?php echo e(number_format((float) $event->latitude, 5)); ?>, <?php echo e(number_format((float) $event->longitude, 5)); ?>

                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-400"><?php echo e($event->recorder?->name ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada event yang disetujui pada filter ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <?php echo e($events->links()); ?>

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
<?php endif; ?><?php /**PATH D:\PPL-PROYEK\SI4803-KELA\resources\views/events/chronology/index.blade.php ENDPATH**/ ?>