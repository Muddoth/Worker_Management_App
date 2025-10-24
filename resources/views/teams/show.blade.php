<x-layout>
    <x-slot:heading>
        Team Members
    </x-slot:heading>

    <div class="min-h-[70vh] flex items-center justify-center py-12 bg-gray-100 dark:bg-gray-900">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-4xl w-full p-8 transition-all duration-300 animate-fade-in">
            <div class="flex flex-col md:flex-row">
                <div class="md:w-1/3 text-center mb-8 md:mb-0">
                    <img src="{{ asset($team->image_path) }}" alt="Profile Picture" class="rounded-full w-48 h-48 mx-auto mb-4 border-4 border-indigo-800 dark:border-blue-900 transition-transform duration-300 hover:scale-105">
                    <h1 class="text-2xl font-bold text-indigo-800 dark:text-white mb-2">{{ $team->name }}</h1>
                    <p class="text-gray-600 dark:text-gray-300">{{ $team->superpower}}</p>

                    <div class="flex justify-center gap-4">

                        <a href="{{ route('teams.edit', $team->id) }}"
                            class="mt-4 inline-block bg-indigo-800 text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition-colors duration-300">
                            Edit
                        </a>

                        <form action="{{ route('teams.delete', $team->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="mt-4 inline-block bg-red-800 text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition-colors duration-300">
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
                <div class="md:w-2/3 md:pl-8">
                    <h2 class="text-xl font-semibold text-indigo-800 dark:text-white mb-4">Biography</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-6">
                        {{ $profiles->first()->bio}}
                    </p>

                    <h2 class="text-xl font-semibold text-indigo-800 dark:text-white mb-4">Department</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-6">
                        {{ $team->department->name}}
                    </p>

                    <h2 class="text-xl font-semibold text-indigo-800 dark:text-white mb-4">Salary</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-6">
                        {{ $team->salary}} $
                    </p>

                    <h2 class="text-xl font-semibold text-indigo-800 dark:text-white mb-4">Projects Involved</h2>
                    <div class="flex flex-wrap gap-2 mb-6">
                        @forelse ($team->projects as $project)
                        <a href="{{ url('/projects/' . $project->id) }}"
                            class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm hover:bg-indigo-700 hover:text-white transition-colors duration-300">
                            {{ $project->name }}
                        </a>
                        @empty
                        <span class="text-gray-500 text-sm">No projects assigned yet.</span>
                        @endforelse
                    </div>





                </div>
            </div>
        </div>
    </div>


    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>


</x-layout>

<script>
    // Toggle dark mode based on system preference
    if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.classList.add('dark');
    }

    // Add hover effect to skill tags
    const skillTags = document.querySelectorAll('.bg-indigo-100');
    skillTags.forEach(tag => {
        tag.addEventListener('mouseover', () => {
            tag.classList.remove('bg-indigo-100', 'text-indigo-800');
            tag.classList.add('bg-blue-900', 'text-white');
        });
        tag.addEventListener('mouseout', () => {
            tag.classList.remove('bg-blue-900', 'text-white');
            tag.classList.add('bg-indigo-100', 'text-indigo-800');
        });
    });
</script>