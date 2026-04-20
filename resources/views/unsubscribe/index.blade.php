@include('shared.header')
@if(!empty($message))
    <main>
        <section>
            <div class="px-4">
                <div class="relative mx-auto max-w-[1304px]">
                    <div class="absolute top-5 max-lg:hidden">
                        <ul
                            class="flex items-center gap-[6px] text-body-2 text-[#6f6f6f]"
                        >
                            <li>
                                <a href="" class="flex items-center gap-[6px]"
                                ><svg
                                        width="14"
                                        height="14"
                                        viewBox="0 0 14 14"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M12.5824 5.27434L7.91002 2.03459C7.3617 1.65516 6.63255 1.65516 6.09006 2.03459L1.41768 5.27434C1.15519 5.45528 1.08519 5.82303 1.27185 6.08572C1.45268 6.3484 1.82018 6.41845 2.08267 6.23165L2.3335 6.05653V10.5455C2.3335 11.4853 3.07432 12.25 3.9843 12.25H10.0158C10.9258 12.25 11.6666 11.4853 11.6666 10.5455V6.05653L11.9174 6.23165C12.0166 6.3017 12.1333 6.33673 12.2499 6.33673C12.4366 6.33673 12.6174 6.24917 12.7283 6.08572C12.9149 5.82303 12.8449 5.45528 12.5824 5.27434ZM10.5 10.5455C10.5 10.8432 10.2841 11.0825 10.0158 11.0825H3.9843C3.71598 11.0825 3.50014 10.8432 3.50014 10.5455V5.24516L6.75511 2.98609C6.90094 2.88685 7.09921 2.88685 7.24504 2.98609L10.5 5.24516V10.5455Z"
                                            fill="#6F6F6F"
                                        ></path>
                                    </svg>
                                    <span>Home</span></a
                                >
                            </li>
                            <li>
                                <svg
                                    width="14"
                                    height="14"
                                    viewBox="0 0 14 14"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M5.25002 11.6667C5.13466 11.6666 5.02191 11.6324 4.926 11.5683C4.8301 11.5042 4.75535 11.4131 4.71121 11.3065C4.66706 11.2 4.65551 11.0827 4.67801 10.9695C4.70051 10.8564 4.75605 10.7525 4.8376 10.6709L8.50852 6.99998L4.8376 3.32907C4.73134 3.21905 4.67255 3.0717 4.67388 2.91875C4.6752 2.7658 4.73655 2.61949 4.84471 2.51134C4.95286 2.40318 5.09917 2.34184 5.25212 2.34051C5.40507 2.33918 5.55242 2.39797 5.66243 2.50423L9.74577 6.58757C9.85513 6.69696 9.91656 6.8453 9.91656 6.99998C9.91656 7.15466 9.85513 7.30301 9.74577 7.4124L5.66243 11.4957C5.55306 11.6051 5.40472 11.6666 5.25002 11.6667Z"
                                        fill="#6F6F6F"
                                    ></path>
                                </svg>
                            </li>
                            <li>
                                <a href="" class="font-medium">Unsubscribe</a>
                            </li>
                        </ul>
                    </div>
                    <div class="flex flex-col items-center pt-10 py-20 max-sm:py-[50px] max-sm:pt-10">
                        @if($message['type'] == 'success')
                            <div class="bg-green-500 text-dark p-4 mb-4">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <p>{{$message['message']}}</p>
                                </div>
                            </div>
                        @else
                            <div class="bg-red-500 text-dark p-4 mb-4">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    <p>{{$message['message']}}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>
