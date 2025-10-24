<x-layout>
    <x-slot:heading>
        Project
    </x-slot:heading>

    <div class="min-h-[70vh] flex items-center justify-center py-12 bg-gray-100 dark:bg-gray-900">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-3xl w-full p-8 transition-all duration-300 animate-fade-in">

            <!-- Title -->
            <h1 class="text-3xl font-bold text-indigo-400  mb-6 text-center">
                {{ $project->name }}
            </h1>

            <!-- Description -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-indigo-800 dark:text-white mb-2">Description</h2>
                <p class="text-gray-700 dark:text-gray-300">
                    {{ $project->description }}
                </p>
            </div>

            <!-- Progress -->
            <div class="mb-6">
                <div class="flex gap-5 ">
                    <h2 class="text-xl font-semibold text-indigo-800 dark:text-white mb-2">Progress</h2>
                    <p class="text-lg text-bold text-white"> {{ $project->progress }}%</p>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="bg-indigo-700 h-4 rounded-full" style="width: {{ $project->progress }}%"></div>
                </div>
            </div>

            <!-- Deadline -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-indigo-800 dark:text-white mb-2">Deadline</h2>
                <p class="text-gray-700 dark:text-gray-300">
                    {{ \Carbon\Carbon::parse($project->deadline)->format('M d, Y') }}
                </p>
            </div>

            <!-- Teams -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-indigo-800 dark:text-white mb-2">Teams</h2>
                <div class="flex flex-wrap gap-2">
                    @forelse ($project->teams as $team)
                    <a href="{{ url('/teams/' . $team->id) }}"
                        class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm hover:bg-indigo-700 hover:text-white transition-colors duration-300">
                        {{ $team->name }}
                    </a>
                    @empty
                    <span class="text-gray-500 text-sm">No teams assigned yet.</span>
                    @endforelse
                </div>
            </div>


            <!-- Buttons at bottom right -->
            <div class="flex justify-end gap-4 ">
                <a href="{{ route('projects.edit', $project->id) }}"
                    class="bg-indigo-800 text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition-colors duration-300">
                    Edit
                </a>

                <form action="{{ route('projects.delete', $project->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-800 text-white px-4 py-2 rounded-lg hover:bg-red-900 transition-colors duration-300">
                        Delete
                    </button>
                </form>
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