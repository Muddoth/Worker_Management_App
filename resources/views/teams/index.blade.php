<x-layout>
    <x-slot:heading>
        Team Members
    </x-slot:heading>
    <x-slot:headerAction>
        <a href="/teams/create"
            class="bg-green-700 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors duration-300">
            New Member
        </a>
    </x-slot:headerAction>


    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach ($teams as $member)
        <a href="\teams\{{ $member->id }}">
            <div class="bg-gray-800 rounded-2xl shadow-lg p-6 hover:scale-105 transition-transform duration-300 hover:shadow-xl border border-gray-700">
                <div class="flex flex-col items-center">
                    <img
                        src="{{ $member->image_path }}"
                        alt="{{ $member->name }}"
                        class="w-28 h-28 rounded-full border-4 border-gray-600 object-cover mb-4">
                    <h2 class="text-xl font-semibold text-white mb-1">{{ ucfirst($member->name) }}</h2>
                    <p class="text-gray-400 italic mb-2">{{ $member->superpower }}</p>
                    <p class="text-gray-300 text-sm">Salary: <span class="font-medium text-white">${{ $member->salary }}</span></p>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $teams->links() }}
    </div>
</x-layout>