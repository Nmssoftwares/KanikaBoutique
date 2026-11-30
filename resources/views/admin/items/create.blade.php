<x-admin-layout title="Add Photo">
  <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.items._form')
  </form>
</x-admin-layout>