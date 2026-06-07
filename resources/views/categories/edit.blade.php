<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-200 leading-tight">{{ __('Edit Category') }}</h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
          <form action="{{ route('categories.update', $category) }}" method="post">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
              <x-input-label for="name" :value="__('Name')" />
              <x-text-input 
                type="text" 
                id="name" 
                name="name" 
                class="block mt-1 w-full" 
                :value="old('name', $category['name'])"
                autofocus autocomplete="name" 
                required
              />
              <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-6 space-x-3">
              <x-cancel-button href="{{ route('categories.index') }}">{{ __('Cancel') }}</x-cancel-button>
              <x-primary-button>{{ __('Create Category') }}</x-primary-button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
