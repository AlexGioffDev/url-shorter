<form method="POST" action="/create" class="flex items-center gap-2 w-full justify-center">
        @csrf
        <input type="text" name="original_url" id="link" class="border border-stone-800 rounded w-2/3 px-1 py-4">
        <input type="submit" value="Generate" class="rounded-xl border text-center text-2xl  p-2">
    </form>
