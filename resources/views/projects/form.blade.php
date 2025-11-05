<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center space-x-2">
            <i class="fas fa-project-diagram text-white"></i>
            <span>{{ isset($project) ? 'Edit Project' : 'Create Project' }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <form method="POST" action="{{ isset($project) ? route('projects.update', $project) : route('projects.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if (isset($project))
                        @method('PUT')
                    @endif

                    <!-- Name -->
                    <div class="mb-4">
                        <x-label for="name" value="Name" />
                        <x-input id="name" type="text" name="name" :value="old('name', $project->name ?? '')" required autofocus class="block mt-1 w-full" />
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <x-label for="description" value="Description" />
                        <textarea id="description" name="description" rows="6" class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            {{ old('description', $project->description ?? '') }}
                        </textarea>
                    </div>

                    <!-- Images -->
                    <div class="mb-4">
                        <x-label for="images" value="Images" />
                        <input type="file" name="images[]" id="images" multiple class="block mt-1 w-full border-gray-300 rounded-lg" />
                        @if (isset($project) && $project->images->isNotEmpty())
                            <div class="mt-4">
                                @foreach ($project->images as $image)
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Image" class="mt-2 max-h-48">
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4">
                        <x-button class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-3">
                            {{ isset($project) ? 'Update' : 'Create' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
