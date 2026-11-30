<x-admin-layout title="Edit Photo">
  <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.items._form', ['item' => $item])
  </form>
</x-admin-layout>