<x-layout>
    <x-slot:heading>This is the Jobs Page</x-slot:heading>

    @foreach ($jobs as $job)
        <li>
            <a href="/jobs/{{ $job['id'] }}" class="text-blue-500 hover:underline">
            <strong>{{ $job['title'] }}</strong>: pays {{ $job['salary'] }} Per Year
            </a>
        </li>
    @endforeach
</x-layout> 