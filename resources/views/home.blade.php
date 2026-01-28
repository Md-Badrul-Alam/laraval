@extends('layuots.index')

@section('title', 'Home')

<div class="container mx-auto px-20">
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-16">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class=" text-lg text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 ">
                <tr>
                    <th scope="col" class="px-6 py-5">
                        Product Image
                    </th>
                    <th scope="col" class="px-6 py-5">
                        Product name
                    </th>
                    <th scope="col" class="px-6 py-5">
                        Price
                    </th>
                    <th scope="col" class="px-6 py-5">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-5">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr
                    class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        <img class=" w-12 h-12" src="images/{{ $product->image }}" alt="">
                    </th>
                    <td class="px-6 py-4">
                        {{ $product-> name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $product->price }}
                    </td>
                    <td class="px-6 py-4 {{ $product->complete ? ' text-green-500' : ' text-red-500' }}">
                        <form action="products/status/{{ $product-> id }}" method="post" class=" cursor-pointer">
                            @csrf
                            @method('PATCH')
                            <button type="submit">
                                {{ $product->complete ? 'Complete' : 'Pending' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4 flex justify-center items-center gap-2">
                        <a href="/products/update/{{ $product->id }}"
                            class="font-medium text-white bg-blue-600 dark:bg-blue-500 px-4 py-2 rounded ">Edit</a>
                        <form action="products/delete/{{ $product->id }}" method="post"
                            onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="font-medium px-4 py-2 text-white bg-red-600 dark:bg-red-500 rounded ">Delet</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>