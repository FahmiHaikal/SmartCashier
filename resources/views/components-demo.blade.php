@extends('layouts.app')

@section('title', 'Components Demo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">
        Tailwind Components Demo
    </h1>

    <!-- Alerts Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Alerts</h2>
        <div class="space-y-4">
            <x-alert type="success">
                <strong class="font-semibold">Success!</strong> Your action was completed successfully.
            </x-alert>

            <x-alert type="error">
                <strong class="font-semibold">Error!</strong> Something went wrong. Please try again.
            </x-alert>

            <x-alert type="warning">
                <strong class="font-semibold">Warning!</strong> Please review your input before proceeding.
            </x-alert>

            <x-alert type="info">
                <strong class="font-semibold">Info:</strong> This is an informational message.
            </x-alert>
        </div>
    </div>

    <!-- Buttons Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Buttons</h2>
        <div class="space-y-4">
            <div class="flex flex-wrap gap-4">
                <x-button variant="primary">Primary Button</x-button>
                <x-button variant="secondary">Secondary Button</x-button>
                <x-button variant="danger">Danger Button</x-button>
                <x-button variant="success">Success Button</x-button>
            </div>

            <div class="flex flex-wrap gap-4">
                <x-button variant="primary" size="sm">Small</x-button>
                <x-button variant="primary" size="md">Medium</x-button>
                <x-button variant="primary" size="lg">Large</x-button>
            </div>
        </div>
    </div>

    <!-- Cards Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Cards</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-card title="Card with Title">
                <p class="text-gray-600 dark:text-gray-400">
                    This is a card component with a title. You can put any content here.
                </p>
            </x-card>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                    Card without Title Prop
                </h3>
                <p class="text-gray-600 dark:text-gray-400">
                    This card doesn't use the title prop, so you have full control over the content.
                </p>
            </x-card>
        </div>
    </div>

    <!-- Forms Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Form Inputs</h2>
        <x-card title="Sample Form">
            <form>
                <x-input
                    name="name"
                    label="Full Name"
                    placeholder="Enter your name"
                    required
                />

                <x-input
                    type="email"
                    name="email"
                    label="Email Address"
                    placeholder="your@email.com"
                    required
                />

                <x-input
                    type="password"
                    name="password"
                    label="Password"
                    placeholder="Enter password"
                    required
                />

                <x-input
                    name="error_example"
                    label="Input with Error"
                    error="This field has an error"
                />

                <div class="flex gap-4 mt-6">
                    <x-button type="submit" variant="primary">
                        Submit Form
                    </x-button>
                    <x-button type="button" variant="secondary">
                        Cancel
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>

    <!-- Typography Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Typography</h2>
        <x-card>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Heading 1</h1>
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Heading 2</h2>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Heading 3</h3>
            <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Heading 4</h4>
            <p class="text-base text-gray-600 dark:text-gray-400 mb-2">
                This is a regular paragraph with base text size.
            </p>
            <p class="text-sm text-gray-500 dark:text-gray-500">
                This is smaller text for captions or secondary information.
            </p>
        </x-card>
    </div>

    <!-- Grid Layout Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Grid Layouts</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @for($i = 1; $i <= 6; $i++)
                <x-card>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $i }}</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                            Grid Item {{ $i }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            This is a grid item in a responsive layout.
                        </p>
                    </div>
                </x-card>
            @endfor
        </div>
    </div>
</div>
@endsection
