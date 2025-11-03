@props(['rating'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Review') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('rating.update', $rating->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $rating->name }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="title" class="block text-sm font-medium mb-1.5">{{ __('Title') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="title" id="title" value="{{ $rating->title }}" placeholder="{{ __('Enter Title') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="rate" class="block text-sm font-medium mb-1.5">{{ __('Rating') }} <x-required></x-required></x-label>
                <x-radio.index name="rate" id="rate" value="{{ $rating->ratting }}">
                    <x-radio.star value="1" maxStars="5" color="yellow"></x-radio.star>
                </x-radio.index>
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="description" class="block text-sm font-medium mb-1.5">{{ __('Description') }}</x-label>
                <x-textarea.textarea name="description" id="description" placeholder="{{ __('Enter Description') }}" :value="$rating->description ?? ''" rows="3" class="w-full"></x-textarea.textarea>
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

{{-- {{Form::model($rating, array('route' => array('rating.update', $rating->id), 'method' => 'PUT', 'class'=>'needs-validation', 'novalidate')) }}
<div class="row">
    <div class="col-12">
        <div class="form-group">
            {{Form::label('name',__('Name'), ['class' => 'form-label']) }}<x-required></x-required>
            {{Form::text('name',null,array('class'=>'form-control','placeholder'=>__('Enter Name'),'required'=>'required'))}}
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            {{Form::label('title',__('Title'), ['class' => 'form-label']) }}<x-required></x-required>
            {{Form::text('title',null,array('class'=>'form-control','placeholder'=>__('Enter Title'),'required'=>'required'))}}
        </div>
    </div>
    <div class="col-sm-12 pb-2">
        {{Form::label('title',__('Rating'), ['class' => 'form-label']) }}<x-required></x-required>
        <div id="rating_div">
            <div class="rate p-0">
                <input type="radio" class="rating" id="star5" name="rate" value="5" {{($rating->ratting == '5')?'checked':''}}>
                <label for="star5" title="text">5 stars</label>
                <input type="radio" class="rating" id="star4" name="rate" value="4" {{($rating->ratting == '4')?'checked':''}}>
                <label for="star4" title="text">4 stars</label>
                <input type="radio" class="rating" id="star3" name="rate" value="3" {{($rating->ratting == '3')?'checked':''}}>
                <label for="star3" title="text">3 stars</label>
                <input type="radio" class="rating" id="star2" name="rate" value="2" {{($rating->ratting == '2')?'checked':''}}>
                <label for="star2" title="text">2 stars</label>
                <input type="radio" class="rating" id="star1" name="rate" value="1" {{($rating->ratting == '1')?'checked':''}}>
                <label for="star1" title="text">1 star</label>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="form-group">
            {{Form::label('description',__('Description'), ['class' => 'form-label']) }}<x-required></x-required>
            {{Form::textarea('description',null,array('class'=>'form-control','rows'=>3,'placeholder'=>__('Enter Description'),'required'=>'required'))}}
        </div>
    </div>
    <div class="form-group col-12 py-0 mb-0 d-flex justify-content-end col-form-label">
        <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Save')}}"  id="saverating" class="btn btn-primary ms-2">
    </div>
</div>
{{Form::close()}} --}}
