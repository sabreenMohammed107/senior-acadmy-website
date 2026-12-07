{{-- A resource's records as a table: on its own list page, and in a tab on the parent's page
     (there $return brings the links back to the tab and $hide drops the parent's own column). --}}
@php
    $return ??= null;
    $scope ??= [];
    $columns = array_values(array_filter($r::columns(), fn ($c) => ! (isset($hide) && str_starts_with($c->key, $hide))));
@endphp
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-50 text-xs font-bold text-zinc-500">
                    <tr>
                        <th class="px-4 py-3 text-start">#</th>
                        @foreach ($columns as $column)
                            <th class="px-4 py-3 text-start whitespace-nowrap">{{ $column->label }}</th>
                        @endforeach
                        <th class="px-4 py-3"><span class="sr-only">إجراءات</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($records as $record)
                        @php $editUrl = route('admin.resources.edit', array_filter(['resource' => $r::$slug, 'id' => $record->getKey(), 'return' => $return])); @endphp
                        <tr class="hover:bg-zinc-50/70">
                            <td class="px-4 py-3 text-xs text-zinc-400">{{ $record->getKey() }}</td>
                            @foreach ($columns as $i => $column)
                                @php $value = $column->value($record); @endphp
                                <td @class(['px-4 py-3 align-middle', 'font-semibold' => $i === 0]) @if ($column->ltr) dir="ltr" style="text-align:right" @endif>
                                    @switch($column->type)
                                        @case('image')
                                            @if ($value)
                                                <img src="{{ media_url($value) }}" alt="" class="size-11 rounded-lg border border-zinc-200 bg-zinc-100 object-cover" loading="lazy">
                                            @else
                                                <span class="grid size-11 place-items-center rounded-lg bg-zinc-100 text-zinc-300"><x-admin.icon name="photo" /></span>
                                            @endif
                                            @break
                                        @case('boolean')
                                            @if ($value)
                                                <span class="inline-flex size-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600"><x-admin.icon name="check" class="size-4" /></span>
                                            @else
                                                <span class="inline-flex size-6 items-center justify-center rounded-full bg-zinc-100 text-zinc-400"><x-admin.icon name="x" class="size-4" /></span>
                                            @endif
                                            @break
                                        @case('badge')
                                            @if (filled($value))
                                                <span class="inline-block rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap text-zinc-700">{{ $value }}</span>
                                            @endif
                                            @break
                                        @case('count')
                                            <span class="text-zinc-600">{{ $value }}</span>
                                            @break
                                        @default
                                            @if ($i === 0)
                                                <a href="{{ $editUrl }}" class="hover:text-brand-600">{{ $column->limit ? \Illuminate\Support\Str::limit(strip_tags((string) $value), $column->limit) : $value }}</a>
                                            @else
                                                <span class="text-zinc-600">{{ $column->limit ? \Illuminate\Support\Str::limit(strip_tags((string) $value), $column->limit) : $value }}</span>
                                            @endif
                                    @endswitch
                                </td>
                            @endforeach
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ $editUrl }}" class="rounded-md p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-brand-600" title="تعديل">
                                        <x-admin.icon name="pencil" class="size-4" />
                                    </a>
                                    @if ($r::$deletable)
                                        <form method="POST" action="{{ route('admin.resources.destroy', [$r::$slug, $record->getKey()]) }}" data-confirm="متأكد إنك عايز تمسح «{{ \Illuminate\Support\Str::limit($r::title($record), 40) }}»؟">
                                            @csrf @method('DELETE')
                                            @if ($return) <input type="hidden" name="_return" value="{{ $return }}"> @endif
                                            <button class="rounded-md p-1.5 text-zinc-500 hover:bg-red-50 hover:text-red-600" title="مسح">
                                                <x-admin.icon name="trash" class="size-4" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + 2 }}" class="px-4 py-12 text-center text-zinc-500">
                                مفيش بيانات هنا لسه.
                                @if ($r::$creatable)
                                    <a href="{{ route('admin.resources.create', array_filter(['resource' => $r::$slug, 'return' => $return] + $scope)) }}" class="font-semibold text-brand-600 hover:underline">ضيف أول {{ $r::$singular }}</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
