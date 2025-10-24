<x-layout>
    <x-slot:heading>
        Projects
    </x-slot:heading>
    <x-slot:headerAction>
        <a href="{{  route('projects.create') }}"
            class="bg-green-700 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors duration-300">
            New Project
        </a>
    </x-slot:headerAction>

    <div class="overflow-x-auto mt-6">
        <table class="min-w-full divide-y divide-gray-700 table-auto">
            <thead class="bg-gray-800">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Progress</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Deadline</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="bg-gray-900 divide-y divide-gray-700">
                @foreach ($projects as $project)
                <tr>
                    <td class="px-6 py-4 whitespace-normal text-white">{{ ucfirst($project->name) }}</td>
                    <td class="px-6 py-4 whitespace-normal text-gray-400">{{ $project->description }}</td>
                    <td class="px-6 py-4 whitespace-normal text-white">
                        <div class="w-full bg-gray-200 rounded-full h-4 mb-6">
                            <div class="bg-indigo-700 h-4 rounded-full" style="width: {{ $project->progress }}%"></div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-normal text-white">
                        {{ \Carbon\Carbon::parse($project->deadline)->format('M d, Y') }}
                    </td>

                    <td class="px-6 py-4 whitespace-normal">
                        <a href="/projects/{{ $project->id }}" class="text-blue-500 hover:text-indigo-700">View</a>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>


    <div class="mt-6">
        {{ $projects->links() }}
    </div>
</x-layout>