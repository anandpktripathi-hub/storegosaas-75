@extends('layouts-1.admin')

@php
    $pageTitle = __('Store Theme Setting');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Themes'), 'url' => 'themes', 'active' => false],
        ['title' => __('Store Theme Setting'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    <div class="flex items-center space-x-2">
        <div class="relative inline-block w-40">
            <div class="relative">
                <select id="theme-selector" class="appearance-none flex w-full rounded-md border border-input bg-background ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 h-10 px-3 py-2 text-sm">
                    @for ($i = 1; $i <= 10; $i++)
                        <option value="theme{{ $i }}" {{ $theme == 'theme'.$i ? 'selected' : '' }}>{{ __('Theme') }} {{ $i }}</option>
                    @endfor
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <label for="theme-selector" class="absolute -top-2 left-2 -mt-px inline-block px-1 bg-white text-xs font-medium text-gray-900">
                {{ __('Select Theme') }}
            </label>
        </div>
        
        <x-button.index id="save-theme" variant="default" class="rounded-md">
            <x-icons name="save" class="h-4 w-4 mr-1" />
            {{ __('Save Changes') }}
        </x-button.index>
    </div>
@endsection

@section('content')
<div class="container">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div id="theme-loading" class="flex justify-center items-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
        </div>
        
        <div id="theme-content" class="hidden">
            {{-- <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Theme Editor</h3>
                        <div class="mt-1 text-sm text-blue-700">
                            <p>Edit your theme content below. Toggle sections on/off and update content as needed. Click "Save Changes" when finished.</p>
                        </div>
                    </div>
                </div>
            </div> --}}
            
            <div class="mb-4 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <button id="expand-all" class="px-4 py-2 text-xs font-medium rounded-md border w-fit whitespace-nowrap shrink-0 gap-1 transition-[color,box-shadow] overflow-hidden border-transparent bg-primary text-primary-foreground hover:bg-primary/90">
                        {{ __('Expand All') }}
                    </button>
                    <button id="collapse-all" class="px-4 py-2 text-xs font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                        {{ __('Collapse All') }}
                    </button>
                </div>
                <div class="text-sm text-gray-500">
                    <span id="sections-count">0</span> {{ __('sections found') }}
                </div>
            </div>
            
            <div id="theme-sections" class="space-y-6">
                <!-- Theme sections will be dynamically generated here -->
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end">
                <x-button.index id="save-theme-bottom" variant="default" class="rounded-md">
                    <x-icons name="save" class="h-4 w-4 mr-1" />
                    {{ __('Save Changes') }}
                </x-button.index>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-page')
<script>
    const imgdisplayBaseUrl = @json(\App\Models\Utility::get_file('uploads/'));
    const storeSlug = @json($store->slug);
    const routes = {
        loadTheme: @json(route('store.themedata', ['slug' => $store->slug, 'theme' => '__THEME__'])),
        saveTheme: @json(route('store.storeeditproducts', ['slug' => $store->slug, 'theme' => '__THEME__']))
    };

    document.addEventListener('DOMContentLoaded', function() {
        const themeSelector = document.getElementById('theme-selector');
        const saveButton = document.getElementById('save-theme');
        const themeLoading = document.getElementById('theme-loading');
        const themeContent = document.getElementById('theme-content');
        const themeSections = document.getElementById('theme-sections');
        
        let currentThemeData = [];
        
        // Load theme data when page loads or theme changes
        function loadTheme(theme) {
            themeLoading.classList.remove('hidden');
            themeContent.classList.add('hidden');

            const url = routes.loadTheme.replace('__THEME__', theme);
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }
                    
                    currentThemeData = data.data;
                    renderThemeForm(currentThemeData);
                    
                    themeLoading.classList.add('hidden');
                    themeContent.classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error loading theme:', error);
                    alert('Failed to load theme data');
                });
        }
        
        // Render form based on theme data
        function renderThemeForm(data) {
            themeSections.innerHTML = '';
            
            data.forEach((section, sectionIndex) => {
                const sectionElement = document.createElement('div');
                sectionElement.className = 'border border-gray-200 rounded-lg p-6 mb-6 bg-white shadow-sm hover:shadow-md transition-shadow';
                
                // Add section slug as data attribute for reference
                sectionElement.dataset.section = section.section_slug;
                
                // Section header with collapsible functionality
                const sectionHeader = document.createElement('div');
                sectionHeader.className = 'flex items-center justify-between mb-4 pb-2 border-b cursor-pointer';
                
                const titleContainer = document.createElement('div');
                titleContainer.className = 'flex items-center';
                
                // Add icon for section
                const sectionIcon = document.createElement('span');
                sectionIcon.className = 'text-primary-500 flex-shrink-0 mr-2';
                sectionIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>';
                
                const sectionTitle = document.createElement('h3');
                sectionTitle.className = 'text-lg font-medium text-gray-900';
                
                // Format section name to look better (e.g., "Home-Header" to "Home Header")
                const formattedTitle = section.section_name.replace(/-/g, ' ');
                sectionTitle.textContent = formattedTitle;
                
                // Add collapse/expand indicator
                const collapseIcon = document.createElement('span');
                collapseIcon.className = 'ml-2 text-gray-500 transition-transform';
                collapseIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>';
                
                titleContainer.appendChild(sectionIcon);
                titleContainer.appendChild(sectionTitle);
                titleContainer.appendChild(collapseIcon);
                
                const sectionToggle = document.createElement('div');
                sectionToggle.className = 'flex items-center';
                
                // Create switch component using the shadcn switch component structure
                const switchContainer = document.createElement('div');
                switchContainer.className = 'flex items-center space-x-3';
                
                const toggleLabel = document.createElement('span');
                toggleLabel.className = 'text-sm font-medium text-gray-700';
                toggleLabel.textContent = 'Enable';
                
                // Create the switch button
                const switchButton = document.createElement('button');
                switchButton.type = 'button';
                switchButton.role = 'switch';
                switchButton.className = 'peer inline-flex h-[1.15rem] w-8 shrink-0 items-center rounded-full border border-transparent shadow-xs transition-all outline-none focus-visible:ring-[3px]';
                switchButton.dataset.state = section.section_enable === 'on' ? 'checked' : 'unchecked';
                switchButton.ariaChecked = section.section_enable === 'on' ? 'true' : 'false';
                
                // Style the button based on state
                if (section.section_enable === 'on') {
                    switchButton.classList.add('bg-primary');
                } else {
                    switchButton.classList.add('bg-input');
                }
                
                // Create the switch thumb
                const switchThumb = document.createElement('span');
                switchThumb.className = 'bg-background pointer-events-none block size-4 rounded-full ring-0 transition-transform';
                switchThumb.dataset.state = section.section_enable === 'on' ? 'checked' : 'unchecked';
                
                // Position the thumb based on state
                if (section.section_enable === 'on') {
                    switchThumb.classList.add('translate-x-[calc(100%-2px)]');
                } else {
                    switchThumb.classList.add('translate-x-0');
                }
                
                // Create hidden input to store value
                const toggleInput = document.createElement('input');
                toggleInput.type = 'hidden';
                toggleInput.value = section.section_enable;
                
                // Add event listener to update data
                switchButton.addEventListener('click', function() {
                    const isChecked = this.getAttribute('aria-checked') === 'true';
                    const newState = !isChecked;
                    
                    // Update the data
                    currentThemeData[sectionIndex].section_enable = newState ? 'on' : 'off';
                    
                    // Update the button state
                    this.setAttribute('aria-checked', newState ? 'true' : 'false');
                    this.dataset.state = newState ? 'checked' : 'unchecked';
                    
                    // Update the button styling
                    if (newState) {
                        this.classList.add('bg-primary');
                        this.classList.remove('bg-input');
                    } else {
                        this.classList.remove('bg-primary');
                        this.classList.add('bg-input');
                    }
                    
                    // Update the thumb state and position
                    switchThumb.dataset.state = newState ? 'checked' : 'unchecked';
                    if (newState) {
                        switchThumb.classList.add('translate-x-[calc(100%-2px)]');
                        switchThumb.classList.remove('translate-x-0');
                    } else {
                        switchThumb.classList.remove('translate-x-[calc(100%-2px)]');
                        switchThumb.classList.add('translate-x-0');
                    }
                    
                    // Update the hidden input value
                    toggleInput.value = newState ? 'on' : 'off';
                });
                
                switchButton.appendChild(switchThumb);
                switchButton.appendChild(toggleInput);
                
                // Add elements to the DOM
                switchContainer.appendChild(toggleLabel);
                switchContainer.appendChild(switchButton);
                sectionToggle.appendChild(switchContainer);
                
                sectionHeader.appendChild(titleContainer);
                sectionHeader.appendChild(sectionToggle);
                sectionElement.appendChild(sectionHeader);
                
                // Section content with collapsible functionality
                const sectionContent = document.createElement('div');
                sectionContent.className = 'space-y-4';
                
                // Add collapsible functionality
                let isCollapsed = false;
                
                // Create a clickable area specifically for the title to make it more obvious
                const titleClickArea = document.createElement('div');
                titleClickArea.className = 'flex items-center cursor-pointer';
                
                // Clone the icon with proper spacing
                const iconClone = sectionIcon.cloneNode(true);
                iconClone.className = 'text-primary-500 flex-shrink-0 mr-2';
                
                titleClickArea.appendChild(iconClone);
                titleClickArea.appendChild(sectionTitle.cloneNode(true));
                titleClickArea.appendChild(collapseIcon);
                
                // Replace the original elements with our clickable container
                titleContainer.innerHTML = '';
                titleContainer.appendChild(titleClickArea);
                
                // Add click handler to the title area
                titleClickArea.addEventListener('click', function() {
                    isCollapsed = !isCollapsed;
                    
                    if (isCollapsed) {
                        sectionContent.style.display = 'none';
                        collapseIcon.style.transform = 'rotate(-90deg)';
                    } else {
                        sectionContent.style.display = 'block';
                        collapseIcon.style.transform = 'rotate(0)';
                    }
                });
                
                // Keep the header click handler for backward compatibility
                sectionHeader.addEventListener('click', function(e) {
                    // Don't collapse if clicking on the toggle switch or if clicking on the title area (which has its own handler)
                    if (e.target === switchButton || switchButton.contains(e.target) || 
                        e.target === toggleLabel || toggleLabel.contains(e.target) ||
                        titleClickArea.contains(e.target)) {
                        return;
                    }
                    
                    // Trigger the title click handler
                    titleClickArea.click();
                });
                
                // Handle different array types
                if (section.array_type === 'inner-list') {
                    // Single set of fields
                    const innerList = section['inner-list'] || [];
                    innerList.forEach((field, fieldIndex) => {
                        const fieldElement = createFieldInput(field, sectionIndex, fieldIndex);
                        sectionContent.appendChild(fieldElement);
                    });
                } else if (section.array_type === 'multi-inner-list') {
                    // Multiple sets of fields
                    const loopNumber = parseInt(section.loop_number) || 1;
                    const innerList = section['inner-list'] || [];
                    
                    // Initialize field slug arrays with default values
                    innerList.forEach((field) => {
                        const fieldSlug = field.field_slug;
                        if (!currentThemeData[sectionIndex][fieldSlug]) {
                            currentThemeData[sectionIndex][fieldSlug] = [];
                        }
                        // Fill array with default values for all loop iterations
                        for (let i = 0; i < loopNumber; i++) {
                            if (currentThemeData[sectionIndex][fieldSlug][i] === undefined) {
                                currentThemeData[sectionIndex][fieldSlug][i] = field.field_default_text;
                            }
                        }
                    });
                    
                    for (let i = 0; i < loopNumber; i++) {
                        const loopContainer = document.createElement('div');
                        loopContainer.className = 'border border-gray-100 rounded-md p-4 mb-4 bg-gray-50';
                        
                        const loopHeader = document.createElement('div');
                        loopHeader.className = 'flex items-center justify-between mb-3';
                        
                        const loopTitle = document.createElement('h4');
                        loopTitle.className = 'text-md font-medium text-gray-700';
                        loopTitle.textContent = `Item ${i + 1}`;
                        
                        loopHeader.appendChild(loopTitle);
                        loopContainer.appendChild(loopHeader);
                        
                        innerList.forEach((field, fieldIndex) => {
                            // Create a copy of field for this loop iteration
                            const loopField = {...field};
                            
                            // Use the value from the initialized array
                            const fieldSlug = field.field_slug;
                            loopField.field_default_text = currentThemeData[sectionIndex][fieldSlug][i];
                            
                            const fieldElement = createFieldInput(loopField, sectionIndex, fieldIndex, i);
                            loopContainer.appendChild(fieldElement);
                        });
                        
                        sectionContent.appendChild(loopContainer);
                    }
                }
                
                sectionElement.appendChild(sectionContent);
                themeSections.appendChild(sectionElement);
            });
        }
        
        // Create input field based on field type
        function createFieldInput(field, sectionIndex, fieldIndex, loopIndex = null) {
            const fieldContainer = document.createElement('div');
            fieldContainer.className = 'mb-4';
            
            // Create label
            const labelContainer = document.createElement('div');
            labelContainer.className = 'mb-1';
            
            const label = document.createElement('label');
            label.className = 'block text-sm font-medium text-gray-700';
            label.textContent = field.field_name;
            
            labelContainer.appendChild(label);
            
            // Add help text as a small text below the label if available
            if (field.field_help_text) {
                const helpText = document.createElement('div');
                helpText.className = 'text-xs text-gray-500 mt-0.5';
                helpText.textContent = field.field_help_text;
                labelContainer.appendChild(helpText);
            }
            
            fieldContainer.appendChild(labelContainer);
            
            let input;
            
            switch (field.field_type) {
                case 'text':
                    // Create text input component using the shadcn component structure
                    const textInputWrapper = document.createElement('div');
                    textInputWrapper.className = 'mt-1 relative';
                    
                    input = document.createElement('input');
                    input.type = 'text';
                    input.className = 'flex w-full rounded-md border border-input bg-background ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 h-10 px-3 py-2 text-sm';
                    input.value = field.field_default_text || '';
                    
                    textInputWrapper.appendChild(input);
                    fieldContainer.appendChild(textInputWrapper);
                    break;
                    
                case 'text area':
                    // Create textarea component using the shadcn component structure
                    const textareaWrapper = document.createElement('div');
                    textareaWrapper.className = 'mt-1';
                    
                    input = document.createElement('textarea');
                    input.className = 'flex w-full rounded-md border border-input bg-background ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 px-3 py-2 text-sm';
                    input.rows = 3;
                    input.value = field.field_default_text || '';
                    
                    textareaWrapper.appendChild(input);
                    fieldContainer.appendChild(textareaWrapper);
                    break;
                    
                case 'checkbox':
                    // Create checkbox component using the shadcn switch component structure
                    const checkboxContainer = document.createElement('div');
                    checkboxContainer.className = 'flex items-center space-x-2 mt-1';
                    
                    // Create the switch button
                    const checkboxButton = document.createElement('button');
                    checkboxButton.type = 'button';
                    checkboxButton.role = 'switch';
                    checkboxButton.className = 'peer inline-flex h-[1.15rem] w-8 shrink-0 items-center rounded-full border border-transparent shadow-xs transition-all outline-none focus-visible:ring-[3px]';
                    checkboxButton.dataset.state = field.field_default_text === 'on' ? 'checked' : 'unchecked';
                    checkboxButton.ariaChecked = field.field_default_text === 'on' ? 'true' : 'false';
                    
                    // Style the button based on state
                    if (field.field_default_text === 'on') {
                        checkboxButton.classList.add('bg-primary');
                    } else {
                        checkboxButton.classList.add('bg-input');
                    }
                    
                    // Create the switch thumb
                    const checkboxThumb = document.createElement('span');
                    checkboxThumb.className = 'bg-background pointer-events-none block size-4 rounded-full ring-0 transition-transform';
                    checkboxThumb.dataset.state = field.field_default_text === 'on' ? 'checked' : 'unchecked';
                    
                    // Position the thumb based on state
                    if (field.field_default_text === 'on') {
                        checkboxThumb.classList.add('translate-x-[calc(100%-2px)]');
                    } else {
                        checkboxThumb.classList.add('translate-x-0');
                    }
                    
                    // Create hidden input to store value
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.value = field.field_default_text;
                    
                    const checkboxLabel = document.createElement('span');
                    checkboxLabel.className = 'ml-3 text-sm font-medium text-gray-700';
                    checkboxLabel.textContent = 'Enabled';
                    
                    // Add event listener to update data
                    checkboxButton.addEventListener('click', function() {
                        const isChecked = this.getAttribute('aria-checked') === 'true';
                        const newState = !isChecked;
                        const value = newState ? 'on' : 'off';
                        
                        // Update the data
                        if (loopIndex !== null) {
                            const fieldSlug = field.field_slug;
                            if (!currentThemeData[sectionIndex][fieldSlug]) {
                                currentThemeData[sectionIndex][fieldSlug] = [];
                            }
                            currentThemeData[sectionIndex][fieldSlug][loopIndex] = value;
                        } else {
                            currentThemeData[sectionIndex]['inner-list'][fieldIndex].field_default_text = value;
                        }
                        
                        // Update the button state
                        this.setAttribute('aria-checked', newState ? 'true' : 'false');
                        this.dataset.state = newState ? 'checked' : 'unchecked';
                        
                        // Update the button styling
                        if (newState) {
                            this.classList.add('bg-primary');
                            this.classList.remove('bg-input');
                        } else {
                            this.classList.remove('bg-primary');
                            this.classList.add('bg-input');
                        }
                        
                        // Update the thumb state and position
                        checkboxThumb.dataset.state = newState ? 'checked' : 'unchecked';
                        if (newState) {
                            checkboxThumb.classList.add('translate-x-[calc(100%-2px)]');
                            checkboxThumb.classList.remove('translate-x-0');
                        } else {
                            checkboxThumb.classList.remove('translate-x-[calc(100%-2px)]');
                            checkboxThumb.classList.add('translate-x-0');
                        }
                        
                        // Update the hidden input value
                        input.value = value;
                    });
                    
                    checkboxButton.appendChild(checkboxThumb);
                    checkboxButton.appendChild(input);
                    
                    checkboxContainer.appendChild(checkboxButton);
                    checkboxContainer.appendChild(checkboxLabel);
                    fieldContainer.appendChild(checkboxContainer);
                    break;
                    
                case 'photo upload':
                case 'multi file upload':
                    // Create file input component with improved UI
                    const fileWrapper = document.createElement('div');
                    fileWrapper.className = 'mt-1';
                    
                    // Create file upload container
                    const fileUploadContainer = document.createElement('div');
                    fileUploadContainer.className = 'relative';
                    
                    // Create the file input group
                    const fileInputGroup = document.createElement('div');
                    fileInputGroup.className = 'flex rounded-md';
                    
                    // Create text input for file path
                    input = document.createElement('input');
                    input.type = 'text';
                    input.className = 'flex-1 rounded-l-md border border-input bg-background ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 h-10 px-3 py-2 text-sm';
                    
                    // For multi file upload, show image paths instead of __PENDING_UPLOAD__
                    if (field.field_type === 'multi file upload' && field.image_path && Array.isArray(field.image_path)) {
                        input.value = field.image_path.map(path => path.split('/').pop()).join(', ');
                    } else {
                        input.value = field.field_default_text || '';
                    }
                    
                    input.placeholder = 'Enter file path or URL';
                    
                    // Create browse button
                    const browseButton = document.createElement('button');
                    browseButton.type = 'button';
                    browseButton.className = 'inline-flex items-center justify-center whitespace-nowrap rounded-r-md border border-l-0 border-input bg-accent px-4 h-10 text-sm font-medium ring-offset-background transition-colors hover:bg-accent/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2';
                    
                    // Add icon to button
                    const buttonIcon = document.createElement('span');
                    buttonIcon.className = 'mr-1';
                    buttonIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>';
                    
                    const buttonText = document.createElement('span');
                    buttonText.textContent = 'Browse';
                    
                    browseButton.appendChild(buttonIcon);
                    browseButton.appendChild(buttonText);
                    
                    // Create hidden file input
                    const hiddenFileInput = document.createElement('input');
                    hiddenFileInput.type = 'file';
                    hiddenFileInput.style.display = 'none';
                    hiddenFileInput.accept = field.field_type === 'photo upload' ? 'image/*' : '';
                    hiddenFileInput.multiple = field.field_type === 'multi file upload';
                    
                    // Add event listener to browse button
                    browseButton.addEventListener('click', function() {
                        hiddenFileInput.click();
                    });
                    
                    // Add event listener to hidden file input
                    hiddenFileInput.addEventListener('change', function(e) {
                        if (e.target.files && e.target.files.length > 0) {
                            // Remove existing previews
                            const existingPreviews = fileWrapper.querySelectorAll('.image-preview');
                            existingPreviews.forEach(preview => preview.remove());
                            
                            // Store field path for backend processing
                            hiddenFileInput.dataset.fieldPath = `${sectionIndex}.${fieldIndex}${loopIndex !== null ? `.${loopIndex}` : ''}`;
                            
                            // Handle multiple files for multi file upload
                            if (field.field_type === 'multi file upload') {
                                const fileNames = [];
                                const previewContainer = document.createElement('div');
                                previewContainer.className = 'mt-2 grid grid-cols-3 gap-2';
                                
                                // Process each file
                                Array.from(e.target.files).forEach(file => {
                                    fileNames.push(file.name);
                                    
                                    // Create preview for images
                                    if (file.name.endsWith('.png') || file.name.endsWith('.jpg') || 
                                        file.name.endsWith('.jpeg') || file.name.endsWith('.gif')) {
                                        
                                        const reader = new FileReader();
                                        reader.onload = function(e) {
                                            const imageWrapper = document.createElement('div');
                                            imageWrapper.className = 'image-preview relative';
                                            
                                            const previewImage = document.createElement('img');
                                            previewImage.className = 'h-20 w-full rounded border border-gray-200 bg-muted object-cover';
                                            previewImage.src = e.target.result;
                                            previewImage.alt = file.name;
                                            
                                            const fileName = document.createElement('div');
                                            fileName.className = 'text-xs truncate mt-1 text-gray-600';
                                            fileName.title = file.name;
                                            fileName.textContent = file.name.length > 15 ? file.name.substring(0, 12) + '...' : file.name;
                                            
                                            imageWrapper.appendChild(previewImage);
                                            imageWrapper.appendChild(fileName);
                                            previewContainer.appendChild(imageWrapper);
                                        };
                                        reader.readAsDataURL(file);
                                    }
                                });
                                
                                // Update input value with comma-separated file names
                                input.value = fileNames.join(', ');
                                
                                // Mark as pending upload
                                if (loopIndex !== null) {
                                    const fieldSlug = field.field_slug;
                                    if (!currentThemeData[sectionIndex][fieldSlug]) {
                                        currentThemeData[sectionIndex][fieldSlug] = [];
                                    }
                                    currentThemeData[sectionIndex][fieldSlug][loopIndex] = '__PENDING_UPLOAD__';
                                } else {
                                    currentThemeData[sectionIndex]['inner-list'][fieldIndex].field_default_text = '__PENDING_UPLOAD__';
                                }
                                
                                fileWrapper.appendChild(previewContainer);
                            } else {
                                // Single file upload (photo upload)
                                const file = e.target.files[0];
                                input.value = file.name;
                                
                                // Mark as pending upload
                                if (loopIndex !== null) {
                                    const fieldSlug = field.field_slug;
                                    if (!currentThemeData[sectionIndex][fieldSlug]) {
                                        currentThemeData[sectionIndex][fieldSlug] = [];
                                    }
                                    currentThemeData[sectionIndex][fieldSlug][loopIndex] = '__PENDING_UPLOAD__';
                                } else {
                                    currentThemeData[sectionIndex]['inner-list'][fieldIndex].field_default_text = '__PENDING_UPLOAD__';
                                }
                                
                                // Update preview if it's an image
                                if ((file.name.endsWith('.png') || file.name.endsWith('.jpg') || 
                                     file.name.endsWith('.jpeg') || file.name.endsWith('.gif'))) {
                                    
                                    // Create new preview
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        const previewContainer = document.createElement('div');
                                        previewContainer.className = 'mt-2 image-preview';
                                        
                                        const previewImage = document.createElement('img');
                                        previewImage.className = 'h-24 w-auto rounded border border-gray-200 bg-muted object-cover';
                                        previewImage.src = e.target.result;
                                        previewImage.alt = field.field_name;
                                        
                                        previewContainer.appendChild(previewImage);
                                        fileWrapper.appendChild(previewContainer);
                                    };
                                    reader.readAsDataURL(file);
                                }
                            }
                        }
                    });
                    
                    // Add event listener to text input for manual path entry
                    input.addEventListener('change', function() {
                        // Only update if not a pending upload
                        if (this.value !== '__PENDING_UPLOAD__') {
                            if (loopIndex !== null) {
                                const fieldSlug = field.field_slug;
                                if (!currentThemeData[sectionIndex][fieldSlug]) {
                                    currentThemeData[sectionIndex][fieldSlug] = [];
                                }
                                currentThemeData[sectionIndex][fieldSlug][loopIndex] = this.value;
                            } else {
                                currentThemeData[sectionIndex]['inner-list'][fieldIndex].field_default_text = this.value;
                            }
                        }
                    });
                    
                    // Assemble the file input group
                    fileInputGroup.appendChild(input);
                    fileInputGroup.appendChild(browseButton);
                    fileInputGroup.appendChild(hiddenFileInput);
                    fileUploadContainer.appendChild(fileInputGroup);
                    
                    // Add preview for existing files
                    if (field.field_type === 'photo upload' && field.field_default_text && 
                        (field.field_default_text.endsWith('.png') || field.field_default_text.endsWith('.jpg') || 
                         field.field_default_text.endsWith('.jpeg') || field.field_default_text.endsWith('.gif'))) {
                        
                        const previewContainer = document.createElement('div');
                        previewContainer.className = 'mt-2 image-preview';
                        
                        const previewImage = document.createElement('img');
                        previewImage.className = 'h-24 w-auto rounded border border-gray-200 bg-muted object-cover';
                        previewImage.src = imgdisplayBaseUrl + field.field_default_text;
                        previewImage.alt = field.field_name;
                        
                        previewContainer.appendChild(previewImage);
                        fileUploadContainer.appendChild(previewContainer);
                    } else if (field.field_type === 'multi file upload') {
                        // Handle multiple files preview for existing data - check image_path array first
                        let imagePaths = [];
                        
                        if (field.image_path && Array.isArray(field.image_path)) {
                            imagePaths = field.image_path;
                        } else if (field.field_default_text) {
                            imagePaths = field.field_default_text.split(',').map(name => name.trim());
                        }
                        
                        if (imagePaths.length > 0) {
                            const previewContainer = document.createElement('div');
                            previewContainer.className = 'mt-2 grid grid-cols-3 gap-2';
                            
                            imagePaths.forEach(imagePath => {
                                if (imagePath && (imagePath.endsWith('.png') || imagePath.endsWith('.jpg') || 
                                    imagePath.endsWith('.jpeg') || imagePath.endsWith('.gif'))) {
                                    
                                    const imageWrapper = document.createElement('div');
                                    imageWrapper.className = 'image-preview relative';
                                    
                                    const previewImage = document.createElement('img');
                                    previewImage.className = 'h-20 w-full rounded border border-gray-200 bg-muted object-cover';
                                    previewImage.src = imgdisplayBaseUrl + imagePath;
                                    previewImage.alt = imagePath;
                                    
                                    // Action buttons overlay
                                    const actionButtons = document.createElement('div');
                                    actionButtons.className = 'absolute top-1 right-1 flex space-x-1';
                                    
                                    // Download button
                                    const downloadBtn = document.createElement('button');
                                    downloadBtn.type = 'button';
                                    downloadBtn.className = 'bg-blue-500 hover:bg-blue-600 text-white p-1 rounded text-sm';
                                    downloadBtn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"/></svg>';
                                    downloadBtn.title = 'Download';
                                    downloadBtn.addEventListener('click', function() {
                                        const link = document.createElement('a');
                                        link.href = imgdisplayBaseUrl + imagePath;
                                        link.download = imagePath.split('/').pop();
                                        link.click();
                                    });
                                    
                                    // Delete button
                                    const deleteBtn = document.createElement('button');
                                    deleteBtn.type = 'button';
                                    deleteBtn.className = 'bg-red-500 hover:bg-red-600 text-white p-1 rounded text-sm deleteRecord';
                                    deleteBtn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>';
                                    deleteBtn.title = 'Delete';
                                    deleteBtn.dataset.name = imagePath;
                                    deleteBtn.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        const imagePath = this.dataset.name;
                                        const data = {
                                            'image': imagePath,
                                            'slug': storeSlug,
                                            'theme': themeSelector.value,
                                            '_token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                        };
                                        
                                        fetch('{{ route("theme.image.delete") }}', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': data._token
                                            },
                                            body: JSON.stringify(data)
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.status === 'success') {
                                                imageWrapper.remove();
                                                // Remove from field data
                                                const imageIndex = field.image_path.indexOf(imagePath);
                                                if (imageIndex > -1) {
                                                    field.image_path.splice(imageIndex, 1);
                                                    currentThemeData[sectionIndex]['inner-list'][fieldIndex].image_path = field.image_path;
                                                }
                                                show_toastr('Success', "{{ __('Image deleted successfully') }}", 'success');
                                            } else {
                                                show_toastr('Error', "{{ __('Failed to delete image') }}", 'error');
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            show_toastr('Error', "{{ __('Failed to delete image') }}", 'error');
                                        });
                                    });
                                    
                                    actionButtons.appendChild(downloadBtn);
                                    actionButtons.appendChild(deleteBtn);
                                    
                                    const fileNameDisplay = document.createElement('div');
                                    fileNameDisplay.className = 'text-xs truncate mt-1 text-gray-600';
                                    fileNameDisplay.title = imagePath;
                                    
                                    // Extract just the filename from the path
                                    const shortName = imagePath.split('/').pop();
                                    fileNameDisplay.textContent = shortName.length > 15 ? shortName.substring(0, 12) + '...' : shortName;
                                    
                                    imageWrapper.appendChild(previewImage);
                                    imageWrapper.appendChild(actionButtons);
                                    imageWrapper.appendChild(fileNameDisplay);
                                    previewContainer.appendChild(imageWrapper);
                                }
                            });
                            
                            if (previewContainer.children.length > 0) {
                                fileUploadContainer.appendChild(previewContainer);
                            }
                        }
                    }
                    
                    fileWrapper.appendChild(fileUploadContainer);
                    fieldContainer.appendChild(fileWrapper);
                    break;
                    
                default:
                    // Default text input component using shadcn style
                    const defaultInputWrapper = document.createElement('div');
                    defaultInputWrapper.className = 'mt-1 relative';
                    
                    input = document.createElement('input');
                    input.type = 'text';
                    input.className = 'flex w-full rounded-md border border-input bg-background ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 h-10 px-3 py-2 text-sm';
                    input.value = field.field_default_text || '';
                    
                    defaultInputWrapper.appendChild(input);
                    fieldContainer.appendChild(defaultInputWrapper);
            }
            
            // We've already appended all inputs to their containers
            
            // We're now showing help text as tooltips, so we don't need this block
            
            // Update data when input changes
            input.addEventListener('change', function() {
                let value;
                if (field.field_type === 'checkbox') {
                    value = this.checked ? 'on' : 'off';
                } else {
                    value = this.value;
                }
                
                // Update the data structure
                if (loopIndex !== null) {
                    // For multi-inner-list items - save in field slug array
                    const fieldSlug = field.field_slug;
                    if (!currentThemeData[sectionIndex][fieldSlug]) {
                        currentThemeData[sectionIndex][fieldSlug] = [];
                    }
                    currentThemeData[sectionIndex][fieldSlug][loopIndex] = value;
                } else {
                    // For inner-list items
                    currentThemeData[sectionIndex]['inner-list'][fieldIndex].field_default_text = value;
                }
            });
            
            return fieldContainer;
        }
        
        // Function to save theme data
        function saveThemeData() {
            const theme = themeSelector.value;
            
            // Show saving indicator
            const saveButtons = [saveButton, document.getElementById('save-theme-bottom')];
            saveButtons.forEach(btn => {
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Saving...';
                }
            });
            
            const saveUrl = routes.saveTheme.replace('__THEME__', theme);
            
            // Create FormData for file uploads
            const formData = new FormData();
            formData.append('theme', theme);
            formData.append('data', JSON.stringify(currentThemeData));
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            // Add files to FormData
            const fileInputs = document.querySelectorAll('input[type="file"]');
            fileInputs.forEach((input) => {
                if (input.files && input.files.length > 0 && input.dataset.fieldPath) {
                    const fieldPath = input.dataset.fieldPath;
                    const pathParts = fieldPath.split('.');
                    const fieldName = `${pathParts[0]}_${pathParts[1]}`;
                    
                    if (input.multiple) {
                        // For multi-file upload, append each file with array notation
                        Array.from(input.files).forEach((file, index) => {
                            formData.append(`${fieldName}[${index}]`, file);
                        });
                    } else {
                        // For single file upload
                        formData.append(fieldName, input.files[0]);
                    }
                }
            });
            
            fetch(saveUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Reset buttons
                saveButtons.forEach(btn => {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg> Saved';
                        
                        // Reset button text after delay
                        setTimeout(() => {
                            if (btn === saveButton) {
                                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V6h5a2 2 0 012 2v7a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2h5v5.586l-1.293-1.293zM9 4a1 1 0 012 0v2H9V4z" /></svg> Save Changes';
                            } else {
                                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" /></svg> Save Changes';
                            }
                        }, 2000);
                    }
                });
                
                if (data.error) {
                    // Show error notification
                    show_toastr('Error', data.error, 'error');
                    return;
                }
                
                // Show success notification
                show_toastr('Success', data.message || "{{ __('Theme saved successfully') }}", 'success');
            })
            .catch(error => {
                console.error('Error saving theme:', error);
                
                // Reset buttons
                saveButtons.forEach(btn => {
                    if (btn) {
                        btn.disabled = false;
                        if (btn === saveButton) {
                            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor"><path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V6h5a2 2 0 012 2v7a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2h5v5.586l-1.293-1.293zM9 4a1 1 0 012 0v2H9V4z" /></svg> Save Changes';
                        } else {
                            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" /></svg> Save Changes';
                        }
                    }
                });
                
                // Show error notification
                show_toastr('Error', "{{ __('Failed to save theme data') }}", 'error');
            });
        }
        
        
        // Add event listeners to save buttons
        saveButton.addEventListener('click', saveThemeData);
        
        const saveBottomButton = document.getElementById('save-theme-bottom');
        if (saveBottomButton) {
            saveBottomButton.addEventListener('click', saveThemeData);
        }
        
        // Add expand/collapse all functionality
        const expandAllButton = document.getElementById('expand-all');
        const collapseAllButton = document.getElementById('collapse-all');
        const sectionsCountElement = document.getElementById('sections-count');
        
        if (expandAllButton) {
            expandAllButton.addEventListener('click', function() {
                const sectionContents = document.querySelectorAll('#theme-sections > div > div:last-child');
                const collapseIcons = document.querySelectorAll('#theme-sections .ml-2.text-gray-500');
                
                sectionContents.forEach(content => {
                    content.style.display = 'block';
                });
                
                collapseIcons.forEach(icon => {
                    icon.style.transform = 'rotate(0)';
                });
            });
        }
        
        if (collapseAllButton) {
            collapseAllButton.addEventListener('click', function() {
                const sectionContents = document.querySelectorAll('#theme-sections > div > div:last-child');
                const collapseIcons = document.querySelectorAll('#theme-sections .ml-2.text-gray-500');
                
                sectionContents.forEach(content => {
                    content.style.display = 'none';
                });
                
                collapseIcons.forEach(icon => {
                    icon.style.transform = 'rotate(-90deg)';
                });
            });
        }
        
        // Make sure themeSelector exists before adding event listener
        if (themeSelector) {
            // Load initial theme
            themeSelector.addEventListener('change', function() {
                loadTheme(this.value);
            });
            
            // Load default theme on page load
            loadTheme(themeSelector.value);
        } else {
            console.error('Theme selector not found');
            // Fallback to load theme1 if selector not found
            loadTheme('{{ $theme }}');
        }
        
        // Update sections count after rendering
        function updateSectionsCount() {
            if (sectionsCountElement) {
                const count = document.querySelectorAll('#theme-sections > div').length;
                sectionsCountElement.textContent = count;
            }
        }
        
        // Override the renderThemeForm function to update sections count
        const originalRenderThemeForm = renderThemeForm;
        renderThemeForm = function(data) {
            originalRenderThemeForm(data);
            updateSectionsCount();
        };
    });
</script>
@endpush
