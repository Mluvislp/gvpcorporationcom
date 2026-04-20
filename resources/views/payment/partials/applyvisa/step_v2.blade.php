@if($isMobile)
<div class="px-[15px]" style="padding-bottom:20px">
    <div class="flex items-center" style="gap:16px">
        <div class="relative w-full" style="height:4px;border-radius:2px;background-color:#EAECEE">
            <span class="absolute h-full" style="width:75%;border-radius:2px;background-color:{{$configData['version_menu_mobile']['color']}}"></span>
        </div>
        <div class="font-bold flex" style="font-size:14px;line-height:20px;">
            <span style="color:{{$configData['version_menu_mobile']['color']}}">3</span>
            <span style="color:#777777">/4</span>
        </div>
    </div>
</div>
@else
<style>
    .nav-bar {
        display: flex;
        justify-content: space-between;
        gap: 8px;
    }

    .nav-bar .nav-bar-step {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #818C9B;
        font-size: 20px;
        background-color: #EAECEE;
        font-weight: 700;
    }

    .nav-bar li.active .nav-bar-step {
        background-color: #094E8E;
        color: #ffffff;
    }

    .nav-bar li {
        flex: 1;
        position: relative;
    }

    .nav-bar li {
        flex: 1;
        position: relative;
    }

    .nav-bar li:last-child {
        flex-grow: 0;
    }

    .nav-bar li:last-child .nav-bar-title {
        white-space: nowrap;
        padding-right: 0;
    }

    .nav-bar li:before {
        content: "";
        position: absolute;
        top: 16px;
        left: 44px;
        width: calc(100% - 44px);
        height: 4px;
        border-radius: 2px;
        background-color: #EAECEE;
    }

    .nav-bar .nav-bar-title {
        font-size: 16px;
        margin-left: 8px;
        z-index: 1;
        background-color: #ffffff;
        font-weight: 700;
        padding-right: 8px;
        color: #818C9B;
    }

    .nav-bar li.active .nav-bar-title {
        color: #094E8E;
    }
</style>
<ul class="nav-bar">
    <li>
        <a
            class="flex items-center"
            {{isset($orderData['notAllowEditOrder']) && $orderData['notAllowEditOrder'] ? '' : 'href='.$urlLocalSite['urlStep1']}}
            title="{{$configData['progressBar']['step1']}}">
            <svg
                width="36"
                height="36"
                viewBox='0 0 36 36'
                fill='none'
                xmlns='http://www.w3.org/2000/svg'>
                <circle cx='18' cy='18' r='18' fill='#07A948' />
                <path
                    d='M15.1425 24C14.8051 24 14.4691 23.872 14.2091 23.6187L10.3994 19.8855C9.87405 19.3708 9.86605 18.5268 10.3808 18.0002C10.8968 17.4735 11.7422 17.4669 12.2663 17.9802L15.1425 20.8001L23.7326 12.3817C24.2593 11.8671 25.1034 11.8724 25.6181 12.4004C26.1341 12.9257 26.1261 13.771 25.6007 14.2856L16.0759 23.6187C15.8159 23.872 15.4799 24 15.1425 24Z'
                    fill='white' />
            </svg>
            <span class="nav-bar-title" style="color:#094E8E">
                {{$configData['progressBar']['step1']}}
            </span>
        </a>
    </li>
    <li>
        <a
            class="flex items-center"
            {{isset($orderData['notAllowEditOrder']) && $orderData['notAllowEditOrder'] ? '' : 'href='.$urlLocalSite['urlStep2']}}
            title="{{$configData['progressBar']['step2']}}">
            <svg
                width="36"
                height="36"
                viewBox='0 0 36 36'
                fill='none'
                xmlns='http://www.w3.org/2000/svg'>
                <circle cx='18' cy='18' r='18' fill='#07A948' />
                <path
                    d='M15.1425 24C14.8051 24 14.4691 23.872 14.2091 23.6187L10.3994 19.8855C9.87405 19.3708 9.86605 18.5268 10.3808 18.0002C10.8968 17.4735 11.7422 17.4669 12.2663 17.9802L15.1425 20.8001L23.7326 12.3817C24.2593 11.8671 25.1034 11.8724 25.6181 12.4004C26.1341 12.9257 26.1261 13.771 25.6007 14.2856L16.0759 23.6187C15.8159 23.872 15.4799 24 15.1425 24Z'
                    fill='white' />
            </svg>
            <span class="nav-bar-title" style="color:#094E8E">
                {{$configData['progressBar']['step2']}}
            </span>
        </a>
    </li>
    <li class="active">
        <a
            class="flex items-center"
            href=""
            title="{{$configData['progressBar']['step3']}}">
            <span class="nav-bar-step">3</span>
            <span class="nav-bar-title" style="color:#094E8E">
                {{$configData['progressBar']['step3']}}
            </span>
        </a>
    </li>
    <li>
        <a
            class="flex items-center"
            title="{{$configData['progressBar']['step4']}}">
            <span class="nav-bar-step">4</span>
            <span class="nav-bar-title">
                {{$configData['progressBar']['step4']}}
            </span>
        </a>
    </li>
</ul>
@endif