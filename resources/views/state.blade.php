@extends('app')
@section('title', 'State - Belajar Alpine')

@section('content')
  <header>
    <h1 class="text-3xl">Belajar State</h1>
    <hr>
    <br>
  </header>

  <article>
    <h2>Local State</h2>
    
    <div x-data="{open: false}">
      hanya pada div ini yg bisa akses 
    </div>
  </article>
  <br>
  <article>
    <h2>Nesting Data</h2>

    <div x-data="{open: false}">
      <div x-data="{label: 'Content: '}">
        <span x-text="label"> tak nampak...</span><br>
        <span x-show="open">Terlihat jika open : true</span>
      </div>
    </div>
  </article>
  <br>
  <article>
    <h2>Reusable Data</h2>
    <a class="text-red-400" href="https://alpinejs.dev/essentials/state#re-usable-data">Reusable Data</a>
  </article>
  <br>
  <article>
    <h2>Data less</h2>
    <div x-data>Jadi semua yg elemen yg pake alpine harus dikasih x-data. nah ketika tidak mau data apapun cukup x-data</div>
  </article>
  <br>
  <article>
    <h2>Global State</h2>
    <a class="text-red-400" href="https://alpinejs.dev/essentials/state#global-state">Global State</a>

  </article>
@endsection