@extends('layouts.app')
@section('title', 'Post')

@section('content')
<div class="max-w-7xl mx-auto mt-10 px-6">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-600 text-white px-4 py-3 shadow">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg bg-red-600 text-white px-4 py-3 shadow">
            {{ session('error') }}
        </div>
    @endif


    {{-- Card container --}}
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">

        {{-- Header card --}}
        <div class="flex items-center justify-between px-6 py-4 border-b bg-gray-50">
            <h1 class="text-xl font-bold text-gray-700">Post List</h1>

            <a href="{{ route('post.create') }}"
               class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow transition">
               + New Post
            </a>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-700">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 uppercase text-xs border-b">
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Created At</th>
                        <th class="px-6 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                    <tr class="hover:bg-gray-50 border-b">
                        <td class="px-6 py-4 font-medium">{{ $post->title }}</td>

                        <td class="px-6 py-4">
                            @if ($post->status == 0)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                    Draft
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    Publish
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            {{ $post->created_at->format('d-m-Y') }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('post.destroy', $post->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah Anda Yakin ?');"
                                  class="inline-flex items-center space-x-2">

                                <a href="{{ route('post.edit', $post->id) }}"
                                   class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow transition">
                                    Edit
                                </a>

                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold shadow transition">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                            Tidak ada data post
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
