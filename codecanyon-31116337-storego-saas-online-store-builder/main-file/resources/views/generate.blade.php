@props(['templateName', 'currantLang', 'modalId'])

<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Generate Content With AI') }}</x-dialog.title>
    </x-dialog.header>

    {{-- Add a unique ID and a common class to the form --}}
    <form action="" id="myForm-{{ $modalId }}" class="ai-generate-form" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf
        {{-- This hidden input will help us identify which form we're working with --}}
        <input type="hidden" name="modal_id" value="{{ $modalId }}">
        
        <div class="grid gap-4 pt-4">
            <div class="space-y-4">
                <x-card class="!gap-4">
                    <x-card.header>
                        <x-card.title>{{ __('For What') }}</x-card.title>
                    </x-card.header>
                    <x-card.content>
                        <div class="flex flex-wrap gap-6">
                            @foreach($templateName as $value)
                                <div class="flex items-center">
                                    <input 
                                        class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus:outline-none flex items-center justify-center accent-primary focus:ring-primary template_name" 
                                        type="radio" 
                                        name="template_name"
                                        value="{{ $value->id }}" 
                                        id="product_name_{{ $value->id }}_{{ $modalId }}" {{-- Unique ID for the label --}}
                                        data-name="{{ $value->template_name }}"
                                        @if($loop->first) checked @endif> {{-- Check the first item by default --}}
                                    <label class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300" for="product_name_{{ $value->id }}_{{ $modalId }}">
                                        {{ ucwords(str_replace('_',' ',$value->template_name)) }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </x-card.content>
                </x-card>
            </div>
            @php
                if(!isset($currantLang)){
                    $currantLang = \Auth::user()->lang;
                }
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-label for="language-{{ $modalId }}" class="block text-sm font-medium mb-1.5">{{ __('Language') }} <x-required></x-required></x-label>
                    <div class="col-span-3">
                        <x-select name="language" id="language-{{ $modalId }}" :value="$currantLang" required>
                            @foreach (App\Models\Utility::flagOfCountry() as $key => $lang)
                                <x-select.option value="{{ $key }}">{{ Str::upper($lang) }}</x-select.option>
                            @endforeach
                        </x-select>
                    </div>
                </div>
                {{-- Add a specific class to the tone div to find it easily --}}
                <div class="tone-wrapper">
                    <x-label for="tone-{{ $modalId }}" class="block text-sm font-medium mb-1.5">{{ __('Tone') }} <x-required></x-required></x-label>
                    <div class="col-span-3">
                        @php
                            $tones = [
                                'funny'=>'funny', 'casual'=> 'casual', 'excited'=>'excited', 'professional'=>'professional', 'witty'=>'witty', 'sarcastic'=>'sarcastic',
                                'feminine'=>'feminine', 'masculine'=> 'masculine', 'bold'=> 'bold', 'dramatic'=> 'dramatic', 'gumpy'=> 'gumpy', 'secretive'=> 'secretive'
                            ];
                        @endphp
                        <x-select name="tone" id="tone-{{ $modalId }}" value="funny" required>
                            @foreach ($tones as $key => $tone)
                                <x-select.option value="{{ $key }}">{{ $tone }}</x-select.option>
                            @endforeach
                        </x-select>
                    </div>
                </div>
                <div>
                    <x-label for="ai_creativity-{{ $modalId }}" class="block text-sm font-medium mb-1.5">{{ __('AI Creativity') }} <x-required></x-required></x-label>
                    <div class="col-span-3">
                        <x-select name="ai_creativity" id="ai_creativity-{{ $modalId }}" value="1" required>
                            <x-select.option value="1">{{ __('High') }}</x-select.option>
                            <x-select.option value="0.5">{{ __('Medium') }}</x-select.option>
                            <x-select.option value="0">{{ __('Low') }}</x-select.option>
                        </x-select>
                    </div>
                </div>
                <div>
                    <x-label for="num_of_result-{{ $modalId }}" class="block text-sm font-medium mb-1.5">{{ __('Number of Result') }} <x-required></x-required></x-label>
                    <div class="col-span-3">
                        <x-select name="num_of_result" id="num_of_result-{{ $modalId }}" value="1" required>
                            @for($i = 1; $i <= 10; $i++)
                                <x-select.option value="{{ $i }}">{{ $i }}</x-select.option>
                            @endfor
                        </x-select>
                    </div>
                </div>
                <div>
                    <x-label for="result_length-{{ $modalId }}" class="block text-sm font-medium mb-1.5">{{ __('Maximum Result Length') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="result_length" id="result_length-{{ $modalId }}" value="10" placeholder="{{ __('Enter Maximum Result Length') }}" class="w-full" required />
                </div>
            </div>
            {{-- Use a class instead of ID for the keywords container --}}
            <div class="getkeywords-div">
            </div>
        </div>
        <div>
            <div class="response">
                <div class="flex justify-between items-center gap-2 flex-wrap">
                    {{-- Use a class for the generate button --}}
                    <a href="#!" class="generate-button">
                        <x-button.index type="button" size="sm">
                            {{-- Use a class for the span inside the button --}}
                            <span class="re-generate-span">{{ __('Generate') }}</span>
                        </x-button.index>
                    </a>
            
                    <div class="flex gap-2">
                        {{-- Remove onclick and use classes to bind events --}}
                        <a href="#!" class="copy-selected-text-button">
                            <x-button.index type="button" size="sm">
                                <x-icons name="copy"></x-icons>
                                {{ __('Copy Selected Text') }}
                            </x-button.index>
                        </a>
                        <a href="#!" class="copy-text-button">
                            <x-button.index type="button" size="sm">
                                <x-icons name="copy"></x-icons>
                                {{ __('Copy Text') }}
                            </x-button.index>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1">
        {{-- Use a class for the AI description textarea --}}
        <x-textarea.textarea name="description" rows="5" class="w-full ai-description-textarea" placeholder="{{ __('Description') }}"></x-textarea.textarea>
    </div>
</x-dialog.content>

{{-- @push('script-page')
    
    <script>
        function copyText() {
            var selected = $('input[name="template_name"]:checked').attr('data-name');
            var copied = $("#ai-description").val();
            var input= $('input[name='+selected+']').length;
            if(input>0){
                $('input[name='+selected+']').val(copied)
            }
            else{
                if($('textarea[name='+selected+']').hasClass('pc-tinymce-2')){

                    tinymce.get(selected).setContent(copied);
                }
                else{
                    $('textarea[name='+selected+']').val(copied)
                }
            }
            // show_toastr('success', "@lang('Result text has been copied successfully')", 'success');
            // Close only this specific dialog by finding the close button within the current form's dialog
            const currentForm = document.getElementById('myForm');
            const currentDialog = currentForm.closest('[data-slot="dialog-content"]');
            if (currentDialog) {
                const closeBtn = currentDialog.querySelector('[data-slot="dialog-close"]');
                if (closeBtn) {
                    closeBtn.click();
                }
            }
        }
        function copySelectedText() {
            
            var selected = $('input[name="template_name"]:checked').attr('data-name');
            var selectedText = window.getSelection().toString();
            var input= $('input[name='+selected+']').length;
            if(input>0){
                $('input[name='+selected+']').val(selectedText)
            }
            else{
                if($('textarea[name='+selected+']').hasClass('pc-tinymce-2')){
                    tinymce.get(selected).setContent(selectedText)
                }
                else{
                    $('textarea[name='+selected+']').val(selectedText)
                }
               
            }
            // show_toastr('success', "@lang('Result text has been copied successfully')", 'success');
            // Close only this specific dialog by finding the close button within the current form's dialog
            const currentForm = document.getElementById('myForm');
            const currentDialog = currentForm.closest('[data-slot="dialog-content"]');
            if (currentDialog) {
                const closeBtn = currentDialog.querySelector('[data-slot="dialog-close"]');
                if (closeBtn) {
                    closeBtn.click();
                }
            }
        
        }
        $(function () {
            $("#myForm input:radio:first").prop("checked", true).trigger("change");
        });
        $(document).on('change','.template_name',function(){
            var templateId = $(this).val();
            var url = 
            $.ajax({
                type:'post',
                url: '{{route('generate.keywords',['__templateId'])}}'.replace('__templateId', templateId),
                datType: 'json',
                data: {
                   '_token': '{{ csrf_token() }}',
                   'template_id': templateId,
                },
                success: function(data){
                   if(data.tone == 1){
                        $('.tone').removeClass('hidden');
                        $('.tone select').attr('name','tone');
                    }
                    else{
                        $('.tone').addClass('hidden');
                        $('.tone select').removeAttr('name');
                   }
                   $('#getkeywords').empty();
                   $('#getkeywords').append(data.template)
                },
            })
        })
        $('body').on('click','#generate',function(){
            var form=$("#myForm");
            $.ajax({
                type:'post',
                url : '{{ route('generate.response') }}',
                datType: 'json',
                data:form.serialize(),
                beforeSend: function(msg){
                    $("#re-generate").empty();
                    var html = '<div class="h-4 w-4 border-2 border-t-transparent border-white rounded-full animate-spin"></div>';
                    $("#re-generate").append(html);
                },
                afterSend: function(msg){
                    $("#generate2").empty();
                    var html = `<a class="btn btn-primary" href="#!" id="generate">{{ __('Generate') }}</a>`;
                    $("#generate2").replaceWith(html);
                
                },
                success: function(data){
                    $('.response').removeClass('hidden');
                    $('#re-generate').text("@lang('Re-Generate')");
                    if(data.message){
                        show_toastr('error', data.message, 'error');
                        // Close only this specific dialog by finding the close button within the current form's dialog
                        const currentForm = document.getElementById('myForm');
                        const currentDialog = currentForm.closest('[data-slot="dialog-content"]');
                        if (currentDialog) {
                            const closeBtn = currentDialog.querySelector('[data-slot="dialog-close"]');
                            if (closeBtn) {
                                closeBtn.click();
                            }
                        }
                    }
                    else{
                        $('#ai-description').val(data)
                    }
                },
            });
        });
        $('body').on('click','.generate_data',function(){
            $('#re-generate').text("@lang('Generate')");
            $('#ai-description').val('');
            $("#myForm input:radio:first").prop("checked", true).trigger("change");
            // $('#getkeywords').find('input, textarea').val('');
        });
        
    </script>
   
@endpush --}}