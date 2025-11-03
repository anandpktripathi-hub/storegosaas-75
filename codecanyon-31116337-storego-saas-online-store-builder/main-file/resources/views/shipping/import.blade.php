<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Import Shipping CSV File') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('shipping.import') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="flex justify-between">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Download Sample Shipping CSV File') }}</x-label>
                <a href="{{ asset(Storage::url('uploads/sample')).'/sample-shipping.xlsx' }}" download>
                    <x-button.index type="button">
                        <x-icons name="download"></x-icons>
                    </x-button.index>
                </a>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="file" class="block text-sm font-medium mb-1.5">{{ __('Select CSV File') }} <x-required></x-required></x-label>
                <x-file-upload.compact name="file" id="file" data-filename="upload_file" required>
                </x-file-upload.compact>
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Upload') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>

{{-- {{ Form::open(array('route' => array('shipping.import'),'method'=>'post', 'enctype' => "multipart/form-data")) }}
<div class="row">
    <div class="col-md-12 mb-6">
        <div class="d-flex align-items-center g-2 justify-content-between">
            {{Form::label('file',__('Download Sample Shipping CSV File'),['class'=>'col-form-label'])}}
            <a href="{{asset(Storage::url('uploads/sample')).'/sample-shipping.xlsx'}}" class="btn p-2 d-flex align-items-center justify-content-between btn-sm btn-primary btn-icon-only">
                <i class="fa fa-download"></i>
            </a>
        </div>
    </div>
    <div class="col-md-12 mt-1">
        {{Form::label('file',__('Select CSV File'),['class'=>'col-form-label '])}}
        <div class="choose-file form-group">
            <label for="file" class="form-label w-100">
                <input type="file" class="form-control" name="file" id="file" data-filename="upload_file" required>
            </label>
            <p class="upload_file"></p>
        </div>
    </div>
    <div class="form-group py-0 mb-0 col-12 d-flex justify-content-end col-form-label">
        <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Upload')}}" class="btn btn-primary ms-2">
    </div>
</div>
{{ Form::close() }} --}}

