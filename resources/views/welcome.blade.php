<x-layout>
    <x-url-form></x-url-form>

<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default mt-10">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-body bg-neutral-secondary-soft rounded border-default bg-amber-800 text-stone-100">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    CODE
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Original Link
                </th>

            </tr>
        </thead>
        <tbody>
            @foreach ($urls as $url)
                <x-url-row :url="$url" />
            @endforeach
        </tbody>
    </table>
</div>

</x-layout>
