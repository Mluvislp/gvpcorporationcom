<ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="">
            <a href="{{$urlLocalSite['urlHome']}}" target="_blank" class="text-sm text-[#2399B7]"> Home </a>
        </li>
        <li>
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path
                        d="M9.79286 4.65039L0.50737 0.0346805C0.359516 -0.0376323 0.183092 0.00544772 0.0802374 0.14238C-0.0233315 0.279313 -0.0269028 0.473942 0.0716662 0.614722L3.12516 4.99965L0.0716662 9.38457C-0.0269028 9.52535 -0.0233315 9.72075 0.0795231 9.85691C0.148807 9.95 0.252376 10 0.357373 10C0.408087 10 0.4588 9.98846 0.506656 9.96461L9.79214 5.3489C9.91928 5.28582 10 5.14966 10 4.99965C10 4.84964 9.91928 4.71347 9.79286 4.65039Z"
                        fill="#FF0000" />
                </svg>
                <a href="{{isset($orderData['notAllowEditOrder']) && $orderData['notAllowEditOrder'] ? 'javascript:void(0)' : $urlLocalSite['urlStep1']}}" class="ml-2 text-sm leading-[14px] text-[#2399B7]">Step 1</a>
            </div>
        </li>
        <li aria-current="page">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path
                        d="M9.79286 4.65039L0.50737 0.0346805C0.359516 -0.0376323 0.183092 0.00544772 0.0802374 0.14238C-0.0233315 0.279313 -0.0269028 0.473942 0.0716662 0.614722L3.12516 4.99965L0.0716662 9.38457C-0.0269028 9.52535 -0.0233315 9.72075 0.0795231 9.85691C0.148807 9.95 0.252376 10 0.357373 10C0.408087 10 0.4588 9.98846 0.506656 9.96461L9.79214 5.3489C9.91928 5.28582 10 5.14966 10 4.99965C10 4.84964 9.91928 4.71347 9.79286 4.65039Z"
                        fill="#FF0000" />
                </svg>
                <a href="{{isset($orderData['notAllowEditOrder']) && $orderData['notAllowEditOrder'] ? 'javascript:void(0)' : $urlLocalSite['urlStep2']}}" class="ml-2 text-sm leading-[14px] text-[#2399B7]">Step 2</a>
            </div>
        </li>
        <li aria-current="page">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                    <path
                        d="M9.79286 4.65039L0.50737 0.0346805C0.359516 -0.0376323 0.183092 0.00544772 0.0802374 0.14238C-0.0233315 0.279313 -0.0269028 0.473942 0.0716662 0.614722L3.12516 4.99965L0.0716662 9.38457C-0.0269028 9.52535 -0.0233315 9.72075 0.0795231 9.85691C0.148807 9.95 0.252376 10 0.357373 10C0.408087 10 0.4588 9.98846 0.506656 9.96461L9.79214 5.3489C9.91928 5.28582 10 5.14966 10 4.99965C10 4.84964 9.91928 4.71347 9.79286 4.65039Z"
                        fill="#FF0000" />
                </svg>
                <a href="" class="ml-2 text-sm leading-[14px] text-[#181818]">Step 3</a>
            </div>
        </li>
</ol>