@else
    <main>
        <section>
            <div class="px-4">
                <div class="relative mx-auto max-w-[1304px]">
                    <div class="absolute top-5 max-lg:hidden">
                        <ul
                            class="flex items-center gap-[6px] text-body-2 text-[#6f6f6f]"
                        >
                            <li>
                                <a href="" class="flex items-center gap-[6px]"
                                ><svg
                                        width="14"
                                        height="14"
                                        viewBox="0 0 14 14"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M12.5824 5.27434L7.91002 2.03459C7.3617 1.65516 6.63255 1.65516 6.09006 2.03459L1.41768 5.27434C1.15519 5.45528 1.08519 5.82303 1.27185 6.08572C1.45268 6.3484 1.82018 6.41845 2.08267 6.23165L2.3335 6.05653V10.5455C2.3335 11.4853 3.07432 12.25 3.9843 12.25H10.0158C10.9258 12.25 11.6666 11.4853 11.6666 10.5455V6.05653L11.9174 6.23165C12.0166 6.3017 12.1333 6.33673 12.2499 6.33673C12.4366 6.33673 12.6174 6.24917 12.7283 6.08572C12.9149 5.82303 12.8449 5.45528 12.5824 5.27434ZM10.5 10.5455C10.5 10.8432 10.2841 11.0825 10.0158 11.0825H3.9843C3.71598 11.0825 3.50014 10.8432 3.50014 10.5455V5.24516L6.75511 2.98609C6.90094 2.88685 7.09921 2.88685 7.24504 2.98609L10.5 5.24516V10.5455Z"
                                            fill="#6F6F6F"
                                        ></path>
                                    </svg>
                                    <span>Home</span></a
                                >
                            </li>
                            <li>
                                <svg
                                    width="14"
                                    height="14"
                                    viewBox="0 0 14 14"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M5.25002 11.6667C5.13466 11.6666 5.02191 11.6324 4.926 11.5683C4.8301 11.5042 4.75535 11.4131 4.71121 11.3065C4.66706 11.2 4.65551 11.0827 4.67801 10.9695C4.70051 10.8564 4.75605 10.7525 4.8376 10.6709L8.50852 6.99998L4.8376 3.32907C4.73134 3.21905 4.67255 3.0717 4.67388 2.91875C4.6752 2.7658 4.73655 2.61949 4.84471 2.51134C4.95286 2.40318 5.09917 2.34184 5.25212 2.34051C5.40507 2.33918 5.55242 2.39797 5.66243 2.50423L9.74577 6.58757C9.85513 6.69696 9.91656 6.8453 9.91656 6.99998C9.91656 7.15466 9.85513 7.30301 9.74577 7.4124L5.66243 11.4957C5.55306 11.6051 5.40472 11.6666 5.25002 11.6667Z"
                                        fill="#6F6F6F"
                                    ></path>
                                </svg>
                            </li>
                            <li>
                                <a href="" class="font-medium">Unsubscribe</a>
                            </li>
                        </ul>
                    </div>
                    <div class="flex flex-col items-center pt-20 py-20 max-sm:py-[50px] max-sm:pt-10">
                        <h1 class="text-center max-sm:text-headline-1-mb mb-[60px] text-headline-1 text-[#333] max-sm:mb-10">
                            Unsubscribe Email
                        </h1>
                        <div class="mb-[60px] max-sm:mb-10">
                            <img
                                src='{{assetS3('assets/frontend/images/unsubscribe/unsubscribe-img.png')}}'
                                alt="Unsubscribe"
                                title="Unsubscribe"
                                class="block"
                            />
                        </div>
                        <p
                            class="mb-[30px] max-w-[415px] text-center text-headline-4 font-normal text-[rgba(74,74,74,1)] max-sm:text-body-1"
                        >
                            Please confirm that you wish to be unsubscribed from our
                            promotions and press "UNSUBSCRIBE".
                        </p>
                        <form role="form" id="unsubscribe-form" action="/unsubscribe?datatoken={{rawurlencode($token)}}" method="post">
                            @csrf
                            <button
                                id="btnUnsubscribe"
                                class="block h-14 w-[200px] cursor-pointer rounded-xl bg-blue-linear-btn bg-[length:300%_100%] text-lg font-medium text-white duration-300 hover:scale-105 hover:bg-[100%_0] hover:duration-300 max-md:h-11 max-md:w-[175px] max-md:text-sm max-sm:mx-auto"
                            >
                                UNSUBSCRIBE
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <script>
        commands.push(function () {
            $('#btnUnsubscribe').click(function (event) {
                event.preventDefault();
                $('#btnUnsubscribe').prop('disabled', true);
                var recapchaKey = "{{config('generate.recaptcha_sitekey_enterprise')}}";
                grecaptcha.enterprise.ready(function () {
                    grecaptcha.enterprise.execute(recapchaKey, {
                        action: 'validate_captcha'
                    }).then(function (token) {
                        $('#unsubscribe-form').prepend('<input type="hidden" name="g-recaptcha-response" value="' + token + '">').submit();
                    });
                });
            });
        });
    </script>
@endif
@include('shared.footer')
