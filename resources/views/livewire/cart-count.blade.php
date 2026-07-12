<span
    class="absolute -top-1.5 -right-1.5 size-4 rounded-full bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 text-[10px] font-bold flex items-center justify-center transition-all"
    @class(['invisible' => $count === 0])
>{{ $count > 9 ? '9+' : $count }}</span>
