@props([
    'method' => 'POST',
    'action' => '',
    'enctype' => '',
    'class' => '',
])

{{-- <form 
    x-data="{ 
        errors: {},
        isSubmitting: false,
        
        async submitForm(event) {
            this.isSubmitting = true;
            this.errors = {};
            
            try {
                const formData = new FormData(event.target);
                const response = await fetch(event.target.action, {
                    method: event.target.method,
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                });
                
                const result = await response.json();
                
                if (!response.ok) {
                    if (result.errors) {
                        this.errors = result.errors;
                    }
                    
                    // Dispatch validation error event
                    this.$dispatch('form-validation-errors', { errors: this.errors });
                } else {
                    // Dispatch success event
                    this.$dispatch('form-submit-success', { result });
                    
                    // Reset form if needed
                    if (event.target.dataset.reset === 'true') {
                        event.target.reset();
                    }
                }
            } catch (error) {
                console.error('Form submission error:', error);
                this.$dispatch('form-submit-error', { error });
            } finally {
                this.isSubmitting = false;
            }
        }
    }"
    @submit.prevent="submitForm"
    method="{{ strtoupper($method) !== 'GET' ? 'POST' : 'GET' }}"
    action="{{ $action }}"
    @if($enctype) enctype="{{ $enctype }}" @endif
    {{ $attributes->merge(['class' => 'space-y-6 ' . $class]) }}
>
    @csrf
    @if(strtoupper($method) !== 'GET' && strtoupper($method) !== 'POST')
        @method($method)
    @endif
    
    {{ $slot }}
</form> --}}

<form 
    method="{{ strtoupper($method) !== 'GET' ? 'POST' : 'GET' }}"
    action="{{ $action }}"
    @if($enctype) enctype="{{ $enctype }}" @endif
    {{ $attributes->merge(['class' => 'space-y-6 ' . $class]) }}
>
    @csrf
    @if(strtoupper($method) !== 'GET' && strtoupper($method) !== 'POST')
        @method($method)
    @endif
    
    {{ $slot }}
</form>