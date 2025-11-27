<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    @if (session()->has('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg animate-in fade-in slide-in-from-top-2 duration-300">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-green-500 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                </svg>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg animate-in fade-in slide-in-from-top-2 duration-300">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-red-500 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                </svg>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif
 
    @if($checkedTicket)
        <div class="space-y-6">
            <!-- Ticket Info Card -->
            <div class="bg-white border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                <!-- Header with Gradient -->
                <div class="bg-gradient-to-br from-purple-600 via-purple-500 to-indigo-600 px-6 py-6">
                    <button wire:click="backToForm" class="inline-flex items-center text-sm font-medium text-white/90 hover:text-white mb-4 transition group">
                        <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                        Kembali ke Form
                    </button>
                    
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-white mb-3">{{ $checkedTicket->title }}</h2>
                            <div class="flex flex-wrap items-center gap-4 text-sm text-purple-100">
                                <span class="flex items-center bg-white/20 backdrop-blur-sm px-3 py-1.5 rounded-lg">
                                    <i class="fas fa-ticket-alt mr-2"></i>
                                    #{{ $checkedTicket->ticket_uid }}
                                </span>
                                <span class="flex items-center bg-white/20 backdrop-blur-sm px-3 py-1.5 rounded-lg">
                                    <i class="fas fa-building mr-2"></i>
                                    {{ $checkedTicket->department->name }}
                                </span>
                                <span class="flex items-center bg-white/20 backdrop-blur-sm px-3 py-1.5 rounded-lg">
                                    <i class="fas fa-calendar mr-2"></i>
                                    {{ $checkedTicket->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-xl shadow-lg" 
                                style="background-color: {{ $checkedTicket->status->color }}; color: white;">
                                <i class="fas fa-circle text-xs mr-2 animate-pulse"></i>
                                {{ $checkedTicket->status->name }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Ticket Details -->
                <div class="p-6 bg-gradient-to-br from-gray-50 to-white">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <!-- Status Info -->
                        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-info-circle text-purple-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium">Status Tiket</p>
                                    <p class="text-sm font-bold text-gray-800">{{ $checkedTicket->status->name }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Department Info -->
                        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-building text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium">Departemen</p>
                                    <p class="text-sm font-bold text-gray-800">{{ $checkedTicket->department->name }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Date Info -->
                        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-clock text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium">Dibuat Pada</p>
                                    <p class="text-sm font-bold text-gray-800">{{ $checkedTicket->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Fields Display -->
                    @if($checkedTicket->custom_fields && count($checkedTicket->custom_fields) > 0)
                        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
                            <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-list-ul text-purple-600 mr-2"></i>
                                Detail Laporan
                            </h3>
                            <div class="space-y-3">
                                @foreach($checkedTicket->custom_fields as $key => $value)
                                    <div class="flex border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                        <div class="w-1/3">
                                            <p class="text-sm font-semibold text-gray-600">{{ ucfirst(str_replace('_', ' ', $key)) }}:</p>
                                        </div>
                                        <div class="w-2/3">
                                            <p class="text-sm text-gray-800">{{ is_array($value) ? implode(', ', $value) : $value }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Chat Section -->
            <div class="bg-white border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-4 border-b border-gray-700">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <i class="fas fa-comments mr-2"></i>
                        Percakapan & Balasan
                    </h3>
                    <p class="text-sm text-gray-300 mt-1">Komunikasi dengan tim IT support</p>
                </div>
                
                @livewire('creators-ticketing::public-ticket-chat', ['ticketId' => $checkedTicket->id], key('chat-'.$checkedTicket->id))
            </div>
        </div>
    @else
        <div class="mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">
                    <button 
                        wire:click="$set('showForm', true)"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-semibold text-sm transition {{ $showForm ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                    >
                        <svg class="w-5 h-5 inline-block mr-2 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        New Ticket
                    </button>
                    
                    <button 
                        wire:click="$set('showForm', false)"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-semibold text-sm transition {{ !$showForm ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}"
                    >
                        <svg class="w-5 h-5 inline-block mr-2 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Check Ticket Status
                    </button>
                </nav>
            </div>
        </div>

        @if($showForm)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200 px-6 py-5">
                    <h2 class="text-xl font-bold text-gray-900">Submit a Support Ticket</h2>
                    <p class="mt-1 text-sm text-gray-600">Fill out the form below and our team will respond as soon as possible.</p>
                </div>

                <form wire:submit.prevent="submit" class="p-6 space-y-6">
                    <div>
                        <label for="department_id" class="block text-sm font-semibold text-gray-900 mb-2">
                            Select Department <span class="text-red-500">*</span>
                        </label>
                        <select 
                            wire:model.live="department_id" 
                            id="department_id" 
                            class="block w-full px-4 py-3 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition"
                        >
                            <option value="">Choose a department...</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id') 
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div wire:loading wire:target="department_id" class="flex items-center justify-center py-12">
                        <div class="flex items-center space-x-3 text-blue-600">
                            <svg class="animate-spin h-6 w-6" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-medium">Loading form fields...</span>
                        </div>
                    </div>

                    <div wire:loading.remove wire:target="department_id">
                        @if(!empty($form_fields))
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 space-y-5">
                                <h3 class="text-base font-bold text-gray-900 flex items-center pb-3 border-b border-gray-200">
                                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Ticket Details
                                </h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    @foreach($form_fields as $field)
                                        <div class="{{ in_array($field['type'], ['textarea', 'rich_editor', 'file']) ? 'md:col-span-2' : '' }}">
                                            <label for="field_{{ $field['name'] }}" class="block text-sm font-semibold text-gray-900 mb-2">
                                                {{ $field['label'] }}
                                                @if($field['is_required']) <span class="text-red-500">*</span> @endif
                                            </label>

                                            @switch($field['type'])
                                                @case('text')
                                                @case('email')
                                                @case('tel')
                                                @case('url')
                                                @case('number')
                                                    <input 
                                                        type="{{ $field['type'] }}" 
                                                        wire:model.blur="custom_fields.{{ $field['name'] }}"
                                                        id="field_{{ $field['name'] }}"
                                                        class="block w-full px-4 py-3 rounded-lg border-gray-300 bg-white shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition @error("custom_fields.{$field['name']}") border-red-300 @enderror"
                                                        placeholder="{{ $field['placeholder'] ?? '' }}"
                                                    >
                                                    @if($field['help_text'])
                                                        <p class="text-xs text-gray-600 mt-2">{{ $field['help_text'] }}</p>
                                                    @endif
                                                    @break

                                                @case('textarea')
                                                    <textarea 
                                                        wire:model.blur="custom_fields.{{ $field['name'] }}"
                                                        id="field_{{ $field['name'] }}"
                                                        rows="4"
                                                        class="block w-full px-4 py-3 rounded-lg border-gray-300 bg-white shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition @error("custom_fields.{$field['name']}") border-red-300 @enderror"
                                                        placeholder="{{ $field['placeholder'] ?? '' }}"
                                                    ></textarea>
                                                    @if($field['help_text'])
                                                        <p class="text-xs text-gray-600 mt-2">{{ $field['help_text'] }}</p>
                                                    @endif
                                                    @break

                                                @case('select')
                                                    <select 
                                                        wire:model="custom_fields.{{ $field['name'] }}"
                                                        id="field_{{ $field['name'] }}"
                                                        class="block w-full px-4 py-3 rounded-lg border-gray-300 bg-white shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition @error("custom_fields.{$field['name']}") border-red-300 @enderror"
                                                    >
                                                        <option value="">Select an option...</option>
                                                        @foreach($field['options'] ?? [] as $key => $value)
                                                            <option value="{{ $key }}">{{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if($field['help_text'])
                                                        <p class="text-xs text-gray-600 mt-2">{{ $field['help_text'] }}</p>
                                                    @endif
                                                    @break

                                                @case('radio')
                                                    @if($field['help_text'])
                                                        <p class="text-xs text-gray-600 mb-2">{{ $field['help_text'] }}</p>
                                                    @endif
                                                    <div class="space-y-3">
                                                        @foreach($field['options'] ?? [] as $key => $value)
                                                            <label class="flex items-center p-3 bg-white rounded-lg hover:bg-blue-50 transition cursor-pointer border border-gray-200 hover:border-blue-300">
                                                                <input 
                                                                    type="radio" 
                                                                    wire:model="custom_fields.{{ $field['name'] }}"
                                                                    value="{{ $key }}"
                                                                    class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
                                                                >
                                                                <span class="ml-3 text-sm font-medium text-gray-900">{{ $value }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                    @break

                                                @case('checkbox')
                                                    @if($field['help_text'])
                                                        <p class="text-xs text-gray-600 mb-2">{{ $field['help_text'] }}</p>
                                                    @endif
                                                    <div class="flex items-start p-3 bg-white rounded-lg border border-gray-200">
                                                        <input 
                                                            type="checkbox" 
                                                            wire:model="custom_fields.{{ $field['name'] }}"
                                                            id="field_{{ $field['name'] }}"
                                                            class="mt-1 h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
                                                        >
                                                        <label for="field_{{ $field['name'] }}" class="ml-3 text-sm text-gray-700 cursor-pointer">
                                                            {{ $field['label'] }}
                                                        </label>
                                                    </div>
                                                    @break

                                                @case('toggle')
                                                    @if($field['help_text'])
                                                        <p class="text-xs text-gray-600 mb-2">{{ $field['help_text'] }}</p>
                                                    @endif
                                                    <label class="relative inline-flex items-center cursor-pointer p-3 bg-white rounded-lg border border-gray-200">
                                                        <input 
                                                            type="checkbox" 
                                                            wire:model="custom_fields.{{ $field['name'] }}"
                                                            class="sr-only peer"
                                                        >
                                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                                        <span class="ml-3 text-sm font-medium text-gray-900">{{ $field['label'] }}</span>
                                                    </label>
                                                    @break

                                                @case('date')
                                                @case('datetime')
                                                    <input 
                                                        type="{{ $field['type'] === 'datetime' ? 'datetime-local' : 'date' }}" 
                                                        wire:model="custom_fields.{{ $field['name'] }}"
                                                        id="field_{{ $field['name'] }}"
                                                        class="block w-full px-4 py-3 rounded-lg border-gray-300 bg-white shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition @error("custom_fields.{$field['name']}") border-red-300 @enderror"
                                                    >
                                                    @if($field['help_text'])
                                                        <p class="text-xs text-gray-600 mt-2">{{ $field['help_text'] }}</p>
                                                    @endif
                                                    @break

                                                @case('file')
                                                    @if($field['help_text'])
                                                        <p class="text-xs text-gray-600 mb-2">{{ $field['help_text'] }}</p>
                                                    @endif
                                                    <div class="flex items-center justify-center w-full">
                                                        <label for="field_{{ $field['name'] }}" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition">
                                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                                <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                                                </svg>
                                                                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                                                <p class="text-xs text-gray-500">Multiple files allowed</p>
                                                            </div>
                                                            <input 
                                                                type="file" 
                                                                wire:model="custom_fields.{{ $field['name'] }}"
                                                                id="field_{{ $field['name'] }}"
                                                                multiple
                                                                class="hidden"
                                                            >
                                                        </label>
                                                    </div>
                                                    <div wire:loading wire:target="custom_fields.{{ $field['name'] }}" class="mt-2 text-sm text-blue-600 flex items-center">
                                                        <svg class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                        Uploading...
                                                    </div>
                                                    @break
                                            @endswitch

                                            @error("custom_fields.{$field['name']}") 
                                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                    </svg>
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                                <p class="text-sm text-gray-500">
                                    <span class="text-red-500">*</span> Required fields
                                </p>
                                <button 
                                    type="submit" 
                                    wire:loading.attr="disabled"
                                    wire:target="submit"
                                    class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm hover:shadow-md transition-all duration-150"
                                >
                                    <svg wire:loading wire:target="submit" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span wire:loading.remove wire:target="submit">Submit Ticket</span>
                                    <span wire:loading wire:target="submit">Submitting...</span>
                                </button>
                            </div>
                        @elseif($department_id)
                            <div class="text-center py-16 bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <h3 class="mt-4 text-sm font-semibold text-gray-900">No form configured</h3>
                                <p class="mt-2 text-sm text-gray-500">This department doesn't have a form set up yet.</p>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        @else
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-br from-purple-600 via-purple-500 to-indigo-600 px-8 py-10 text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm mb-5 shadow-lg">
                        <i class="fas fa-search text-4xl text-white"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-white mb-2">Cek Status Tiket</h2>
                    <p class="text-purple-100 text-base">Lacak progres dan riwayat tiket Anda dengan mudah</p>
                </div>
                
                <div class="p-8">
                    <form wire:submit.prevent="checkTicket" class="max-w-xl mx-auto">
                        <div class="mb-6">
                            <label for="check_ticket_uid" class="block text-base font-bold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-ticket-alt text-purple-600 mr-2"></i>
                                Nomor Tiket <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                    <i class="fas fa-hashtag text-purple-400 text-lg group-focus-within:text-purple-600 transition"></i>
                                </div>
                                <input 
                                    type="text" 
                                    wire:model="check_ticket_uid" 
                                    id="check_ticket_uid" 
                                    class="block w-full pl-14 pr-5 py-4 text-lg font-mono rounded-xl border-2 border-gray-300 bg-gray-50 shadow-sm focus:border-purple-500 focus:ring-4 focus:ring-purple-500 focus:ring-opacity-20 focus:bg-white transition-all duration-200 @error('check_ticket_uid') border-red-300 @enderror"
                                    placeholder="TKT-20251125-001"
                                >
                            </div>
                            @error('check_ticket_uid') 
                                <p class="mt-3 text-sm text-red-600 flex items-center bg-red-50 px-4 py-2 rounded-lg">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                            <p class="mt-3 text-sm text-gray-500 flex items-center">
                                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                Masukkan nomor tiket yang Anda terima saat membuat laporan
                            </p>
                        </div>
                        
                        <button 
                            type="submit" 
                            wire:loading.attr="disabled"
                            wire:target="checkTicket"
                            class="w-full inline-flex justify-center items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 border border-transparent rounded-xl font-bold text-base text-white hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-4 focus:ring-purple-500 focus:ring-opacity-30 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200"
                        >
                            <i wire:loading.remove wire:target="checkTicket" class="fas fa-search mr-3 text-lg"></i>
                            <svg wire:loading wire:target="checkTicket" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="checkTicket">Cek Status Tiket</span>
                            <span wire:loading wire:target="checkTicket">Mencari Tiket...</span>
                        </button>
                        
                        <div class="mt-6 p-4 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-lightbulb text-yellow-500 text-xl"></i>
                                </div>
                                <div class="ml-3">
                                    <h4 class="text-sm font-bold text-gray-800 mb-1">Tips:</h4>
                                    <p class="text-sm text-gray-600">Nomor tiket dikirimkan setelah Anda berhasil membuat laporan. Pastikan Anda menyimpannya dengan baik!</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endif
</div>
