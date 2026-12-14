@props(['kind' => 'primary'])
<button {{ $attributes->merge(['type' => 'submit'])->class(['inline-flex h-10 w-full items-center justify-center rounded-xl text-[14px] font-medium transition ', 'bg-accent text-accent-ink hover:bg-accent-hover' => $kind === 'primary', 'border border-line-strong bg-surface text-ink hover:bg-surface-2' => $kind === 'secondary']) }}>{{ $slot }}</button>
