@if(isset($paginator)) @php $cursorPaginator = false; @endphp
    <ul class="flex flex-wrap justify-center max-sm:gap-[5px] gap-[10px] text-body-1 max-sm:text-body-2 font-medium">
        @foreach($paginator['links'] as $itemPaginator)
            @if($itemPaginator['label'] == '...')@php $cursorPaginator = false; @endphp @endif
            @if($itemPaginator['active'])@php $cursorPaginator = true; @endphp @endif
            @if($itemPaginator['label'] == 'pagination.previous' || $itemPaginator['label'] == 'pagination.next')
                @php $labelPreNext = $itemPaginator['label'] == 'pagination.previous' ? 'Prev' : 'Next'; @endphp
                <li>
                    <a {{$itemPaginator['url'] == null ? 'style=opacity:30%;pointer-events:none' : ''}} class="font-bold max-sm:w-[42px] max-sm:h-[30px] flex h-9 w-20 items-center justify-center rounded-lg border border-solid border-[#B5C3D8] px-[5px] py-[6px] text-[#2d405b] hover:text-white hover:bg-[#0A5AC8] hover:border-none"
                       href="{{$itemPaginator['url']}}" target="_self" title="{{$labelPreNext}}">
                        {{$labelPreNext}}
                    </a>
                </li>
            @elseif(($paginator['last_page'] !== (int)$itemPaginator['label'] + 1) || $cursorPaginator || $paginator['current_page'] == $paginator['last_page'])
                <li>
                    <a class="font-bold flex h-9 w-9 max-sm:w-[30px] max-sm:h-[30px] items-center justify-center rounded-lg border border-solid px-[5px] py-[6px] hover:text-white hover:bg-[#0A5AC8] hover:border-none
                    {{$itemPaginator['active'] ? 'border-sea bg-sea text-white' : 'border-[#B5C3D8] text-[#2d405b]'}}" href="{{$itemPaginator['url']}}" target="_self" title="{{$itemPaginator['label']}}">
                        {{$itemPaginator['label']}}
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
@endif