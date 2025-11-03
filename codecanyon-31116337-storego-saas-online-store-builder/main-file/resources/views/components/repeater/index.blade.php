@props([
    'name',
    'label' => null,
    'items' => [],
    'fields' => [],
])

<div x-data="{
    items: {{ json_encode($items) }},
    add() {
        this.items.push({});
    },
    remove(index) {
        this.items.splice(index, 1);
    }
}">
    @if($label)
        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
    @endif

    <div class="space-y-2">
        <template x-for="(item, index) in items" :key="index">
            <div class="flex items-start space-x-2 p-3 border rounded-md bg-gray-50">
                <div class="flex-grow grid grid-cols-1 md:grid-cols-{{ count($fields) }} gap-3">
                    @foreach($fields as $field)
                        <div>
                            @if($field['type'] === 'text' || $field['type'] === 'email' || $field['type'] === 'number')
                                <x-form.field :label="$field['label'] ?? ''" x-bind:name="`{{ $name }}[${index}][{{ $field['name'] }}]`">
                                    <x-input.input 
                                        x-bind:id="`{{ $name }}_${index}_{{ $field['name'] }}`"
                                        x-bind:name="`{{ $name }}[${index}][{{ $field['name'] }}]`"
                                        x-bind:value="item['{{ $field['name'] }}'] || ''"
                                        type="{{ $field['type'] }}"
                                        :placeholder="$field['placeholder'] ?? ''"
                                    />
                                </x-form.field>
                            @elseif($field['type'] === 'textarea')
                                <x-form.field :label="$field['label'] ?? ''" x-bind:name="`{{ $name }}[${index}][{{ $field['name'] }}]`">
                                    <x-textarea.textarea
                                        x-bind:id="`{{ $name }}_${index}_{{ $field['name'] }}`"
                                        x-bind:name="`{{ $name }}[${index}][{{ $field['name'] }}]`"
                                        x-text="item['{{ $field['name'] }}'] || ''"
                                        :placeholder="$field['placeholder'] ?? ''"
                                    ></x-textarea.textarea>
                                </x-form.field>
                            @elseif($field['type'] === 'select')
                                <x-form.field :label="$field['label'] ?? ''" x-bind:name="`{{ $name }}[${index}][{{ $field['name'] }}]`">
                                    <x-select.index
                                        x-bind:id="`{{ $name }}_${index}_{{ $field['name'] }}`"
                                        x-bind:name="`{{ $name }}[${index}][{{ $field['name'] }}]`"
                                        x-bind:value="item['{{ $field['name'] }}'] || ''"
                                    >
                                        @if(isset($field['options']))
                                            @foreach($field['options'] as $value => $label)
                                                <x-select.option :value="$value">{{ $label }}</x-select.option>
                                            @endforeach
                                        @endif
                                    </x-select.index>
                                </x-form.field>
                            @elseif($field['type'] === 'file')
                                <x-form.field :label="$field['label'] ?? ''" x-bind:name="`{{ $name }}[${index}][{{ $field['name'] }}]`">
                                    <x-file-upload
                                        x-bind:id="`{{ $name }}_${index}_{{ $field['name'] }}`"
                                        x-bind:name="`{{ $name }}[${index}][{{ $field['name'] }}]`"
                                        :accept="$field['accept'] ?? ''"
                                        :multiple="$field['multiple'] ?? false"
                                    >
                                        {{ $field['placeholder'] ?? 'Upload files' }}
                                    </x-file-upload>
                                </x-form.field>
                            @endif
                        </div>
                    @endforeach
                </div>
                
                <button 
                    type="button" 
                    @click="remove(index)"
                    class="inline-flex items-center p-1 border border-transparent rounded-full shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                >
                    <x-icons name="x" class="h-4 w-4" />
                </button>
            </div>
        </template>
    </div>

    <button 
        type="button" 
        @click="add()"
        class="mt-2 inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md shadow-sm  bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
    >
        <x-icons name="plus" class="h-4 w-4 mr-1" />
        Add Item
    </button>
</div>