@props([
    'name' => 'file',
    'accept' => '',
    'multiple' => false,
    'class' => '',
    'existingImages' => [],
])

<div
    @click.stop
    x-data="{ 
        dragging: false,
        files: [],
        filenames: [],
        previews: [],
        init() {
            // Show existing images in edit mode
            this.previews = [...@js($existingImages)];
            this.filenames = this.previews.map(url => url.split('/').pop());
        },
        handleDrop(e) {
            this.dragging = false;
            this.addFiles(e.dataTransfer.files);
        },
        
        handleChange(e) {
            this.addFiles(e.target.files);
        },

        addFiles(fileList) {
            if (!fileList.length) return;
            if (!{{ $multiple ? 'true' : 'false' }}) {
                this.files = [];
                this.filenames = [];
                this.previews = [];
            }

            for (let i = 0; i < fileList.length; i++) {
                const file = fileList[i];
                this.files.push(file);
                this.filenames.push(file.name);

                const reader = new FileReader();
                reader.onload = (e) => this.previews.push(e.target.result);
                reader.readAsDataURL(file);
            }

            const dataTransfer = new DataTransfer();
            this.files.forEach(file => dataTransfer.items.add(file));
            this.$refs.fileInput.files = dataTransfer.files;

            this.$dispatch('files-selected', { files: this.files });
        },

        removeFile(index) {
            // Remove from new files (if any)
            if (index < this.files.length) {
                this.files.splice(index, 1);
            }

            this.filenames.splice(index, 1);
            this.previews.splice(index, 1);

            const dataTransfer = new DataTransfer();
            this.files.forEach(file => dataTransfer.items.add(file));
            this.$refs.fileInput.files = dataTransfer.files;

            this.$dispatch('files-selected', { files: this.files });
        }
    }"
    x-init="$nextTick(() => init())"
    @dragover.prevent="dragging = true"
    @dragleave.prevent="dragging = false"
    @drop.prevent="handleDrop($event)"
    {{ $attributes->merge(['class' => 'relative ' . $class]) }}
>
    <label 
        for="{{ $name }}_input"
        :class="{ 'border-primary ring-2 ring-primary/20': dragging }"
        class="flex flex-col items-center justify-center w-full h-20 border-2 border-dashed rounded-lg cursor-pointer border-muted-foreground/25 hover:bg-muted/50"
    >
        <div class="flex items-center justify-center space-x-2 py-2 px-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-muted-foreground">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            <div class="text-left">
                <p class="text-sm font-medium">
                    <span class="text-primary">Upload</span> or drag
                </p>
                <p class="text-xs text-muted-foreground">
                    {{ $slot }}
                </p>
            </div>
        </div>
        <input 
            id="{{ $name }}_input" 
            type="file" 
            accept="{{ $accept }}"
            {{ $multiple ? 'multiple' : '' }}
            class="hidden"
            x-ref="input"
            @change="handleChange($event)"
        />
    </label>

    <!-- Hidden file input used to submit -->
    <input type="file" name="{{ $name }}" accept="{{ $accept }}" {{ $multiple ? 'multiple' : '' }} class="hidden" x-ref="fileInput" />

    <!-- Image preview section -->
    <template x-if="previews.length > 0">
        <div class="mt-2 space-y-2">
            <template x-for="(preview, index) in previews" :key="index">
                <div class="flex items-center gap-2 p-1.5 bg-muted rounded-md text-xs">
                    <img :src="preview" alt="Preview" class="w-12 h-12 object-cover rounded-md border" />
                    <div class="flex-1 truncate" x-text="filenames[index] || 'Image'"></div>
                    <button 
                        type="button" 
                        @click="removeFile(index)"
                        class="p-0.5 rounded-full hover:bg-accent"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        <span class="sr-only">Remove file</span>
                    </button>
                </div>
            </template>
        </div>
    </template>

    <!-- Hidden inputs for filenames (optional, not required unless you want to track names) -->
    <template x-if="{{ $multiple ? 'true' : 'false' }}">
        <div style="display: none;">
            <template x-for="(file, index) in files" :key="index">
                <input type="hidden" :name="`{{ $name }}[${index}]`" :value="file.name" />
            </template>
        </div>
    </template>
</div>