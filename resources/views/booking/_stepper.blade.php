<ol class="mb-8 grid grid-cols-3 gap-3 text-sm">
    @foreach ([1 => 'Data Hewan', 2 => 'Dokter & Jadwal', 3 => 'Konfirmasi'] as $n => $label)
        <li class="flex items-center gap-3">
            <span @class(['flex h-9 w-9 shrink-0 items-center justify-center rounded-full font-bold', 'bg-[#14b8a6] text-white' => $n <= $step, 'bg-slate-200 text-slate-500' => $n > $step])>{{ $n < $step ? '✓' : $n }}</span>
            <span @class(['font-semibold text-[#0f2f57]' => $n <= $step, 'text-slate-400' => $n > $step])>{{ $label }}</span>
        </li>
    @endforeach
</ol>
