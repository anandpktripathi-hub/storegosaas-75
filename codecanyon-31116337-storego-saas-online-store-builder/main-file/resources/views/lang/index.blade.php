@extends('layouts-1.admin')

@php
    $pageTitle = __('Language');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Language'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    @if($currantLang != (!empty( $settings['default_language']) ?  $settings['default_language'] : 'en'))
        <x-tooltip.index>
            <x-tooltip.trigger>
                <input type="hidden" name="disable_lang" value="off">
                <x-switch name="disable_lang" id="disable_lang" :checked="!in_array($currantLang,$disabledLang) ? true : false" />
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Enable/Disable') }}
            </x-tooltip.content>
        </x-tooltip.index>

        @can('Delete Language')
            <x-dialog>
                <x-dialog.trigger>
                    <x-tooltip.index>
                        <x-tooltip.trigger>
                            <x-button.index type="button" variant="destructive" size="sm">
                                <x-icons name="trash" class="w-4 h-4" />
                            </x-button.index>
                        </x-tooltip.trigger>
                        <x-tooltip.content>{{ __('Delete') }}</x-tooltip.content>
                    </x-tooltip.index>
                </x-dialog.trigger>
                <x-dialog.content>
                    <x-dialog.header>
                        <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                    </x-dialog.header>
                    <div class="py-4">
                        {{ __('Are you sure you want to delete this langauge? This action cannot be undone.') }}
                    </div>
                    <x-dialog.footer>
                        <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                        <form method="POST" action="{{ route('lang.destroy', $currantLang) }}" id="delete-form-{{ $currantLang }}">
                            @csrf
                            @method('DELETE')
                            <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                        </form>
                    </x-dialog.footer>
                </x-dialog.content>
            </x-dialog>
        @endcan
    @endif
@endsection

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- Vertical Language Menu --}}
        <div class="w-full lg:w-64 shrink-0">
            <div class="sticky top-4 bg-card border rounded-lg shadow-sm">
                <div class="p-4 border-b bg-muted/40 font-semibold text-sm">
                    {{ __('Languages') }}
                </div>
                <div class="divide-y">
                    @foreach($languages as $code => $lang)
                        <a href="{{ route('manage.language', [$code]) }}"
                           class="flex items-center justify-between px-4 py-3 text-sm transition rounded @if($currantLang == $code) bg-primary text-primary-foreground font-medium @else  hover:bg-muted @endif">
                            <span>{{ ucfirst($lang) }}</span>
                            <x-icons name="chevron-right" class="w-4 h-4" />
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    
        {{-- Tabbed Language Management --}}
        <div class="flex-1">
            <x-tabs defaultValue="labels">
                {{-- Horizontal Tab Navigation --}}
                <x-tabs.list class="flex space-x-2 border-b border-muted/50 mb-4 w-full">
                    <x-tabs.trigger value="labels" class="px-4 py-4 text-sm rounded-t-md aria-selected:bg-background aria-selected:border-b-2 aria-selected:border-primary hover:bg-muted transition">
                        {{ __('Labels') }}
                    </x-tabs.trigger>
                    <x-tabs.trigger value="messages" class="px-4 py-4 text-sm rounded-t-md aria-selected:bg-background aria-selected:border-b-2 aria-selected:border-primary hover:bg-muted transition">
                        {{ __('Messages') }}
                    </x-tabs.trigger>
                </x-tabs.list>
    
                {{-- Labels Tab --}}
                <x-tabs.content value="labels" class="p-4 bg-card border rounded-lg shadow-sm">
                    <x-form.index action="{{ route('store.language.data',[$currantLang]) }}" method="POST" enctype="multipart/form-data" class="space-y-6 needs-validation" novalidate>
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            @foreach($arrLabel as $label => $value)
                                <div>
                                    <x-label class="mb-1" for="label_{{ $label }}">{{ $label }}</x-label>
                                    <x-input.input type="text" name="label[{{ $label }}]" id="label_{{ $label }}" value="{{ $value }}" />
                                </div>
                            @endforeach
                        </div>
                        <div class="flex justify-end">
                            <x-button.index type="submit">
                                {{ __('Save Changes') }}
                            </x-button.index>
                        </div>
                    </x-form.index>
                </x-tabs.content>
    
                {{-- Messages Tab --}}
                <x-tabs.content value="messages" class="p-4 bg-card border rounded-lg shadow-sm">
                    <x-form.index method="POST" action="{{ route('store.language.data', [$currantLang]) }}" enctype="multipart/form-data" class="space-y-6 needs-validation" novalidate>
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            @foreach($arrMessage as $fileName => $fileValue)
                                <div class="col-span-1 lg:col-span-2">
                                    <h5 class="font-semibold text-lg mb-2">{{ ucfirst($fileName) }}</h5>
                                </div>
    
                                @foreach($fileValue as $label => $value)
                                    @include('lang.language-nested-input', ['path' => [$fileName, $label], 'value' => $value])
                                @endforeach
                            @endforeach
                        </div>
                        <div class="flex justify-end">
                            <x-button.index type="submit">
                                {{ __('Save Changes') }}
                            </x-button.index>
                        </div>
                    </x-form.index>
                </x-tabs.content>
    
            </x-tabs>
        </div>
    </div>
@endsection

@push('script-page')
    <script>
        $(document).on('click','#disable_lang',function(){
            var val = $(this).find('input[name="disable_lang"]').val() === 'on' ? 1 : 0;
        //    var val = $(this).prop("checked");
           if(val == true){
                var langMode = 'on';
           }
           else{
            var langMode = 'off';
           }
           $.ajax({
                type:'POST',
                url: "{{route('disablelanguage')}}",
                datType: 'json',
                data:{
                    "_token": "{{ csrf_token() }}",
                    "mode":langMode,
                    "lang":"{{ $currantLang }}"
                },
                success : function(data){
                    show_toastr('Success',data.message, 'success')
                }
           });
        });
    </script>
@endpush

