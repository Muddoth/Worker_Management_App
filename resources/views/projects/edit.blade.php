<x-layout>
    <x-slot:heading>
        Edit Project
    </x-slot:heading>

    <div class="max-w-4xl mx-auto p-6 bg-gray-800 rounded-lg shadow-lg">
        <form action="{{ route('projects.update', $project->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PATCH')

            <!-- Project Information -->
            <div class="border-b border-white/10 pb-8">
                <h2 class="text-lg font-semibold text-white mb-4">Project Information</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-white">Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}"
                            class="mt-2 block w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder:text-gray-500 focus:outline-2 focus:outline-indigo-500" />
                        @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-white">Description</label>
                        <input type="text" name="description" id="description" value="{{ old('decription', $project->description) }}"
                            class="mt-2 block w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder:text-gray-500 focus:outline-2 focus:outline-indigo-500" />
                        @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Progress -->
                    <div>
                        <label for="progress" class="block text-sm font-medium text-white">Progress (%)</label>
                        <input type="number" name="progress" id="progress" min="0" max="100" value="{{ old('progress', $project->progress) }}"
                            class="mt-2 block w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder:text-gray-500 focus:outline-2 focus:outline-indigo-500" />
                        @error('progress')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deadline -->
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-white">Deadline</label>
                        <input type="date" name="deadline" id="deadline" value="{{ old('dealine', $project->deadline) }}"
                            class="mt-2 block w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder:text-gray-500 focus:outline-2 focus:outline-indigo-500" />
                        @error('deadline')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!--Member Information-->
            <div class="border-b border-white/10 pb-8">
                <h2 class="text-lg font-semibold text-white mb-4">Member Information</h2>

                <div class="flex items-center justify-between flex-wrap gap-4">
                    <!-- Members List (left side) -->
                    <div class="flex flex-wrap gap-2">
                        <div id="bladeTeamsContainer" class="flex flex-wrap gap-2">
                            @forelse ($project->teams as $team)
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                                {{ $team->name }}
                            </span>
                            @empty
                            <span class="text-gray-500 text-sm">No teams assigned yet.</span>
                            @endforelse
                        </div>

                        <div id="selectedMembersContainer" class="">
                            <div id="selectedMembersList" class="flex flex-wrap gap-2"></div>
                        </div>
                    </div>



                    <!-- Add Members Button (right side) -->
                    <button type="button"
                        id="openMembersBtn"
                        class="bg-indigo-700 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg transition-colors duration-300">
                        Manage Members
                    </button>
                </div>


            </div>


            <!-- Members Modal -->
            <div id="membersModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
                <div class="bg-gray-800 text-white rounded-lg w-3/4 max-h-[80vh] flex flex-col overflow-hidden">

                    <!-- Sticky Header -->
                    <div class="sticky top-0 bg-gray-800 z-10 p-6 border-b border-gray-700">
                        <h2 class="text-xl font-semibold mb-4">Select Members</h2>
                        <div class="flex justify-end">
                            <button type="button" id="closeMembersBtn" class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded-lg mr-2">
                                Cancel
                            </button>
                            <button type="button" id="doneMembersBtn" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg">
                                Done
                            </button>
                        </div>
                    </div>



                    <!--  Table -->
                    <div class="overflow-y-auto p-6 h-1/2">

                        <h3 class="text-lg font-semibold mb-2">Teams</h3>
                        <table class="min-w-full bg-gray-700 rounded-lg overflow-hidden">
                            <thead class="sticky top-0 bg-gray-700 z-10">
                                <tr>
                                    <th class="px-4 py-2">Select</th>
                                    <th class="px-4 py-2">Name</th>
                                    <th class="px-4 py-2">Superpower</th>
                                    <th class="px-4 py-2">Department</th>
                                    <th class="px-4 py-2"># Projects</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teamsinproject as $team)
                                <tr class="text-center">
                                    <td class="px-4 py-2">
                                        <input type="checkbox" name="team_ids[]" value="{{ $team->id }}" class="team-checkbox" checked>
                                    </td>
                                    <td class="px-4 py-2">{{ $team->name }}</td>
                                    <td class="px-4 py-2">{{ $team->superpower }}</td>
                                    <td class="px-4 py-2">{{ $team->department->name }}</td>
                                    <td class="px-4 py-2">{{ $team->projects->count() }}</td>
                                </tr>
                                @endforeach
                                @foreach ($teams as $team)
                                <tr class="text-center">
                                    <td class="px-4 py-2">
                                        <input type="checkbox" name="team_ids[]" value="{{ $team->id }}" class="team-checkbox">
                                    </td>
                                    <td class="px-4 py-2">{{ $team->name }}</td>
                                    <td class="px-4 py-2">{{ $team->superpower }}</td>
                                    <td class="px-4 py-2">{{ $team->department->name }}</td>
                                    <td class="px-4 py-2">{{ $team->projects->count() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>




            <!-- Submit -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('projects.index') }}" class=" rounded-md bg-red-700 hover:bg-red-800 px-4 py-2 text-sm font-semibold text-white transition">Cancel</a>
                <button type="submit"
                    class="rounded-md bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-indigo-500">
                    Save Project
                </button>
            </div>
    </div>

    </form>
    </div>
</x-layout>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('membersModal');
        const openBtn = document.getElementById('openMembersBtn');
        const closeBtn = document.getElementById('closeMembersBtn');
        const doneBtn = document.getElementById('doneMembersBtn');
        const form = document.querySelector('form'); // main project form
        const selectedContainer = document.getElementById('selectedMembersList');

        openBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        closeBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });

        doneBtn.addEventListener('click', () => {
            // Hide the original Blade badges
            const bladeContainer = document.getElementById('bladeTeamsContainer');
            bladeContainer.style.display = 'none';

            // Remove old hidden inputs
            document.querySelectorAll('.hidden-team-input').forEach(e => e.remove());

            // Clear visible selected members
            selectedContainer.innerHTML = '';

            // Loop through checked boxes
            document.querySelectorAll('.team-checkbox:checked').forEach(cb => {
                const id = cb.value;
                const row = cb.closest('tr');
                const name = row.querySelector('td:nth-child(2)').innerText;

                // Create a styled badge for the selected member
                const badge = document.createElement('span');
                badge.className = 'bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm';
                badge.textContent = name;
                selectedContainer.appendChild(badge);

                // Create hidden input for submission
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'team_ids[]';
                hiddenInput.value = id;
                hiddenInput.classList.add('hidden-team-input');
                form.appendChild(hiddenInput);
            });

            // Hide modal
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
    });
</script>