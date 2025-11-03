@props(['config'])

<div class="sidebar-context hidden">
    {{-- This component passes sidebar styling context to child components --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.sidebarConfig = @json($config['sidebar']);
        });
    </script>
</div>