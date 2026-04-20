@include('shared.header')
<style>
    .alert {
        position: relative;
        padding: 0.75rem 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
        border-radius: 0.25rem;
    }
    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }
    .intl-tel-input .flag-container {
        min-width: 100% !important;
    }
    .intl-tel-input .country-list {
        width: 100% !important;
        z-index: 10;
    }
    .intl-tel-input .country-list .country {
        font-size: 14px;
        color:#4A4A4A;
        font-weight: 500;
        line-height: 20px;
    }
</style>
<main>
    <section class="animate-[dropInBottom_1s_200ms_ease_backwards]">
        <div class="relative h-[680px] overflow-hidden px-4 max-sm:h-[500px]">
            @if(!$isMobile)
            <img loading="lazy" src="{{assetS3('assets/frontend/images/contact-us/contact-us-banner.jpg')}}" alt="Let's Get In Touch" title="Let's Get In Touch" class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden" width="1920" height="740" />
            @else
            <img loading="lazy" src="{{assetS3('assets/frontend/images/contact-us/contact-us-banner-mb.jpg')}}" alt="Let's Get In Touch" title="Let's Get In Touch" class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block" width="375" height="640" />
            @endif
            <div class="relative mx-auto flex h-full max-w-[1304px]">
                @include('shared.breadcrumb')
                <div class="mt-[120px] w-full text-center max-sm:mt-10">
                    <h1 class="mb-[30px] text-headline-1 text-[#333] max-sm:mb-[10px] max-sm:text-headline-1-mb">
                        Let’s Get In Touch
                    </h1>
                    <p class="text-headline-4 font-normal max-sm:text-body-1 text-color-text">
                        Contact us via email or <a href="/book-appointment" target="_self" title="book an appointment" class="font-medium text-sea underline">book an appointment</a> with our experts
                    </p>
                </div>
            </div>
        </div>
    </section>
    <section class="relative pb-20 max-sm:pb-[50px]">
        <div class="absolute left-0 right-0 top-96 -z-[1] mx-auto max-sm:top-[65rem]" style="{{$isMobile ? 'top:66.5rem' : 'top:26rem'}}">
            <img loading="lazy" src="{{assetS3('assets/frontend/images/contact-us/meet-our-bg.jpg')}}" alt="Contact Information" title="Contact Information" class="mx-auto" />
        </div>
        <div class="px-4">
            <div class="mx-auto -mt-[320px] max-w-[1304px]">
                <div class="mx-auto flex max-w-[1104px] overflow-hidden rounded-2xl shadow-[0_10px_20px_-7px_rgba(10,90,200,0.2)] max-[991px]:flex-col">
                    <div class="w-[416px] bg-[url('./images/contact-us/contact-infor-bg.png')] max-[375px]:bg-[url('./images/contact-us/contact-infor-mb-bg.png')] bg-cover bg-center bg-no-repeat p-8 text-white max-lg:px-4 max-lg:py-[30px] max-[991px]:min-h-[275px] max-[991px]:w-full">
                        <h3 class="mb-3 text-headline-2 max-sm:text-headline-2-mb">
                            Contact Information
                        </h3>
                        <span>Our global team is 24/7 support you</span>
                        <div class="mt-10 max-[991px]:mt-5">
                            <a href="mailto:support@gvpcorporation.com" class="mb-4 flex items-center gap-4 text-xl font-medium max-[991px]:text-body-1 max-sm:gap-2">
                                <div class="rounded-xl bg-[rgba(255,255,255,0.7)] p-[6px] max-sm:rounded-lg max-sm:p-1">
                                    <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/email-icon.svg')}}" alt="support@gvpcorporation.com" title="support@gvpcorporation.com" class="block max-sm:h-4 max-sm:w-4" />
                                </div>
                                support@gvpcorporation.com
                            </a>
                            <div class="max-[991px]:flex max-[991px]:gap-4">
                                <div class="flex flex-wrap">
                                    @if(isset($list_site_contact_information['contact_us_left']))
                                        @foreach($list_site_contact_information['contact_us_left'] as $item)
                                            <a style="{{$isMobile ? 'width:50%;padding-right:16px;letter-spacing:-0.9px;' : 'width:100%'}}" href="{{$item['contact_href']}}" class="mb-4 flex items-center gap-4 text-xl font-medium max-[991px]:mb-[14px] max-[991px]:text-body-1 max-sm:gap-2 max-sm:gap-2">
                                                <div class="rounded-xl bg-[rgba(255,255,255,0.7)] p-[6px] max-sm:rounded-lg max-sm:p-1">
                                                    <img loading="lazy" width="24" height="24px" src="{{$item['contact_image']}}" alt="{{$item['contact_value']}}" title="{{$item['contact_value']}}" class="block max-sm:h-4 max-sm:w-4" />
                                                </div>
                                                {{$item['contact_value']}}
                                            </a>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex-1 bg-white p-8 max-lg:px-4 max-lg:py-6">
                        <?php if (isset($message['success'])) { ?>
                        <div class="alert alert-success">
                            <?= $message['success']; ?>
                        </div>
                        <?php } ?>
                        <?php if (isset($message['error']) || isset($message['captcha'])) { ?>
                        <div class="alert alert-danger">
                            <?php
                            echo isset($message['error']) ? $message['error'] : '';
                            echo isset($message['captcha']) ? $message['captcha'] : '';
                            ?>
                        </div>
                        <?php } ?>
                        <form id="contact-form" name="contact-form" method="post" action="/contact-us" enctype="multipart/form-data">
                            <div class="flex gap-6 max-lg:gap-4 max-sm:flex-col">
                                <div class="flex-1">
                                    <label class="mb-2 block text-body-2 text-color-text font-medium">Your Name <span style="color:red">*</span></label>
                                    <div class="relative text-body-2">
                                        <div class="absolute left-px top-1/2 flex h-full w-[90px] -translate-y-1/2 items-center">
                                            <select id="txtNameTitle" name="txtNameTitle" class="w-[100px]">
                                                <option></option>
                                                <option>Mr</option>
                                                <option>Mrs</option>
                                                <option>Ms</option>
                                            </select>
                                        </div>
                                        <div class="absolute left-[91px] top-1/2 h-6 w-px -translate-y-1/2 bg-[rgba(228,233,241,1)]"></div>
                                        <input type="text" placeholder="Type Your Name" id="txtName" name="txtName" class="w-full rounded-xl border border-solid border-[rgba(181,195,216,1)] p-[11px] pl-[102px] focus-visible:outline focus-visible:outline-1 focus-visible:outline-[rgba(10,90,200,1)]" />
                                    </div>
                                    <span class="text-red text-body-2 msg-name"></span>
                                </div>
                                <div class="flex-1">
                                    <label class="mb-2 block text-body-2 text-color-text font-medium">Your Email <span style="color:red">*</span></label>
                                    <input id="txtEmail" name="txtEmail" type="text" placeholder="Type your email" class="h-11 w-full rounded-xl border border-solid border-[rgba(181,195,216,1)] p-3 text-body-2 focus-visible:outline focus-visible:outline-1 focus-visible:outline-[rgba(10,90,200,1)]" />
                                    <span class="text-red text-body-2 msg-email"></span>
                                </div>
                            </div>
                            <div class="mt-6 flex gap-6 max-lg:mt-4 max-lg:gap-4 max-sm:flex-col">
                                <div class="custome-phone-country txt-phone-1 flex-1">
                                    <label class="mb-2 block text-body-2 text-color-text font-medium">Your Phone Number <span style="color:red">*</span></label>
                                    <input class="h-11 w-full rounded-xl border border-solid border-[rgba(181,195,216,1)] text-body-2 focus-visible:outline focus-visible:outline-1 focus-visible:outline-[rgba(10,90,200,1)]" type="tel"
                                           id="txtPhone" name="txtPhone" placeholder="E.g. 0123456789" maxlength="20" onkeyup="this.value = this.value.replace(/[^0-9+]/g, '');" />
                                    <input type="hidden" name="txt_iso2" id="txt_iso2" value="" />
                                    <input type="hidden" name="txt_phone_number" id="txt_phone_number" value="">
                                    <span class="text-red text-body-2 msg-phone"></span>
                                </div>
                                <div class="flex-1">
                                    <label class="mb-2 block text-body-2 text-color-text font-medium">Communication Channel <span style="color:red">*</span></label>
                                    <div class="position-relative">
                                        <select name="communication_chanel" id="communication_chanel">
                                            <option value="" data-communication-channel-type=""></option>
                                            @php echo isset($htmlCommunicationChannel) ? $htmlCommunicationChannel : '' @endphp
                                        </select>
                                        <input type="hidden" name="txtCommunicationChannelType" id="txtCommunicationChannelType">
                                    </div>
                                    <span class="text-red text-body-2 msg-communication-channel"></span>
                                </div>
                            </div>
                            <div class="flex mt-6 gap-6 max-lg:gap-4 max-sm:flex-col" data-bind="visible: typeOfCommunicationChannel() != ''">
                                <div class="flex-1" data-bind="visible: typeOfCommunicationChannel() == '{{config('generate.visa_communication_channel.TYPE_OTHER')}}'">
                                    <div class="form-group">
                                        <label class="mb-2 block text-body-2 text-color-text font-medium">{!! getCache('txt_other_channel') !!} <span style="color:red">*</span></label>
                                        <input type="text" maxlength="255" name="txtCommunicationChannelOther" id="txtCommunicationChannelOther" placeholder="{!! getCache('txt_other_channel') !!}"
                                               class="h-11 w-full rounded-xl border border-solid border-[rgba(181,195,216,1)] p-3 text-body-2 focus-visible:outline focus-visible:outline-1 focus-visible:outline-[rgba(10,90,200,1)]" />
                                        <span class="text-red text-body-2 msg-communication-channel-other"></span>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="form-group">
                                        <div data-bind="visible: typeOfCommunicationChannel() == '{{config('generate.visa_communication_channel.TYPE_PHONE')}}'">
                                            <label class="mb-2 block text-body-2 text-color-text font-medium" for="f_tel">Your Phone Number <span style="color:red">*</span></label>
                                            <div class="custome-phone-country txt-phone-2">
                                                <input id="txtCommunicationChannelNumber" type="tel" name="txtCommunicationChannelNumber" placeholder="E.g. 0123456789" maxlength="20" onkeyup="this.value = this.value.replace(/[^0-9+]/g, '');"
                                                       class="h-11 w-full rounded-xl border border-solid border-[rgba(181,195,216,1)] text-body-2 focus-visible:outline focus-visible:outline-1 focus-visible:outline-[rgba(10,90,200,1)]" />
                                                <input type="hidden" name="txtPhoneIso2CommunicationChannel" id="txtPhoneIso2CommunicationChannel" />
                                                <input type="hidden" name="txtPhoneNumberCommunicationChannel" id="txtPhoneNumberCommunicationChannel" />
                                            </div>
                                        </div>
                                        <div data-bind="visible: typeOfCommunicationChannel() != '{{config('generate.visa_communication_channel.TYPE_PHONE')}}'">
                                            <label class="mb-2 block text-body-2 text-color-text font-medium">{!! getCache('lbl_ID') !!} <span style="color:red">*</span></label>
                                            <input type="text" maxlength="255" name="txtCommunicationChannelID" id="txtCommunicationChannelID" placeholder="{!! getCache('lbl_ID') !!}"
                                                   class="h-11 w-full rounded-xl border border-solid border-[rgba(181,195,216,1)] p-3 text-body-2 focus-visible:outline focus-visible:outline-1 focus-visible:outline-[rgba(10,90,200,1)]" />
                                        </div>
                                        <span class="text-red text-body-2 msg-phone-communication"></span>
                                        <span class="text-red text-body-2 msg-communication-id"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex gap-6 max-lg:mt-4 max-lg:gap-4 max-sm:flex-col">
                                <div class="flex-1">
                                    <label class="mb-2 block text-body-2 text-color-text font-medium">Country You Care About <span style="color:red">*</span></label>
                                    <select name="txtCountry" id="txtCountry">
                                        <option></option>
                                        @foreach($list_country as $key => $country)
                                            <option value="{{$country->country_code}}">{{$country->country_name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-red text-body-2 msg-country"></span>
                                </div>
                                <div class="flex-1">
                                    <label class="mb-2 block text-body-2 text-color-text font-medium">Your Inquiries <span style="color:red">*</span></label>
                                    <select name="txtInquiries" id="txtInquiries">
                                        <option></option>
                                        @foreach($services_type_child as $item)
                                            <option value="{{$item->type_id}}">{{$item->type_name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-red text-body-2 msg-inquiries"></span>
                                </div>
                            </div>
                            <div class="mt-6 flex max-lg:mt-4 max-lg:gap-4">
                                <div class="flex-1">
                                    <label class="mb-2 block text-body-2 text-color-text font-medium">Your Message <span style="color:red">*</span></label>
                                    <textarea rows="4" name="txtMessage" id="txtMessage" placeholder="Tell us about your story" class="block w-full rounded-xl border border-solid border-[rgba(181,195,216,1)] px-3 pb-1 pt-3 text-body-2 focus-visible:outline focus-visible:outline-1 focus-visible:outline-[rgba(10,90,200,1)]"></textarea>
                                    <span class="text-red text-body-2 msg-message"></span>
                                </div>
                            </div>
                            <button name="btnSubmit" type="button" class="mt-8 block h-14 w-[244px] cursor-pointer rounded-xl bg-blue-linear-btn bg-[length:300%_100%] text-lg font-medium text-white duration-300 hover:scale-105 hover:bg-[100%_0] hover:duration-300 max-lg:mt-6 max-md:h-11 max-md:w-[163px] max-md:text-sm max-sm:mx-auto max-sm:w-full">
                                Submit
                            </button>
                            <input type="hidden" id="screen-size" name="screen-size">
                            <input type="hidden" id="browser-size" name="browser-size">
                        </form>
                    </div>
                </div>
                <div class="mt-[100px] max-lg:mt-20" id="list-office">
                    @include('contactus.list-office')
                </div>
            </div>
        </div>
    </section>
</main>
<script>
    commands.push(function () {
        $("#browser-size").attr('value', $(window).width() + ' x ' + $(window).height());
        $("#screen-size").attr('value',screen.width + ' x ' + screen.height);
        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            return $(`<span class="flex gap-2"><img src="${state.element.getAttribute('data-img-src')}" alt="${state.text}" title="${state.text}" />${state.text}</span>`);
        }

        var myIntervalSelect2 = setInterval(function () {
            if($('#scriptLoadSelect2').length > 0) {
                clearInterval(myIntervalSelect2);
                $('#txtCountry').select2({
                    width: "100%",
                    dropdownCssClass: "custome-communication-dropdown",
                    selectionCssClass: "custome-communication-select",
                    placeholder:"{!! getCache('txt_please_select') !!}"
                });
                $('#txtInquiries').select2({
                    width: "100%",
                    dropdownCssClass: "custome-communication-dropdown",
                    selectionCssClass: "custome-communication-select",
                    minimumResultsForSearch: Infinity,
                    placeholder:"{!! getCache('txt_please_select') !!}"
                });
                $("#txtNameTitle").select2({
                    width: "100%",
                    dropdownCssClass: "custome-gender-dropdown",
                    selectionCssClass: "custome-gender-select",
                    minimumResultsForSearch: Infinity,
                    placeholder:"Mr/Mrs"
                });
                $("#communication_chanel").select2({
                    width: "100%",
                    dropdownCssClass: "custome-communication-dropdown",
                    selectionCssClass: "custome-communication-select",
                    minimumResultsForSearch: Infinity,
                    placeholder: "{!! getCache('txt_please_select') !!}",
                    templateResult: formatState,
                    templateSelection: formatState
                });
            }
        }, 2000);

        let isValidNumber = true;
        let isValidCommunicationChannelNumber = true;
        let profileTel = $("input[name=txtPhone]");
        let communicationChannelNumber = $("input[name=txtCommunicationChannelNumber]");
        profileTel.intlTelInput({
            initialCountry: "{{$ipCountryCode}}",
            utilsScript: "{{assetS3('assets/frontend/js/libs/intl-tel-input/utils.js')}}"
        }).then(function () {
            let ele = document.querySelector(".txt-phone-1 .selected-flag");
            let currentCountry = ele.getAttribute("title");
            currentCountry = currentCountry.slice(currentCountry.indexOf("+"));
            let span = document.createElement("span");
            span.classList.add("country-code");
            span.innerHTML = '(' + currentCountry + ')';
            ele.append(span);
        });
        profileTel.blur(function() {
            let phone_number = profileTel.intlTelInput('getNumber');
            $('input[name=txtPhone]').val(phone_number);
            $('#txt_phone_number').val(phone_number);
            isValidNumber = profileTel.intlTelInput('isValidNumber');
            let country_data = profileTel.intlTelInput('getSelectedCountryData');
            $('input[name=txt_iso2]').val(country_data.iso2);
            $('input[name=txtCommunicationChannelNumber]').val(profileTel.val());
            $('input[name=txtPhoneNumberCommunicationChannel]').val(phone_number);
            $('input[name=txtPhoneIso2CommunicationChannel]').val(country_data.iso2);
            communicationChannelNumber.intlTelInput('destroy').intlTelInput({
                initialCountry: country_data.iso2,
                formatOnDisplay: false
            }).then(function () {
                let ele = document.querySelector(".txt-phone-2 .selected-flag");
                let currentCountry = ele.getAttribute("title");
                currentCountry = currentCountry.slice(currentCountry.indexOf("+"));
                let span = document.createElement("span");
                span.classList.add("country-code");
                span.innerHTML = '(' + currentCountry + ')';
                ele.append(span);
            });
            communicationChannelNumber.trigger('blur');
        });
        profileTel.on("countrychange", function (e, c) {
            let ele = document.querySelector(".selected-flag");
            if (!(ele.querySelector(".country-code") === null)) {
                if (c.dialCode !== undefined) {
                    ele.querySelector(".country-code").innerHTML = "(+" + c.dialCode + ")";
                } else {
                    ele.querySelector(".country-code").innerHTML = "???";
                }
            }
        });
        communicationChannelNumber.intlTelInput({
            autoPlaceholder: "off",
            initialCountry: "{{$ipCountryCode}}",
            formatOnDisplay: true,
            utilsScript: "{{assetS3('assets/frontend/js/libs/intl-tel-input/utils.js')}}"
        }).then(function () {
            let ele = document.querySelector(".txt-phone-2 .selected-flag");
            let currentCountry = ele.getAttribute("title");
            currentCountry = currentCountry.slice(currentCountry.indexOf("+"));
            let span = document.createElement("span");
            span.classList.add("country-code");
            span.innerHTML = '(' + currentCountry + ')';
            ele.append(span);
        });
        communicationChannelNumber.blur(function() {
            communicationChannelNumber.val(communicationChannelNumber.val().replaceAll(' ', ''));
            let phone_number_communication = communicationChannelNumber.intlTelInput('getNumber');
            $('input[name=txtPhoneNumberCommunicationChannel]').val(phone_number_communication);
            isValidCommunicationChannelNumber = communicationChannelNumber.intlTelInput('isValidNumber');
            let country_data_communication = communicationChannelNumber.intlTelInput('getSelectedCountryData');
            $('input[name=txtPhoneIso2CommunicationChannel]').val(country_data_communication.iso2);
        });
        communicationChannelNumber.on("countrychange", function (e, c) {
            let ele = document.querySelector(".txt-phone-2 .selected-flag");
            if (!(ele.querySelector(".country-code") === null)) {
                if (c.dialCode !== undefined) {
                    ele.querySelector(".country-code").innerHTML = "(+" + c.dialCode + ")";
                } else {
                    ele.querySelector(".country-code").innerHTML = "???";
                }
            }
        });

        $('button[name=btnSubmit]').click(function (event) {
            var valid = true;

            /* Name And Title */
            if ($('input[name=txtName]').val() == '') {
                valid = false;
                $('.msg-name').text('{!! getCache('txt_please_enter_full_name') !!}');
                $('input[name=txtName]').addClass("has-error");
            } else {
                if ($('select[name=txtNameTitle]').val() == '') {
                    valid = false;
                    $('.msg-name').text('{!! getCache('txt_please_select_your_title') !!}');
                    $('input[name=txtName]').addClass("has-error");
                } else {
                    $('.msg-name').text('');
                    $('input[name=txtName]').removeClass("has-error");
                }
            }

            /* Email */
            if ($('input[name=txtEmail]').val() == '') {
                valid = false;
                $('.msg-email').text('{!! getCache('txt_please_enter_your_email') !!}');
                $('input[name=txtEmail]').addClass("has-error");
            } else if (!LValidator.validEmail($('input[name=txtEmail]').val())) {
                valid = false;
                $('.msg-email').text('{!! getCache('txt_email_not_valid') !!}');
                $('input[name=txtEmail]').addClass("has-error");
            } else {
                $('.msg-email').text('');
                $('input[name=txtEmail]').removeClass("has-error");
            }

            /* Phone Number */
            if ($('input[name=txtPhone]').val() == '') {
                valid = false;
                $('.msg-phone').text('{!! getCache('txt_please_enter_phone_number') !!}');
                $('input[name=txtPhone]').addClass("has-error");
            } else if (!isValidNumber) {
                valid = false;
                $('.msg-phone').text('{!! getCache('txt_please_enter_valid_number') !!}');
                $('input[name=txtPhone]').addClass("has-error");
            } else {
                $('.msg-phone').text('');
                $('input[name=txtPhone]').removeClass("has-error");
            }

            /* Communication channel */
            if ($('#communication_chanel').val() == 0) {
                valid = false;
                $('.msg-communication-channel').text('{!! getCache('txt_please_select_your_communication') !!}');
                $('#communication_chanel').parent().find('.select2-selection--single').addClass("has-error");
            } else {
                $('.msg-communication-channel').text('');
                $('#communication_chanel').parent().find('.select2-selection--single').removeClass("has-error");
            }
            if (formVM.typeOfCommunicationChannel() == '{{config('generate.visa_communication_channel.TYPE_PHONE')}}') {
                if ($('input[name=txtCommunicationChannelNumber]').val() == '') {
                    valid = false;
                    $('.msg-phone-communication').text('{!! getCache('txt_please_enter_phone_number') !!}');
                    $('input[name=txtCommunicationChannelNumber]').addClass("has-error");
                } else if (!isValidCommunicationChannelNumber) {
                    valid = false;
                    $('.msg-phone-communication').text('{!! getCache('txt_please_enter_valid_number') !!}');
                    $('input[name=txtCommunicationChannelNumber]').addClass("has-error");
                } else {
                    $('.msg-phone-communication').text('');
                    $('input[name=txtCommunicationChannelNumber]').removeClass("has-error");
                }
            }
            if (formVM.typeOfCommunicationChannel() == '{{config('generate.visa_communication_channel.TYPE_TEXT')}}') {
                if ($('input[name=txtCommunicationChannelID]').val() == '') {
                    valid = false;
                    $('.msg-communication-id').text('{!! getCache('txt_please_enter_id') !!}');
                    $('input[name=txtCommunicationChannelID]').addClass("has-error");
                } else {
                    $('.msg-communication-id').text('');
                    $('input[name=txtCommunicationChannelID]').removeClass("has-error");
                }
            }
            if (formVM.typeOfCommunicationChannel() == '{{config('generate.visa_communication_channel.TYPE_OTHER')}}') {
                if ($('input[name=txtCommunicationChannelID]').val() == '') {
                    valid = false;
                    $('.msg-communication-id').text('{!! getCache('txt_please_enter_id') !!}');
                    $('input[name=txtCommunicationChannelID]').addClass("has-error");
                } else {
                    $('.msg-communication-id').text('');
                    $('input[name=txtCommunicationChannelID]').removeClass("has-error");
                }

                if ($('input[name=txtCommunicationChannelOther]').val() == '') {
                    valid = false;
                    $('.msg-communication-channel-other').text('{!! getCache('txt_please_enter_channel_other') !!}');
                    $('input[name=txtCommunicationChannelOther]').addClass("has-error");
                } else {
                    $('.msg-communication-channel-other').text('');
                    $('input[name=txtCommunicationChannelOther]').removeClass("has-error");
                }
            }

            /* Country */
            if ($('#txtCountry').val() == 0) {
                valid = false;
                $('.msg-country').text('{!! getCache('txt_please_select_your_country') !!}');
                $('#txtCountry').parent().find('.select2-selection--single').addClass("has-error");
            } else {
                $('.msg-country').text('');
                $('#txtCountry').parent().find('.select2-selection--single').removeClass("has-error");
            }

            /* Inquiries */
            if ($('#txtInquiries').val() == 0) {
                valid = false;
                $('.msg-inquiries').text('{!! getCache('txt_please_select_your_inquiries') !!}');
                $('#txtInquiries').parent().find('.select2-selection--single').addClass("has-error");
            } else {
                $('.msg-inquiries').text('');
                $('#txtInquiries').parent().find('.select2-selection--single').removeClass("has-error");
            }

            /* Message */
            if ($('textarea[name=txtMessage]').val() == '') {
                valid = false;
                $('.msg-message').text('{!! getCache('txt_please_enter_your_message') !!}');
                $('textarea[name=txtMessage]').addClass("has-error");
            } else {
                $('.msg-message').text('');
                $('textarea[name=txtMessage]').removeClass("has-error");
            }

            if (!valid) {
                event.preventDefault();
            } else {
                var recapchaKey = "{{config('generate.recaptcha_sitekey_enterprise')}}";
                grecaptcha.enterprise.ready(function() {
                    grecaptcha.enterprise.execute(recapchaKey, {
                        action: 'validate_captcha'}).then(function(token) {
                        $('#contact-form').prepend('<input type="hidden" name="g-recaptcha-response" value="' + token + '">').submit();
                    });
                });
            }
        });
        var communicationChannel = $('#communication_chanel');
        communicationChannel.on("change", function () {
            var self = $(this);
            var cur = self.find("option:selected");
            var type = cur.attr("data-communication-channel-type");
            $('#txtCommunicationChannelType').val(type);
            formVM.typeOfCommunicationChannel(type);
            $('input[name=txtCommunicationChannelID]').val('').removeClass("has-error");
            $('input[name=txtCommunicationChannelNumber]').removeClass("has-error");
            $('input[name=txtCommunicationChannelOther]').val('').removeClass("has-error");
            $('.msg-communication-channel-other').text('');
            $('.msg-communication-id').text('');
            $('.msg-phone-communication').text('');
            $('#txtPhone').trigger('blur');
        });
        function AppViewModel() {
            this.typeOfCommunicationChannel = ko.observable('');
        }
        var formVM = new AppViewModel();
        ko.applyBindings(formVM);
    });
</script>
@include('shared.footer')