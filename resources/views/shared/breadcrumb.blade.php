@if(isset($breadcrumb))
    <div class="absolute top-5 max-lg:hidden">
        <ul class="flex items-center gap-[6px] text-body-2 text-[#6f6f6f]">
            <li>
                <a href="/" class="flex items-center gap-[6px]">
                    <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/home-icon.svg')}}" alt="Home" title="Home">
                    <span>Home</span>
                </a>
            </li>
            @foreach($breadcrumb as $key => $itemBreadcrumb)
                <li>
                    <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/arrow-gray-icon.svg')}}" alt="{{$itemBreadcrumb['name']}}" title="{{$itemBreadcrumb['name']}}">
                </li>
                <li>
                    <a href="{{$itemBreadcrumb['keyword']}}" target="_self" title="{{$itemBreadcrumb['name']}}" class="font-medium">{{$itemBreadcrumb['name']}}</a>
                </li>
            @endforeach
        </ul>
    </div>
@endif