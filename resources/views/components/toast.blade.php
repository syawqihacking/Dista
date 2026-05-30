@props(['message', 'type' => 'success'])

<div class="toast toast-{{ $type }}" data-toast>
    <i data-lucide="check-circle"></i>
    <span>{{ $message }}</span>
</div>
