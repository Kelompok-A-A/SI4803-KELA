@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-slate-300 bg-white py-2.5 text-slate-900 placeholder:text-slate-400 shadow-sm focus:border-teal-600 focus:ring-teal-600 disabled:bg-slate-100 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-teal-500 dark:focus:ring-teal-500 dark:disabled:bg-slate-800']) }}>
