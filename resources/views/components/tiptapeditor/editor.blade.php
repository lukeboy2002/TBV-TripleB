@props(['enableImageUpload' => false])
<div class="w-full border border-slate-700 rounded-lg bg-panel2 dark:bg-slate-700 dark:border-slate-700">
    <div class="px-3 py-2 border-b border-slate-700 dark:border-slate-700">
        <div class="flex flex-wrap items-center">
            <div class="flex items-center space-x-1 rtl:space-x-reverse flex-wrap">
                <x-tiptapeditor.toolbar :enable-image-upload="$enableImageUpload"/>
            </div>
        </div>
    </div>
    <div class="px-4 py-2 bg-panel rounded-b-lg dark:bg-panel2">
        {{ $slot }}
    </div>
</div>

