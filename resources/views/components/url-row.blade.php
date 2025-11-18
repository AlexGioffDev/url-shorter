<tr class="bg-amber-950 text-stone-100  even:bg-amber-300 even:text-stone-700">
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    <a href="/{{ $url->short_code }}" target="_blank">{{$url->short_code}}</a>
                </th>
                <td class="px-6 py-4">
                    {{ $url->original_url }}
                </td>

            </tr>
