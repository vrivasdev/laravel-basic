<x-layout>
    <x-slot:heading>
        Job
    </x-slot:heading>
    
    <h2 class="">{{ $job['title'] }}</h2>
    <p>
        This Job pays {{ $job['salary'] }} per year.
    </p>
</x-layout>