@csrf
@php
    $categories = $categories ?? collect();
    $selectedCategories = collect(old('category_ids', isset($service) ? $service->categories->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Service Name -->
    <div>
        <label for="name" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Service Name') }}</label>
        <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $service->name ?? '')" required autofocus />
        <x-input-error for="name" class="mt-2" />
    </div>

    <!-- Categories -->
    <div class="md:col-span-2">
        <label for="category_ids" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Categories') }}</label>
        <select
            name="category_ids[]"
            id="category_ids"
            multiple
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
            size="5"
        >
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(in_array($category->id, $selectedCategories, true))>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <p class="text-xs text-gray-500 mt-1">{{ __('Giữ Ctrl hoặc Cmd để chọn nhiều mục.') }}</p>
        <x-input-error for="category_ids" class="mt-2" />
    </div>

    <!-- Service Code -->
    <div>
        <label for="code" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Service Code') }}</label>
        <x-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code', $service->code ?? '')" required />
        <x-input-error for="code" class="mt-2" />
    </div>

    <!-- Unit Price -->
    <div>
        <label for="unit_price" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Unit Price') }}</label>
        <x-input id="unit_price" class="block mt-1 w-full" type="number" name="unit_price" step="0.01" :value="old('unit_price', $service->unit_price ?? 0)" required />
        <x-input-error for="unit_price" class="mt-2" />
    </div>

    <!-- Featured Image -->
    <div>
        <label for="featured_image" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Featured Image URL') }}</label>
        <x-input id="featured_image" class="block mt-1 w-full" type="text" name="featured_image" :value="old('featured_image', $service->featured_image ?? '')" />
        <x-input-error for="featured_image" class="mt-2" />
    </div>

    <!-- Operation Mode -->
    <div>
        <label for="operation_mode" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Operation Mode') }}</label>
        <select name="operation_mode" id="operation_mode" class="form-select block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            <option value="manual" @selected(old('operation_mode', $service->operation_mode ?? '') == 'manual')>{{ __('Manual') }}</option>
            <option value="automation" @selected(old('operation_mode', $service->operation_mode ?? '') == 'automation')>{{ __('Automation') }}</option>
        </select>
        <x-input-error for="operation_mode" class="mt-2" />
    </div>

    <!-- Status -->
    <div>
        <label for="status" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Status') }}</label>
        <select name="status" id="status" class="form-select block w-full mt-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            <option value="enable" @selected(old('status', $service->status ?? '') == 'enable')>{{ __('Enable') }}</option>
            <option value="disable" @selected(old('status', $service->status ?? 'disable') == 'disable')>{{ __('Disable') }}</option>
            <option value="maintenance" @selected(old('status', $service->status ?? '') == 'maintenance')>{{ __('Maintenance') }}</option>
        </select>
        <x-input-error for="status" class="mt-2" />
    </div>

    <!-- Description -->
    <div class="md:col-span-2">
        <label for="description" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Description') }}</label>
        <textarea id="description" name="description" rows="4" class="form-textarea mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('description', $service->description ?? '') }}</textarea>
        <x-input-error for="description" class="mt-2" />
    </div>

    <!-- Tags -->
    <div class="md:col-span-2">
        <label for="tags" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Tags (JSON)') }}</label>
        <textarea id="tags" name="tags" class="hidden">{{ old('tags', isset($service) ? json_encode($service->tags, JSON_PRETTY_PRINT) : '') }}</textarea>
        <input
            id="tags_display"
            type="text"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
            placeholder="{{ __('Add tags') }}"
        />
        <x-input-error for="tags" class="mt-2" />
    </div>

    <!-- Validation Config -->
    <div class="md:col-span-2">
        <label for="validation_config" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('Validation Config (JSON)') }}</label>
        <textarea id="validation_config" name="validation_config" rows="5" class="form-textarea hidden">{{ old('validation_config', isset($service) ? json_encode($service->validation_config, JSON_PRETTY_PRINT) : '') }}</textarea>
        <div id="validation_config_editor" class="mt-1 rounded-md border border-gray-300 shadow-sm focus-within:border-indigo-300 focus-within:ring focus-within:ring-indigo-200 focus-within:ring-opacity-50" style="min-height: 300px;"></div>
        <x-input-error for="validation_config" class="mt-2" />
    </div>

    <!-- API Config -->
    <div class="md:col-span-2">
        <label for="api_config" class="block text-xs uppercase tracking-wide text-[#A1A09A]">{{ __('API Config (JSON)') }}</label>
        <textarea id="api_config" name="api_config" rows="5" class="form-textarea hidden">{{ old('api_config', isset($service) ? json_encode($service->api_config, JSON_PRETTY_PRINT) : '') }}</textarea>
        <div id="api_config_editor" class="mt-1 rounded-md border border-gray-300 shadow-sm focus-within:border-indigo-300 focus-within:ring focus-within:ring-indigo-200 focus-within:ring-opacity-50" style="min-height: 300px;"></div>
        <x-input-error for="api_config" class="mt-2" />
    </div>
</div>

<div class="flex items-center justify-end mt-6">
    <a href="{{ route('admin.booster-services.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">{{ __('Cancel') }}</a>
    <x-button>
        {{ $buttonText ?? __('Save') }}
    </x-button>
</div>

