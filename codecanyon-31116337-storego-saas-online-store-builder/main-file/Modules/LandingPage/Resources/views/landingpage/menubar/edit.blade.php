<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Page') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('custom_page.update', $key) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4 template-page-toggle">
            <div class="grid grid-cols-1">
                <x-label for="menubar_page_name" class="block text-sm font-medium mb-1.5">{{ __('Page Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="menubar_page_name" id="menubar_page_name" value="{{ $page['menubar_page_name'] ?? '' }}" placeholder="{{ __('Enter Page Name') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2">
                <x-radio.index name="template_name" value="{{ isset($page['template_name']) && $page['template_name'] ? $page['template_name'] : 'page_content' }}" class="flex flex-row space-y-0 space-x-4">
                    <x-radio.item value="page_content" id="page_content" class="page_content" data-name="page_content">{{ __('Page Content') }}</x-radio.item>
                    <x-radio.item value="page_url" id="page_url" class="page_url" data-name="page_url">{{ __('Page URL') }}</x-radio.item>
                </x-radio.index>
            </div>
            <div class="grid grid-cols-1 page_url_field hidden">
                <x-label for="page_url" class="block text-sm font-medium mb-1.5">{{ __('Page URL') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="page_url" id="page_url" value="{{ $page['page_url'] ?? '' }}" placeholder="{{ __('Enter Page URL') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 page_content_field">
                <x-summernote name="menubar_page_contant" id="menubar_page_contant_{{ $key }}" label="{{ __('Page Content') }}" :value="$page['menubar_page_contant'] ?? ''" placeholder="{{ __('Enter Page Content') }}" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3">
                <div class="flex items-between gap-2">
                    <x-switch name="header" id="header" :checked="$page['header'] == 'on'" class="" />
                    <x-label for="header" class="block text-sm font-medium mb-1.5">{{ __('Header') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="footer" id="footer" :checked="$page['footer'] == 'on'" class="" />
                    <x-label for="footer" class="block text-sm font-medium mb-1.5">{{ __('Footer') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="login" id="login" :checked="$page['login'] == 'on'" class="" />
                    <x-label for="login" class="block text-sm font-medium mb-1.5">{{ __('Login') }}</x-label>
                </div>
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Update') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>

{{-- {{Form::model(null, array('route' => array('custom_page.update', $key), 'method' => 'PUT', 'class'=>'needs-validation', 'novalidate')) }}
    @csrf
    <div class="row">
        <div class="form-group col-md-12">
            {{Form::label('name',__('Page Name'),['class'=>'form-label'])}}<x-required></x-required>
            {{Form::text('menubar_page_name',$page['menubar_page_name'],array('class'=>'form-control font-style','placeholder'=>__('Enter Page Name'),'required'=>'required'))}}
        </div>
        <div class="form-group">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="template_name" value="page_content"
                        id="page_content" data-name="page_content"  {{ ( isset($page['template_name']) && $page['template_name'] == 'page_content') ? "checked = 'checked'" : ''  }}>
                <label class="form-check-label" for="page_content">
                    {{ 'Page Content' }}
                </label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="template_name"  value="page_url" id="page_url"
                        data-name="page_url" {{ ( isset($page['template_name']) && $page['template_name'] == 'page_url') ? "checked = 'checked'" : ''  }}>
                <label class="form-check-label" for="page_url">
                    {{ 'Page URL' }}
                </label>
            </div>
        </div>

        <div class="form-group col-md-12 page_content mb-0">
            {{ Form::label('description', __('Page Content'), ['class' => 'form-label']) }}
            {!! Form::textarea('menubar_page_contant', (isset($page['menubar_page_contant']) && !empty($page['menubar_page_contant'])) ? $page['menubar_page_contant'] : '' , [
                'class' => 'form-control summernote-simple',
                'rows' => '5',
            ]) !!}
        </div>

        <div class="form-group col-md-12 page_url mb-0">
            {{ Form::label('page_url', __('Page URL'), ['class' => 'form-label']) }}
            {{ Form::text('page_url', ( isset($page['page_url']) && !empty($page['page_url'])) ? $page['page_url'] : '', ['class' => 'form-control font-style', 'placeholder' => __('Enter Page URL')]) }}
        </div>

        <div class="col-lg-2 col-xl-2 col-md-2">
            <div class="form-check form-switch ml-1">
                <input type="checkbox" class="form-check-input" id="cust-theme-bg" name="header" {{ $page['header'] == 'on' ? 'checked' : "" }} />
                <label class="form-check-label f-w-600 pl-1" for="cust-theme-bg" >{{__('Header')}}</label>
            </div>
        </div>

        <div class="col-lg-2 col-xl-2 col-md-2">
            <div class="form-check form-switch ml-1">
                <input type="checkbox" class="form-check-input" id="cust-darklayout" name="footer"{{ $page['footer'] == 'on' ? 'checked' : "" }}/>
                <label class="form-check-label f-w-600 pl-1" for="cust-darklayout">{{ __('Footer') }}</label>
            </div>
        </div>

        <div class="col-lg-2 col-xl-2 col-md-2">
            <div class="form-check form-switch ml-1">
                <input type="checkbox" class="form-check-input" id="login" name="login"{{ $page['login'] == 'on' ? 'checked' : "" }}/>
                <label class="form-check-label f-w-600 pl-1" for="login">{{ __('Login') }}</label>
            </div>
        </div>
    </div>
    <div class="modal-footer pb-0">
        <input type="button" value="{{__('Cancel')}}" class="btn  btn-secondary" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Update')}}" class="btn  btn-primary">
    </div>
{{ Form::close() }} --}}

<script>

    $(document).ready(function() {
        $('input[name="template_name"]:checked').trigger('change');
    });
    $('input[name="template_name"]').change(function() {
        var radioValue = $('input[name="template_name"]:checked').val();
        var page_url = $('.page_url');
        var page_content = $('.page_content');

        if (radioValue === "page_content") {
            page_content.show();
            page_url.hide();
        } else {
            page_content.hide();
            page_url.show();
        }
    });

</script>
