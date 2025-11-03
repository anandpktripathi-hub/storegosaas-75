@props([
    'name' => 'file',
    'accept' => '',
    'multiple' => false,
    'class' => '',
])

<div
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
            
            this.$dispatch('files-selected', { files: this.files });
        },
        
        removeFile(index) {
            this.files.splice(index, 1);
            this.filenames.splice(index, 1);
            
            // Reset the input if all files are removed
            if (this.files.length === 0) {
                this.$refs.input.value = '';
            }
            
            this.$dispatch('files-selected', { files: this.files });
        }
    }"
    @dragover.prevent="dragging = true"
    @dragleave.prevent="dragging = false"
    @drop.prevent="handleDrop($event)"
    {{ $attributes->merge(['class' => 'relative ' . $class]) }}
>
    <label 
        for="{{ $name }}_input"
        :class="{ 'border-primary ring-2 ring-primary/20': dragging }"
        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer border-muted-foreground/25 hover:bg-muted/50"
    >
        <div class="flex flex-col items-center justify-center pt-5 pb-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 mb-3 text-muted-foreground">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            <p class="mb-2 text-sm text-muted-foreground">
                <span class="font-semibold">Click to upload</span> or drag and drop
            </p>
            <p class="text-xs text-muted-foreground/70">
                {{ $slot }}
            </p>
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
    
    <!-- Hidden input for form submission -->
    <template x-if="!{{ $multiple ? 'true' : 'false' }}">
        <input type="hidden" name="{{ $name }}" :value="files.length > 0 ? files[0].name : ''" />
    </template>
    
    <template x-if="filenames.length > 0">
        <div class="mt-2 space-y-2">
            <template x-for="(filename, index) in filenames" :key="index">
                <div class="flex items-center justify-between p-2 bg-muted rounded-md">
                    <span class="text-sm truncate" x-text="filename"></span>
                    <button 
                        type="button" 
                        @click="removeFile(index)"
                        class="p-1 rounded-full hover:bg-accent"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4">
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