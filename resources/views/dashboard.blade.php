<x-app-layout>


    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">
                        No
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Nama cryptocurrency
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Symbol
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        price
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Market Cap
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Volume
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        All Time High
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        All Time Low
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Tanggal
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cryptos as $no => $crypto)
                    <tr class="bg-neutral-primary border-b border-default">
                        <td class="px-6 py-4">
                            {{ $no + 1 }}
                        </td>
                        <td class="px-6 py-4">
                            {{$crypto->name}}
                        </td>
                        <td class="px-6 py-4">
                             {{$crypto->symbol}}
                        </td>
                        <td class="px-6 py-4">
                              {{$crypto->price}}
                        </td>
                        <td class="px-6 py-4">
                              {{$crypto->market_cap}}
                        </td>
                        <td class="px-6 py-4">
                              {{$crypto->volume}}
                        </td>
                        <td class="px-6 py-4">
                              {{$crypto->ath}}
                        </td>
                        <td class="px-6 py-4">
                              {{$crypto->atl}}
                        </td>
                        <td class="px-6 py-4">
                              {{$crypto->updated_at}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>