@once
    @push('scripts')
        <script>
            (function loadJsonEditorCss() {
                if (document.getElementById('jsoneditor-stylesheet')) {
                    return;
                }
                const link = document.createElement('link');
                link.id = 'jsoneditor-stylesheet';
                link.rel = 'stylesheet';
                link.href = 'https://cdn.jsdelivr.net/npm/jsoneditor@latest/dist/jsoneditor.min.css';
                document.head.appendChild(link);
            })();
            (function injectJsonEditorDarkStyles() {
                if (document.getElementById('jsoneditor-dark-theme')) {
                    return;
                }
                const style = document.createElement('style');
                style.id = 'jsoneditor-dark-theme';
                style.textContent = `
                    .jsoneditor,
                    .jsoneditor-menu {
                        background-color: #111110;
                        color: #EDEDEC;
                        border-color: #2f2f2c;
                    }

                    .jsoneditor-menu button,
                    .jsoneditor-menu button:hover,
                    .jsoneditor-menu button:focus {
                        background-color: #1b1b1b;
                        color: #EDEDEC;
                        border-color: #2f2f2c;
                    }

                    .jsoneditor-menu button.jsoneditor-selected {
                        background-color: #FF4433;
                        color: #111110;
                        border-color: #FF4433;
                    }

                    .jsoneditor-menu button.jsoneditor-transform {
                        display: none;
                    }

                    .jsoneditor-outer,
                    .jsoneditor-tree,
                    .jsoneditor-code,
                    .jsoneditor-statusbar,
                    .jsoneditor-navigation-bar {
                        background-color: #161615;
                        color: #EDEDEC;
                    }

                    .jsoneditor-statusbar,
                    .jsoneditor-navigation-bar {
                        border-top: 1px solid #2f2f2c;
                    }

                    .ace-jsoneditor {
                        background-color: #161615;
                        color: #EDEDEC;
                    }

                    .ace-jsoneditor .ace_gutter {
                        background: #111110;
                        color: #A1A09A;
                        border-right: 1px solid #2f2f2c;
                    }

                    .ace-jsoneditor .ace_marker-layer .ace_active-line,
                    .ace-jsoneditor .ace_gutter-active-line {
                        background: rgba(255, 68, 51, 0.15);
                    }

                    .ace-jsoneditor .ace_cursor {
                        color: #FF4433;
                    }

                    .ace-jsoneditor .ace_print-margin {
                        background: #111110;
                    }

                    #api_config_editor .jsoneditor {
                        height: 400px;
                    }

                    #validation_config_editor .jsoneditor {
                        height: 400px;
                    }
                `;
                document.head.appendChild(style);
            })();
            (function loadTagifyCss() {
                if (document.getElementById('tagify-stylesheet')) {
                    return;
                }
                const link = document.createElement('link');
                link.id = 'tagify-stylesheet';
                link.rel = 'stylesheet';
                link.href = 'https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css';
                document.head.appendChild(link);
            })();
        </script>
        <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.23.1/src-min-noconflict/ace.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.23.1/src-min-noconflict/mode-json.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.23.1/src-min-noconflict/theme-twilight.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.23.1/src-min-noconflict/worker-json.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jsoneditor@latest/dist/jsoneditor.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.min.js"></script>
    @endpush
@endonce

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const configs = [
                { textareaId: 'api_config', containerId: 'api_config_editor' },
                { textareaId: 'validation_config', containerId: 'validation_config_editor' },
            ];

            const editors = [];

            if (typeof JSONEditor !== 'undefined') {
                configs.forEach(({ textareaId, containerId }) => {
                    const textarea = document.getElementById(textareaId);
                    const editorContainer = document.getElementById(containerId);

                    if (!textarea || !editorContainer || editorContainer.dataset.jsonEditorInitialized === 'true') {
                        return;
                    }

                    const editor = new JSONEditor(editorContainer, {
                        mode: 'code',
                        theme: 'ace/theme/twilight',
                        statusBar: true,
                        onChangeText(jsonString) {
                            textarea.value = jsonString;
                        }
                    });

                    const initialText = textarea.value.trim();

                    if (initialText.length > 0) {
                        try {
                            const normalized = JSON.stringify(JSON.parse(initialText), null, 2);
                            editor.setText(normalized);
                            textarea.value = normalized;
                        } catch (error) {
                            editor.setText(initialText);
                        }
                    }

                    editorContainer.dataset.jsonEditorInitialized = 'true';

                    editors.push({
                        textarea,
                        editor,
                        form: textarea.closest('form')
                    });
                });
            }

            if (editors.length > 0) {
                const forms = Array.from(new Set(editors.map(({ form }) => form).filter(Boolean)));

                forms.forEach((form) => {
                    form.addEventListener('submit', function () {
                        editors
                            .filter(({ form: editorForm }) => editorForm === form)
                            .forEach(({ textarea, editor }) => {
                                if (typeof editor.getText === 'function') {
                                    textarea.value = editor.getText();
                                }
                            });
                    }, { once: false });
                });
            }

            const tagsTextarea = document.getElementById('tags');
            const tagsInput = document.getElementById('tags_display');

            if (tagsTextarea && tagsInput && typeof Tagify !== 'undefined') {
                let initialTags = [];
                try {
                    const parsed = JSON.parse(tagsTextarea.value || '[]');
                    if (Array.isArray(parsed)) {
                        initialTags = parsed;
                    }
                } catch (error) {
                    initialTags = [];
                }

                const tagify = new Tagify(tagsInput, {
                    originalInputValueFormat(values) {
                        return JSON.stringify(values.map(({ value }) => value));
                    }
                });

                if (initialTags.length > 0) {
                    tagify.addTags(initialTags);
                }

                const syncTags = () => {
                    const values = tagify.value.map(({ value }) => value);
                    tagsTextarea.value = values.length > 0 ? JSON.stringify(values) : '[]';
                };

                syncTags();
                tagify.on('change', syncTags);

                const tagForm = tagsTextarea.closest('form');
                if (tagForm) {
                    tagForm.addEventListener('submit', syncTags, { once: false });
                }
            }
        });
    </script>
@endpush
