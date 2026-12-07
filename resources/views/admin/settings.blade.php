@extends('admin.layout')

@section('title', 'إعدادات الموقع')
@section('heading', 'إعدادات الموقع')

@section('content')
    <nav class="mb-5 flex gap-1 overflow-x-auto border-b border-zinc-200">
        @foreach ($groups as $key => $title)
            <a href="{{ route('admin.settings.edit', $key) }}"
               @class(['-mb-px shrink-0 border-b-2 px-3 py-2.5 text-sm font-semibold whitespace-nowrap transition',
                       'border-brand-600 text-brand-700' => $key === $group,
                       'border-transparent text-zinc-500 hover:text-zinc-800' => $key !== $group])>{{ $title }}</a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('admin.settings.update', $group) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <section class="card">
            <h2 class="border-b border-zinc-100 px-5 py-3.5 font-bold">{{ $groups[$group] }}</h2>
            <div class="grid gap-5 p-5 md:grid-cols-2">
                @forelse ($fields as [$setting, $field])
                    @include('admin.fields.field', ['field' => $field, 'value' => \App\Http\Controllers\Admin\SettingsController::formValue($setting, $field)])
                @empty
                    <p class="text-sm text-zinc-500">مفيش إعدادات في القسم ده.</p>
                @endforelse
            </div>
        </section>

        <div class="sticky bottom-0 z-10 -mx-4 flex items-center gap-3 border-t border-zinc-200 bg-zinc-100/95 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6">
            <button class="btn-primary"><x-admin.icon name="check" class="size-4" /> حفظ الإعدادات</button>
        </div>
    </form>
@endsection
