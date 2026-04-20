<script type="text/javascript">
    $(document).ready(function() {
        var __pageLoadHideTimeout = null;
        if ($('#loading-bar').length) {
            $('#loading-bar').show();
            __pageLoadHideTimeout = setTimeout(function () {
                $('#loading-bar').hide();
            }, 10000);
        }
        $(window).on('load', function () {
            if (__pageLoadHideTimeout) clearTimeout(__pageLoadHideTimeout);
            $('#loading-bar').hide();
        });
        @if($type == config('generate.type_payment.apply'))
        @php
            $dataLayerProductGovFee['productVisa'] = array();
            $groupFeeAfterDiscount = null;
            if (isset($orderData['rest_data']['totalVisaServices']) && isset($orderData['rest_data']['typeUserRate']) &&
               isset($orderData['rest_data']["promotionValue"]) && isset($orderData['rest_data']["groupValue"]) && $orderData['rest_data']["groupValue"] > 0) {
               $totalVisaServices = $orderData['rest_data']['totalVisaServices'] - $orderData['rest_data']['totalVisaServices'] * $orderData['rest_data']["typeUserRate"] / 100;
               $groupFeeAfterDiscount = round(round($totalVisaServices - round($totalVisaServices * $orderData['rest_data']['promotionPercent'] / 100, 2), 2) / $orderData['rest_data']['groupValue'], 2);
               }
            $dataLayerProductGovFee['productVisa'][] = array(
                'name' => (isset($orderData['visa_type']['name'])) ? $orderData['visa_type']['name'] : "",
                'id' => (isset($orderData['visa_type']['id'])) ? 'Evisa'.$orderData['visa_type']['id'] : "",
                'price' => isset($groupFeeAfterDiscount) ? $groupFeeAfterDiscount : "",
                'category' => 'Apply Visa',
                'variant' => (isset($orderData['port']['port_type_name'])) ? $orderData['port']['port_type_name'] : "",
                'arrival' => (isset($orderData['port']['port_detail']['name'])) ? $orderData['port']['port_detail']['name'] : "",
                'coupon' => (isset($orderData['rest_data']['promotionCode'])) ? $orderData['rest_data']['promotionCode'] : "",
                'typeUser' => (isset($orderData['rest_data']['typeUserName'])) ? $orderData['rest_data']['typeUserName'] : "",
                'quantity' => (isset($orderData['rest_data']['groupValue'])) ? (int)$orderData['rest_data']['groupValue'] : ""
            );
            $dataLayerProductGovFee['productVisa'][] = array(
                'name' => (isset($orderData['processing_time']['name'])) ? ($orderData['processing_time']['name']): "",
                'id' => (isset($orderData['processing_time']['id'])) ? 'Processing'.$orderData['processing_time']['id'] : "",
                'price' => (isset($orderData['processing_time']['fee'])) ? (float)$orderData['processing_time']['fee'] : "",
                'category' => 'Processing',
                'quantity' => (isset($orderData['rest_data']['groupValue'])) ? (int)$orderData['rest_data']['groupValue'] : ""
            );
            if (isset($orderData['applicants'])) {
                foreach ($orderData['applicants'] as $k => $v) {
                    $_member = array(
                        'name'=> 'User Details',
                        'id' => $configData['iso3'].$v['passport'],
                        'price' => (float)$v['government_fee'],
                        'category' => $v['country_name'],
                        'variant' => $v['gender'] == 1 ? 'Male' : 'Female',
                        'metric3' => (int)$v['year'],
                        'quantity' => 1
                    );
                    $dataLayerProductGovFee['productVisa'][] = $_member;
                }
            }
        @endphp
        dataLayer.push(@php echo json_encode($dataLayerProductGovFee) @endphp);
        @endif
        var methodText = 'Credit or Debit Card';
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        $('button[name="continue"]').on('click', function() {
            let selected = $('input[name="radioGroup"]:checked');
            if(selected.length == 0){
                $('#general-message').removeClass("hidden");
                $('#general-message').find("span").html("Please select payment method.");
            }
        });

        $('input[name="radioGroup"]').on('click', function() {
            methodText = $(this).next().first().text().trim();
            currentMethodSelected = $(this).val();
            arrayMethodHideContinueButton = [
                 '{{\App\Utils\GatewayKey::PAYPAL_CHECKOUT}}',
                 '{{\App\Utils\GatewayKey::ADYEN_APPLE_PAY}}',
                 '{{\App\Utils\GatewayKey::ADYEN_GOOGLE_PAY}}',
                 '{{\App\Utils\GatewayKey::AIRWALLEX_APPLE_PAY}}',
                 '{{\App\Utils\GatewayKey::AIRWALLEX_GOOGLE_PAY}}',
                 '{{\App\Utils\GatewayKey::PAYPAL_SMART_BUTTON}}',
                 '{{\App\Utils\GatewayKey::PAYPAL_GOOGLE_PAY}}',
                 '{{\App\Utils\GatewayKey::PAYPAL_APPLE_PAY}}',
                 '{{\App\Utils\GatewayKey::TAZAPAY}}'
                ];

            if(arrayMethodHideContinueButton.includes(currentMethodSelected)){                
                $('#btn-continue').hide();
                $('#btn-continue').prop('disabled', true);
            }else{
                $('#btn-continue').show();
                $('#btn-continue').prop('disabled', false);
            }

            @if($type == config('generate.type_payment.apply'))
            @php
                   $dataLayerGA4 = [];
                   $dataLayerGA4[] = [
                       'item_id' => (isset($orderData['visa_type']['id'])) ? 'Evisa'.$orderData['visa_type']['id'] : "",
                       'item_name' => (isset($orderData['visa_type']['name'])) ? $orderData['visa_type']['name'] : "",
                       'price' => isset($groupFeeAfterDiscount) ? $groupFeeAfterDiscount : "",
                       'quantity' => (isset($orderData['rest_data']['groupValue'])) ? (int)$orderData['rest_data']['groupValue'] : "",
                       'item_brand' => "GIS-".str_replace(' ', '', strtolower($configData['site_name'])),
                       'item_category' => "Visa Service Fees"
                   ];
                   $dataLayerGA4[] = [
                        'item_id' => (isset($orderData['processing_time']['id'])) ? 'Processing'.$orderData['processing_time']['id'] : "",
                        'item_name' => (isset($orderData['processing_time']['name'])) ? ($orderData['processing_time']['name']): "",
                        'price' => (isset($orderData['processing_time']['fee'])) ? (float)$orderData['processing_time']['fee'] : "",
                        'quantity' => (isset($orderData['rest_data']['groupValue'])) ? (int)$orderData['rest_data']['groupValue'] : "",
                        'item_brand' => "GIS-".str_replace(' ', '', strtolower($configData['site_name'])),
                        'item_category' => "Visa Service Fees"
                  ];
                  foreach ($orderData['applicants'] as $item) {
                        $dataLayerGA4[] = [
                            'item_name' => 'User GOV',
                            'item_id' => 'user-gov',
                            'price' => (float)$item['government_fee'],
                            'item_brand' => "GIS-".str_replace(' ', '', strtolower($configData['site_name'])),
                            'item_category' => "Government Fee",
                            'item_variant' => $orderData['visa_type']['name'].'_'.$item['country_name'],
                            'quantity' => 1
                        ];
                  }
                  foreach ($orderData['visa_extra_service'] as $item) {
                        $dataLayerGA4[] = [
                             'item_id' => 'ExtraService'.$item['id'],
                             'item_name' => $item['name'],
                             'price' => $item['price'],
                             'item_brand' => "GIS-".str_replace(' ', '', strtolower($configData['site_name'])),
                             'item_category' => "Helpful Service",
                             'quantity' => (isset($orderData['rest_data']['groupValue'])) ? (int)$orderData['rest_data']['groupValue'] : "",
                        ];
                  }
                  if(isset($orderData['insurrance']) && $orderData['insurrance']) {
                        $dataLayerGA4[] = [
                             'item_id'       => "ExtraService1",
                             'item_name'     => "Travel Insurance",
                             'price'         => isset($orderData['insurranceFee']) ? $orderData['insurranceFee'] : 0,
                             'item_brand' => "GIS-".str_replace(' ', '', strtolower($configData['site_name'])),
                             'item_category' => "Helpful Service",
                             'quantity'      => (isset($orderData['rest_data']['groupValue'])) ? (int)$orderData['rest_data']['groupValue'] : ""
                        ];
                  }
            @endphp
            dataLayer.push({
                event: "add_payment_info",
                hashedUserData: {
                    sha256_email_address: '{{hash('sha256', preg_replace('/\s+/', '', strtolower($user_email)))}}',
                    sha256_phone_number: '{{hash('sha256', $user_telapi_international_format)}}'
                },
                dynx_userID: '{{$user_id}}',
                client_id: '{{$configData['user_ga_client_id']}}',
                dynx_userIp : '{{$_SERVER['REMOTE_ADDR']}}',
                email: '{{$user_email}}',
                phone_number: '{{$user_telapi_international_format}}',
                @php echo $configData['datalayer_ga4_key'] @endphp: {
                    currency: "USD",
                    payment_type: methodText,
                    items: @php echo json_encode($dataLayerGA4) @endphp
                }
            });
            @endif
            showForm();
        });

        $(".close-icon").on("click", function(e) {
            $('#popupContent').removeClass("open");
            if (window.innerWidth < 1024) {
                if (!$('#popupContent').hasClass("open")) {
                    $('#popupContent').css("display", "none");
                    $('#orderSummaryWrap').css("height", "unset");
                    $('#orderSummary').removeClass("pb-[15px]").removeClass("pl-[40px]");
                    $('#orderSummary').find("span").removeClass("flex-1");
                    $('#orderSummary').find(".arrow-top").css("display", "block");
                    $(this).css("display", "none");
                }
            }
        });

        window.onload = function() {
            showForm();
        };

        function showForm() {
            var selected = $('input[name="radioGroup"]:checked');
            var selectedValue = selected.val();

            if(selectedValue){
                var parentDiv = selected.parent();

                $('.radioButton').css('border-color', borderDefaultColor);
                parentDiv.css('border-color', borderSelectedColor);

                var divContentId = '#content_'+selectedValue
                $('.collapse-content').hide();
                $(divContentId).show();

                $('div[name="method_description"]').addClass("hidden");
                var methodDes = '#method_description_'+selectedValue;
                $(methodDes).removeClass('hidden');
                $('.error_input').html('');

                $('#general-message').addClass("hidden");
                $('#general-message').find("span").html("");
            }
        }

        tippy('[name="summary-tooltip-cvv"]', {
            content: `<div class="p-[10px]">
                      <h3 class=" font-bold text-base leading-5 mb-[15px]">
                        What is a Credit card Verification Value number
                        (CVV/CVC)?
                      </h3>
                      <p class="text-xs  leading-[18px]">
                        The Credit card Verification Value is a security
                        feature which appears on every credit card. This
                        number is used in order to ascertain the identity
                        and to prevent fraud. It is located on the back
                        panel of your card.
                      </p>
                      <br />
                      <h3 class=" font-bold text-base leading-5 mb-[15px]">
                        Where can I find the Credit card Verification Value
                        number (CVV/CVC)?
                      </h3>
                      <p class="text-xs  leading-[18px]">
                        They are the last 3 digits in the signature box on
                        the card's back panel.
                      </p>
                      <br/>
                      <img class="rounded-xl" alt="CVV" src="https://d3kly9zxll5iq0.cloudfront.net/uploads/1428984239-visa_mastercard_cvv.png"/>&nbsp;
                   </div>`,
            allowHTML: true,
            placement: "auto",
        });
    });
</script>
