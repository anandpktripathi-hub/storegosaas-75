@props([
    'name',
    'label' => null,
    'items' => [],
    'fields' => [],
])

<div
    x-data="repeaterComponent({{ json_encode($items) }}, '{{ $name }}')"
    x-init="updateSavedLogo()"
    x-ref="componentRoot"
>
    @if($label)
        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
    @endif

    <div class="space-y-4">
        <template x-for="(item, index) in items" :key="item._id">
            <div class="p-4 border rounded-md bg-gray-50" :data-index="index">
                <div class="grid grid-cols-1 md:grid-cols-{{ count($fields) }} gap-4">
                    @foreach($fields as $field)
                        <div
                            x-data="{
                                previewUrl: null,
                                inputId: '{{ $name }}_' + item._id + '_{{ $field['name'] }}',
                                init() {
                                    if (item['{{ $field['name'] }}']) {
                                        this.previewUrl = '{{ $field['preview_base'] ?? '' }}/' + item['{{ $field['name'] }}'];
                                    }
                                }
                            }"
                            x-init="init()"
                        >
                            @if($field['type'] === 'file')
                                <label class="block text-sm font-medium mb-1">{{ $field['label'] ?? '' }}</label>
                                <div class="flex flex-wrap items-center gap-4">
                                    <div class="w-20 h-20 flex items-center justify-center border rounded overflow-hidden bg-gray-100">
                                        <template x-if="previewUrl">
                                            <a :href="previewUrl" target="_blank">
                                                <img :src="previewUrl" alt="preview" class="object-contain h-full w-full p-1" />
                                            </a>
                                        </template>
                                        <template x-if="!previewUrl">
                                            <span class="text-xs text-gray-400">{{ __('No image') }}</span>
                                        </template>
                                    </div>

                                    <div class="flex-1 space-y-2">
                                        <input
                                            type="file"
                                            class="hidden"
                                            :id="inputId"
                                            :name="`{{ $name }}[${index}][{{ $field['name'] }}]`"
                                            accept="{{ $field['accept'] ?? '' }}"
                                            @change="
                                                const f = $event.target.files[0];
                                                if (f) {
                                                    previewUrl = URL.createObjectURL(f);
                                                    item['{{ $field['name'] }}'] = null;
                                                    $nextTick(() => updateSavedLogo());
                                                }
                                            "
                                        />
                                        <x-button.index
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            x-on:click="document.getElementById(inputId).click()"
                                        >
                                            {{ __('Choose File') }}
                                        </x-button.index>

                                        <div class="flex gap-2 mt-1">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a
                                                        :href="'{{ $field['preview_base'] ?? '' }}/' + item['{{ $field['name'] }}']"
                                                        download
                                                        x-show="item['{{ $field['name'] }}']"
                                                    >
                                                        <x-button.index
                                                            type="button"
                                                            variant="outline"
                                                            size="icon"
                                                        >
                                                            <x-icons name="download" class="w-4 h-4" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>{{ __('Download') }}</x-tooltip.content>
                                            </x-tooltip.index>

                                            <x-dialog>
                                                <x-dialog.trigger>
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <x-button.index type="button" variant="destructive" size="icon">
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
                                                        {{ __('Are you sure you want to delete this item? This action cannot be undone.') }}
                                                    </div>
                                                    <x-dialog.footer>
                                                        <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                        <x-button.index type="button" variant="destructive" @click="remove(Number($el.closest('[data-index]').dataset.index)); open = false">{{ __('Yes, Delete') }}</x-button.index>
                                                    </x-dialog.footer>
                                                </x-dialog.content>
                                            </x-dialog>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>
        </template>
    </div>

    <x-button.index
        type="button"
        class="mt-4"
        size="sm"
        @click="add()"
    >
        <x-icons name="plus" class="h-4 w-4 mr-1" />
        {{ __('Add Item') }}
    </x-button.index>

    <!-- Hidden Inputs -->
    <input
        type="hidden"
        id="savedLogoInput_{{ $name }}"
        name="{{ $name }}_savedlogo"
        x-ref="savedLogo"
        x-init="$watch('items', () => updateSavedLogo())"
    />

    <input
        type="hidden"
        id="deletedImagesInput_{{ $name }}"
        name="{{ $name }}_deleted_images"
        x-ref="deletedImages"
/>
</div>

<!-- Alpine Script -->
<script>
    function repeaterComponent(initialItems = [], fieldName = '') {
        return {
            items: initialItems.map(item => ({
                ...item,
                _id: crypto.randomUUID?.() || Math.random().toString(36).substr(2, 9)
            })),
            deletedImages: [],
            fieldName,

            add() {
                this.items.push({
                    _id: crypto.randomUUID?.() || Math.random().toString(36).substr(2, 9)
                });
                this.updateSavedLogo();
            },

            remove(index) {
                const removed = this.items.splice(index, 1)[0];
                if (removed && removed.home_logo) {
                    this.deletedImages.push(removed.home_logo);
                    this.updateDeletedInput();
                }
                this.updateSavedLogo();
            },

            updateSavedLogo() {
                if (this.$refs.savedLogo) {
                    this.$refs.savedLogo.value = this.items
                        .map(i => i.home_logo)
                        .filter(Boolean)
                        .join(',');
                }
            },

            updateDeletedInput() {
                if (this.$refs.deletedImages) {
                    this.$refs.deletedImages.value = this.deletedImages.join(',');
                }
            }
        };
    }
</script>
