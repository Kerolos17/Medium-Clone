<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900">


                    <ul class="flex flex-wrap justify-center text-sm font-medium text-center text-body">
                        <li class="mr-2">
                            <a href="#" class="inline-block px-4 py-2 text-white bg-blue-700 rounded-lg active"
                                aria-current="page">All</a>
                        </li>
                        @foreach ($categories as $category)
                            <li class="mr-2">
                                <a href="#"
                                    class="inline-block px-4 py-2 rounded-lg hover:text-heading hover:bg-gray-500">{{ $category->name }}</a>
                            </li>
                        @endforeach
                    </ul>

                </div>
            </div>
            <div class=" overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-4 text-gray-900">
                    <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($posts as $post)
                            <div class="bg-white block max-w-sm p-6 border border-gray-200 rounded-lg shadow-sm">
                                <a href="#">
                                    <img class="rounded-lg w-full h-48 object-cover"
                                        src="https://flowbite.com/docs/images/blog/image-1.jpg" alt="" />
                                </a>
                                <a href="#">
                                    <h5 class="mt-6 mb-2 text-2xl font-semibold tracking-tight text-gray-900">
                                        {{ $post->title }}</h5>
                                </a>
                                <p class="mb-6 text-gray-700">{{ Str::words($post->content, 30, '...') }} </p>
                                <a href="#"
                                    class="inline-flex items-center text-gray-700 bg-gray-100 border border-gray-300 hover:bg-blue-700 hover:text-white focus:ring-4 focus:ring-gray-200 shadow-sm font-medium leading-5 rounded-lg text-sm px-4 py-2.5 focus:outline-none">
                                    Read more
                                    <svg class="w-4 h-4 ms-1.5 rtl:rotate-180 -me-0.5" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                        viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6">
                        {{ $posts->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
