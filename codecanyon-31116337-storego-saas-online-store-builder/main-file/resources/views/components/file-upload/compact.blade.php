@props([
    'name' => 'file',
    'accept' => '',
    'multiple' => false,
    'class' => '',
])

<div
    @click.stop
    x-data="{ 
        dragging: false,
        files: [],
        filenames: [],
        
        handleDrop(e) {
            this.dragging = false;
            this.addFiles(e.dataTransfer.files);
        },
        
        handleChange(e) {
            this.addFiles(e.target.files);
        },
        
        addFiles(fileList) {
            this.files = [];
            this.filenames = [];
            
            if (!fileList.length) return;
            
            for (let i = 0; i < fileList.length; i++) {
                this.files.push(fileList[i]);
                this.filenames.push(fileList[i].name);
            }
            
            // Create a new FileList for the hidden input
            const dataTransfer = new DataTransfer();
            for (let i = 0; i < this.files.length; i++) {
                dataTransfer.items.add(this.files[i]);
            }
            this.$refs.fileInput.files = dataTransfer.files;
            
            this.$dispatch('files-selected', { files: this.files });
        },
        
        removeFile(index) {
            this.files.splice(index, 1);
            this.filenames.splice(index, 1);
            
            // Reset the inputs if all files are removed
            if (this.files.length === 0) {
                this.$refs.input.value = '';
                this.$refs.fileInput.value = '';
            } else {
                // Update the hidden file input
                const dataTransfer = new DataTransfer();
                for (let i = 0; i < this.files.length; i++) {
                    dataTransfer.items.add(this.files[i]);
                }
                this.$refs.fileInput.files = dataTransfer.files;
            }
            
            this.$dispatch('files-selected', { files: this.files });
        }
    }"
    @dragover.prevent="dragging = true"
    @dragleave.prevent="dragging = false"
    @drop.prevent="handleDrop($event)"
    {{ $attributes->merge(['class' => 'relative ' . $class]) }}
>
@php
    $uid = \Illuminate\Support\Str::random(8);
@endphp
    <label 
        for="{{ $name }}_input_{{ $uid }}"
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
            id="{{ $name }}_input_{{ $uid }}" 
            type="file" 
            accept="{{ $accept }}"
            {{ $multiple ? 'multiple' : '' }}
            class="hidden"
            x-ref="input"
            @change="handleChange($event)"
        />
    </label>
    
    <!-- Hidden input for form submission -->
    <template x-if="!{{ $multiple ? 'true' : 'false' }}">
        <input type="hidden" name="{{ $name }}" :value="files.length > 0 ? files[0].name : ''" />
    </template>
    
    <!-- Actual file input for form submission -->
    <input type="file" name="{{ $name }}" accept="{{ $accept }}" {{ $multiple ? 'multiple' : '' }} style="display: none;" x-ref="fileInput" />
    
    <template x-if="filenames.length > 0">
        <div class="mt-2 space-y-1">
            <template x-for="(filename, index) in filenames" :key="index">
                <div class="flex items-center justify-between p-1.5 bg-muted rounded-md text-xs">
                    <span class="truncate max-w-[180px]" x-text="filename"></span>
                    <button 
                        type="button" 
                        @click="removeFile(index)"
                        class="p-0.5 rounded-full hover:bg-accent"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        <span class="sr-only">Remove file</span>
                    </button>
                </div>
            </template>
        </div>
    </template>
    
    <!-- For multiple files, create hidden inputs dynamically -->
    <template x-if="{{ $multiple ? 'true' : 'false' }}">
        <div style="display: none;">
            <template x-for="(file, index) in files" :key="index">
                <input type="hidden" :name="`{{ $name }}[${index}]`" :value="file.name" />
            </template>
        </div>
    </template>
</div>