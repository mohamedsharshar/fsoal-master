<div class="p-4">
    @if($isPublic)
        <p class="mb-2">{{ __('ms_lang.public_class_share_description') }}</p>
        <div class="flex items-center space-x-2">
            <input type="text" value="{{ $url }}" readonly
                   class="flex-1 px-3 py-2 border border-gray-300 rounded-md">
            <button onclick="copyToClipboard('{{ $url }}')"
                    class="px-4 py-2 bg-primary-600 text-white rounded-md">
                {{ __('ms_lang.copy') }}
            </button>
        </div>
    @else
        <p class="mb-2">{{ __('ms_lang.private_class_share_description') }}</p>
        <div class="bg-yellow-100 border border-yellow-400 rounded-md p-3 mb-4">
            <p class="text-yellow-800">{{ __('ms_lang.invite_only_warning') }}</p>
        </div>
        <div class="flex items-center space-x-2">
            <input type="text" value="{{ $url }}" readonly
                   class="flex-1 px-3 py-2 border border-gray-300 rounded-md font-mono">
            <button onclick="copyToClipboard('{{ $url }}')"
                    class="px-4 py-2 bg-primary-600 text-white rounded-md">
                {{ __('ms_lang.copy') }}
            </button>
        </div>
    @endif
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('{{ __("ms_lang.copied_to_clipboard") }}');
    }).catch(err => {
        console.error('Failed to copy: ', err);
        alert('{{ __("ms_lang.failed_to_copy") }}');
    });
}
</script>
