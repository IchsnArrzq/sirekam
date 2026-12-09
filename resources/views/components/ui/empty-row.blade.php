@props([
    'colspan' => 1,
    'message' => 'Belum ada data.',
])

<tr>
    <td colspan="{{ $colspan }}">
        <div class="flex flex-col items-center gap-2 py-12 text-base-content/50">
            <x-ui.icon name="inbox" class="size-10 opacity-50" />
            <p class="text-sm">{{ $message }}</p>
        </div>
    </td>
</tr>
