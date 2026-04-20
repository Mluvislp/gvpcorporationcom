@php $colorMain = $configData['color_code']['main_color']; @endphp
<style>
    .after-decor::after {
        background-color: {{$colorMain}};
    }
    .text-decor-color {
        color: {{$colorMain}};
    }
</style>
<div class="pl-[11px] pr-[10px] py-5 lg:p-0">
    <ul
        class="lg:pl-[10px] after-decor relative flex justify-center gap-[50px] lg:gap-0 after:content-[''] after:absolute after:w-full after:h-[1px] after:top-[15px] after:-z-[1] lg:after:hidden lg:h-10 lg:rounded-lg">
        <li class="text-center lg:flex lg:flex-[50%]">
            <a {{isset($orderData['notAllowEditOrder']) && $orderData['notAllowEditOrder'] ? '' : 'href='.$urlLocalSite['urlStep1']}} title="{{$configData['progressBar']['step1']}}"
               class="hover-step group/hover lg:-mr-[10px] lg:w-[254px] lg:flex lg:gap-2 lg:items-center lg:relative lg:pl-[10px] lg:pt-1">
                <svg class="mx-auto lg:hidden" xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                     viewBox="0 0 32 32" fill="none">
                    <circle cx="16" cy="16" r="15.5" fill="white" stroke="{{$colorMain}}" />
                    <path d="M18.0801 21.4789V13.0546H12V15.5757H13.9602V21.4789H12V24H20V21.4789H18.0801Z"
                          fill="{{$colorMain}}" />
                    <path
                        d="M17.6672 8.56376C17.2314 8.18809 16.6988 8 16.0677 8C15.445 8 14.9142 8.18809 14.4742 8.56376C14.0348 8.93944 13.8142 9.39055 13.8142 9.91659C13.8142 10.4355 14.036 10.8825 14.4802 11.2582C14.9244 11.6339 15.4546 11.822 16.0677 11.822C16.6892 11.822 17.2206 11.6364 17.6606 11.2638C18.1006 10.8922 18.3206 10.4431 18.3206 9.91659C18.3206 9.39004 18.103 8.93944 17.6672 8.56376Z"
                        fill="{{$colorMain}}" />
                </svg>

                <span class="text-decor-color text-sm pt-[5px] lg:hidden leading-[21px]">Step 1</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute -z-[1] left-0 top-0 w-full hidden lg:block"
                     width="263" height="48" viewBox="0 0 263 48" fill="none" style="left:0">
                    <g filter="url(#filter0_d_401_12)">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M10 2C6.68629 2 4 4.68629 4 8V36C4 39.3137 6.68629 42 10 42H238L256.469 26.6093C259.347 24.2106 259.347 19.7894 256.469 17.3907L238 2H10Z"
                              fill="#F3F3F3" />
                    </g>
                    <defs>
                        <filter id="filter0_d_401_12" x="0" y="0" width="262.628" height="48"
                                filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                            <feFlood flood-opacity="0" result="BackgroundImageFix" />
                            <feColorMatrix in="SourceAlpha" type="matrix"
                                           values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                            <feOffset dy="2" />
                            <feGaussianBlur stdDeviation="2" />
                            <feComposite in2="hardAlpha" operator="out" />
                            <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.2 0" />
                            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_401_12" />
                            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_401_12"
                                     result="shape" />
                        </filter>
                    </defs>
                </svg>
                <span
                    class="hidden lg:flex text-[#767676] text-base font-bold w-7 h-7 items-center justify-center border border-solid border-[#A3A3A3] rounded-full bg-white leading-4">1</span>
                <span
                    class="text-[#767676] text-sm hidden font-bold lg:block group-hover/hover:text-white leading-[14px]"> {{$configData['progressBar']['step1']}} </span></a>
        </li>
        <li class="text-center lg:flex lg:flex-[50%]">
            <a {{isset($orderData['notAllowEditOrder']) && $orderData['notAllowEditOrder'] ? '' : 'href='.$urlLocalSite['urlStep2']}} title="{{$configData['progressBar']['step2']}}"
               class="hover-step group/hover lg:-mr-[12px] lg:w-[254px] lg:flex lg:gap-2 lg:items-center lg:relative lg:pl-8 lg:pt-1">
                <svg class="mx-auto lg:hidden" xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                     viewBox="0 0 32 32" fill="none">
                    <circle cx="16" cy="16" r="15.5" fill="white" stroke="{{$colorMain}}" />
                    <path
                        d="M15.8939 15.7072C17.0044 15.7072 17.966 15.3275 18.7517 14.5782C19.5373 13.8291 19.9356 12.9124 19.9356 11.8535C19.9356 10.7949 19.5373 9.87816 18.7515 9.12878C17.9657 8.37976 17.0043 8 15.8939 8C14.7833 8 13.8219 8.37976 13.0363 9.1289C12.2506 9.87804 11.8522 10.7948 11.8522 11.8535C11.8522 12.9124 12.2506 13.8292 13.0364 14.5783C13.8222 15.3273 14.7837 15.7072 15.8939 15.7072Z"
                        fill="{{$colorMain}}" />
                    <path
                        d="M22.9661 20.3032C22.9434 19.9914 22.8976 19.6513 22.8301 19.2922C22.762 18.9304 22.6743 18.5883 22.5693 18.2757C22.4609 17.9526 22.3134 17.6335 22.1311 17.3277C21.9419 17.0104 21.7196 16.734 21.4702 16.5066C21.2094 16.2687 20.8902 16.0774 20.5209 15.9378C20.153 15.7991 19.7452 15.7287 19.3091 15.7287C19.1378 15.7287 18.9721 15.7958 18.6522 15.9944C18.4553 16.1168 18.2249 16.2584 17.9679 16.415C17.748 16.5486 17.4503 16.6737 17.0824 16.787C16.7236 16.8977 16.3592 16.9538 15.9996 16.9538C15.64 16.9538 15.2758 16.8977 14.9165 16.787C14.5491 16.6738 14.2513 16.5487 14.0318 16.4151C13.7771 16.26 13.5467 16.1184 13.3468 15.9942C13.0273 15.7956 12.8615 15.7286 12.6902 15.7286C12.2539 15.7286 11.8462 15.7991 11.4784 15.938C11.1095 16.0773 10.79 16.2685 10.529 16.5067C10.2797 16.7342 10.0574 17.0105 9.86839 17.3277C9.68621 17.6335 9.53873 17.9525 9.43016 18.2758C9.32531 18.5885 9.23761 18.9304 9.1695 19.2922C9.10204 19.6508 9.0562 19.991 9.03354 20.3035C9.01127 20.6097 9 20.9274 9 21.2484C9 22.0836 9.27845 22.7597 9.82755 23.2584C10.3699 23.7504 11.0874 24 11.9601 24H20.0399C20.9126 24 21.6299 23.7505 22.1723 23.2584C22.7215 22.7601 23 22.0838 23 21.2482C22.9999 20.9258 22.9885 20.6079 22.9661 20.3032Z"
                        fill="{{$colorMain}}" />
                </svg>
                <span class="text-decor-color text-sm pt-[5px] lg:hidden leading-[21px]">Step 2</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="263" height="48" viewBox="0 0 263 48" fill="none" style="left:-5px"
                     class="absolute -z-[1] left-0 top-0 w-full hidden lg:block">
                    <g filter="url(#filter0_d_401_32)">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M4 2H238L256.469 17.3907C259.347 19.7894 259.347 24.2106 256.469 26.6093L238 42H4L22.4688 26.6093C25.3473 24.2106 25.3473 19.7894 22.4688 17.3907L4 2Z"
                              fill="#F3F3F3" class="" />
                    </g>
                    <defs>
                        <filter id="filter0_d_401_32" x="0" y="0" width="262.628" height="48"
                                filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                            <feFlood flood-opacity="0" result="BackgroundImageFix" />
                            <feColorMatrix in="SourceAlpha" type="matrix"
                                           values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                            <feOffset dy="2" />
                            <feGaussianBlur stdDeviation="2" />
                            <feComposite in2="hardAlpha" operator="out" />
                            <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.2 0" />
                            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_401_32" />
                            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_401_32"
                                     result="shape" />
                        </filter>
                    </defs>
                </svg>
                <span
                    class="hidden lg:flex text-[#767676] text-base font-bold w-7 h-7 items-center justify-center border border-solid border-[#A3A3A3] rounded-full bg-white leading-4">2</span>
                <span
                    class="text-[#767676] text-sm hidden font-bold lg:block group-hover/hover:text-white leading-[14px]">{{$configData['progressBar']['step2']}}</span></a>
        </li>
        <li class="text-center lg:flex lg:flex-[50%]">
            <a href="" title="{{$configData['progressBar']['step3']}}"
               class="hover-step group/hover lg:w-[254px] lg:-mr-[12px] lg:flex lg:gap-2 lg:items-center lg:relative lg:pl-8 lg:pt-1">
                <svg class="mx-auto lg:hidden" xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                     viewBox="0 0 32 32" fill="none">
                    <circle cx="16" cy="16" r="15.5" fill="{{$colorMain}}" stroke="{{$colorMain}}" />
                    <path
                        d="M9.66666 10H22.3333C23.2538 10 24 10.8395 24 11.875V20.125C24 21.1605 23.2538 22 22.3333 22H9.66666C8.74619 22 8 21.1606 8 20.125V11.875C8 10.8395 8.74619 10 9.66666 10Z"
                        fill="white" />
                    <path d="M24 12.25H8V15.25H24V12.25Z" fill="{{$colorMain}}" />
                    <path
                        d="M13 18.2499H10.3333C10.1493 18.2499 10 18.082 10 17.8748C10 17.6677 10.1493 17.4998 10.3333 17.4998H13C13.1841 17.4998 13.3333 17.6677 13.3333 17.8748C13.3333 18.082 13.1841 18.2499 13 18.2499Z"
                        fill="{{$colorMain}}" />
                    <path
                        d="M15 19.75H10.3333C10.1493 19.75 10 19.5821 10 19.375C10 19.1678 10.1493 18.9999 10.3333 18.9999H15C15.1841 18.9999 15.3333 19.1678 15.3333 19.375C15.3333 19.5821 15.1841 19.75 15 19.75Z"
                        fill="{{$colorMain}}" />
                </svg>
                <span class="text-decor-color text-sm leading-[21px] pt-[5px] font-bold lg:hidden">Step 3</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="263" height="48" viewBox="0 0 263 48" fill="none" style="left:-10px"
                     class="absolute -z-[1] left-0 top-0 w-full hidden lg:block">
                    <g filter="url(#filter0_d_401_32)">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M4 2H238L256.469 17.3907C259.347 19.7894 259.347 24.2106 256.469 26.6093L238 42H4L22.4688 26.6093C25.3473 24.2106 25.3473 19.7894 22.4688 17.3907L4 2Z"
                              class="" style="fill: {{$configData['color_code']['main_color']}};"/>
                    </g>
                    <defs>
                        <filter id="filter0_d_401_32" x="0" y="0" width="262.628" height="48"
                                filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                            <feFlood flood-opacity="0" result="BackgroundImageFix" />
                            <feColorMatrix in="SourceAlpha" type="matrix"
                                           values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                            <feOffset dy="2" />
                            <feGaussianBlur stdDeviation="2" />
                            <feComposite in2="hardAlpha" operator="out" />
                            <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.2 0" />
                            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_401_32" />
                            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_401_32"
                                     result="shape" />
                        </filter>
                    </defs>
                </svg>
                <span
                    class="hidden lg:flex text-[#767676] text-base font-bold w-7 h-7 items-center justify-center border border-solid border-[#A3A3A3] rounded-full bg-white leading-4">3</span>
                <span
                    class="text-[#fff] text-sm hidden font-bold lg:block group-hover/hover:text-white">{{$configData['progressBar']['step3']}}</span></a>
        </li>
        <li class="text-center lg:flex lg:flex-[50%]">
            <a title="{{$configData['progressBar']['step4']}}"
               class="hover-step group/hover lg:w-[254px] lg:flex lg:gap-2 lg:items-center lg:relative lg:pl-8 lg:pt-1">
                <svg class="mx-auto lg:hidden" xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                     viewBox="0 0 32 32" fill="none">
                    <circle cx="16" cy="16" r="15.5" fill="white" stroke="{{$colorMain}}" />
                    <path
                        d="M13.4985 16.8706L12.0967 15.0833C10.8806 13.5325 8.3085 14.1751 8.02332 16.0812C7.93728 16.6566 8.09107 17.2295 8.45573 17.6947L11.0221 20.9669C11.9467 22.1458 13.7209 22.3485 14.9099 21.4055L23.1762 14.8503C24.1446 14.0826 24.2784 12.712 23.4756 11.786C22.6747 10.8626 21.2371 10.7341 20.2712 11.5L13.4985 16.8706ZM22.667 12.427C23.0992 12.9254 23.0273 13.6636 22.5059 14.0771L14.2396 20.6323C13.5141 21.2075 12.4283 21.0858 11.8623 20.3643L9.29597 17.0921C9.09956 16.8416 9.0168 16.5331 9.06323 16.2233C9.21757 15.1891 7.98797 15.516 8.64 16.3472L9.06323 17.875C9.24215 18.103 12.8875 21.8789 13.12 21.6944L23.4756 13.5972C23.9957 13.1848 22.2357 11.9297 22.667 12.427Z"
                        fill="{{$colorMain}}" />
                </svg>
                <span class="text-decor-color text-sm pt-[5px] lg:hidden leading-[21px]">Step 4</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="253" height="48" viewBox="0 0 253 48" fill="none" style="left:-15px"
                     class="absolute -z-[1] left-0 top-0 w-full hidden lg:block">
                    <g filter="url(#filter0_d_401_43)">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M243 2H4L22.4688 17.3907C25.3473 19.7894 25.3473 24.2106 22.4688 26.6093L4 42H243C246.314 42 249 39.3137 249 36V8C249 4.68629 246.314 2 243 2Z"
                              fill="#F3F3F3" class="" />
                    </g>
                    <defs>
                        <filter id="filter0_d_401_43" x="0" y="0" width="253" height="48"
                                filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                            <feFlood flood-opacity="0" result="BackgroundImageFix" />
                            <feColorMatrix in="SourceAlpha" type="matrix"
                                           values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                            <feOffset dy="2" />
                            <feGaussianBlur stdDeviation="2" />
                            <feComposite in2="hardAlpha" operator="out" />
                            <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.2 0" />
                            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_401_43" />
                            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_401_43"
                                     result="shape" />
                        </filter>
                    </defs>
                </svg>
                <span
                    class="hidden lg:flex text-[#767676] text-base font-bold w-7 h-7 items-center justify-center border border-solid border-[#A3A3A3] rounded-full bg-white leading-4">4</span>
                <span
                    class="text-[#767676] text-sm hidden font-bold lg:block group-hover/hover:text-white leading-[14px]">{{$configData['progressBar']['step4']}}</span></a>
        </li>
    </ul>
</div>
