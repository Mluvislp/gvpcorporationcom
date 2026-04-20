<?php

namespace App\Repositories;

use App\Models\VietNamVisaCorp\UserVietnam;
use App\Models\VisaCorp\ProductProcessingFee;
use App\Models\VisaCorp\User;
use App\Models\VisaCorp\VisaCommunicationChannel;
use App\Models\VisaFeeExtraService;
use App\Models\VisaFeeItem;
use App\Models\VisaOrder;
use App\Models\VisaOrderDetail;
use App\Models\VisaRecepit;
use App\Models\VisaProcessingFee;
use App\Models\VisaProcessingVisaType;
use App\Traits\DateTimeTrait;
use Illuminate\Support\Facades\DB;

class OrderRepository
{
    use DateTimeTrait;
    const WEEKEND_DAY_CODE = [0,6];

    public function checkOrderForToken($site_id, $order_id, $total){
        $order = VisaOrder::on(ReturnConnect($site_id))
                                  ->where('order_id', $order_id)
                                  ->where('order_status', 'Pending')
                                  ->first();

        if(!$order) return false;

        if(session()->has('processing_popup_shown')) {
            session()->forget('processing_popup_shown');
        }

        if(isset($order->order_change_processing) && $order->order_change_processing == VisaOrder::CHANGE_PROCESSING_CHANGED) {
            session(['processing_popup_shown' => true]);
        }

        if($order->order_total == $total) return true ;

        return false;
    }

    public function checkOrderIsAdmin($site_id, $order_id){
        $order = VisaOrder::on(ReturnConnect($site_id))
                          ->where('order_id', $order_id)
                          ->where('order_status', 'Pending')
                          ->with('user')
                          ->first();

        if(!$order) return false;

        if(!existAndNotEmptyObj($order, 'user')){
            if(!existAndNotEmptyObj($order->user , 'user_email')){
                return false;
            }
        }

        if (in_array($order->user->user_email, config('generate.admin_email'))) {
            return true;
        }

        return false;
    }

    public function getOrderUserEmail($site_id, $order_id){
        $order = VisaOrder::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->with('user')
            ->first();

        if(!$order) return false;

        if(!existAndNotEmptyObj($order, 'user')){
            if(!existAndNotEmptyObj($order->user , 'user_email')){
                return false;
            }
        }

        return $order->user->user_email;
    }

    public function getOrderUserInfor($site_id, $order_id){
        $order = VisaOrder::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->first();

        $user = false;
        if($order) {
            if(CheckIsVietNamVisaCorp($site_id)) {
                $user = UserVietnam::where('user_id', $order->order_user_id)->first();
            } else {
                $user = User::where('user_id', $order->order_user_id)->first();
            }
        }

        return $user;
    }

    public function setViewedStep4($site_id, $order_id){
        return VisaOrder::on(ReturnConnect($site_id))
                          ->where('order_id', $order_id)
                          ->update([
                              'order_isviewed_step4' => config('generate.order.viewed')
                          ]);

    }

    public function getUserId($site_id, $order_id){
        $payment = VisaOrder::on(ReturnConnect($site_id))->where('order_id', $order_id)->first();
        return $payment ? $payment->order_user_id : false;
    }

    public function getUserEmail($site_id, $order_id){
        $payment = VisaOrder::on(ReturnConnect($site_id))->where('order_id', $order_id)->first();
        if($payment) {
            if(CheckIsVietNamVisaCorp($site_id)) {
                $user = UserVietnam::where('user_id', $payment->order_user_id)->first();
            } else {
                $user = User::where('user_id', $payment->order_user_id)->first();
            }
        }
        if($user) {
            return $user->user_email;
        } else {
            return '';
        }
    }

    public function getUserTelapiInternationalFormat($site_id, $order_id){
        $payment = VisaOrder::on(ReturnConnect($site_id))->where('order_id', $order_id)->first();
        if($payment) {
            if(CheckIsVietNamVisaCorp($site_id)) {
                $user = UserVietnam::where('user_id', $payment->order_user_id)->first();
            } else {
                $user = User::where('user_id', $payment->order_user_id)->first();
            }
        }
        if($user) {
            return $user->user_telapi_international_format;
        } else {
            return '';
        }
    }

    public function findOrderById($site_info, $order_id)
    {
        $query = VisaOrder::on($site_info['connect'])->where( 'order_id' , $order_id );
        $order = $query->first();

        if($order) return $order;

        return false;
    }

    public function updateOrderStatus($site_info, $order_id, $status, $other_data_update = [])
    {
        $query = VisaOrder::on($site_info['connect'])->where( 'order_id' , $order_id )->first();

        if($query) {
            $dataUpdate = [ 'order_status' => $status ];

            if(!empty($other_data_update)){
                $dataUpdate = array_merge($dataUpdate, $other_data_update);
            }

            return $query->update($dataUpdate);
        } else {
            return false;
        }
    }

    public function createReceipt($site_info, $data){
        foreach ($data as $col => $val){
            if(!CheckExistColumn($site_info['id'], (new VisaRecepit())->getTable(), $col)){
                unset($data[$col]);
            }
        }

        return  VisaRecepit::on($site_info['connect'])->insertGetId($data);
    }


    public function checkExistReceipt($site_info, $order_id){
        $findReceipt = VisaRecepit::on($site_info['connect'])->where('receipt_order_id', $order_id)->first();

        if($findReceipt) return true;

        return false;
    }

    public function generateSessionApply($site_id, $order_id){
        $order = VisaOrder::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_status', '!=', VisaOrder::STATUS_SUCCESS)
            ->first();

        if($order) {
            $salesforce_log = json_decode($order->order_salesforce_log);
            $isOrderUpdateArrivalDateCRM = false;
            if($salesforce_log) {
                $isOrderUpdateArrivalDateCRM = true;
            }

            /* Create Order Session Data */
            $applyVisaSessionData                    = array();
            $applyVisaSessionData['orderID']         = $order->order_id;
            $applyVisaSessionData['orderInsertTime'] = (int)$order->order_register_date;

            /* Validate Type User */
            $user = UserRepository::findByIDAndActive($order->order_user_id, $site_id);
            if(!$user) {
                return ['status' => false, 'message' => 'User is not active'];
            }
            $typeUser = TypeUserRepository::findByID($user->user_type);

            $applyVisaSessionData["typeUserID"]             = ($typeUser ? $typeUser->typeuser_id : 0);
            $applyVisaSessionData["typeUserName"]           = ($typeUser ? $typeUser->typeuser_name : "");
            $applyVisaSessionData["typeUserRate"]           = ($typeUser ? $typeUser->typeuser_rate : 0);
            $applyVisaSessionData["userNotLoginID"]         = $user->user_id;
            $applyVisaSessionData["userNotLoginName"]       = $user->user_name;
            $applyVisaSessionData["userNotLoginInsertTime"] = $user->user_insert_time;
            $applyVisaSessionData["userEmailApply"]         = $user->user_email;
            $applyVisaSessionData["userPhoneApply"]         = $user->user_telapi_international_format;

            if ($order->order_user_disrate != $applyVisaSessionData["typeUserRate"]) {
                return ['status' => false, 'message' => 'Type User Rate is not valid'];
            }
            /* End Validate Type User */

            /* Validate Communication Channel User */
            $userCommunication = CommunicationChannelRepository::findUserCommunicationChannelByID($site_id, $order->order_communication_id);

            if($userCommunication) {
                $applyVisaSessionData["userCommunicationID"]            = $userCommunication->communication_id;
                $applyVisaSessionData["userCommunicationChannel"]       = $userCommunication->communication_user_communication_channel_id;
                $applyVisaSessionData["userCommunicationChannelID"]     = $userCommunication->communication_user_communication_channel_number;
                $applyVisaSessionData["userCommunicationChannelOther"]  = $userCommunication->communication_user_communication_channel_name;
                $applyVisaSessionData['userEmailApply2']                = $userCommunication->communication_user_email_2;
                $applyVisaSessionData['userPhoneApply2']                = $userCommunication->communication_user_phone_2;
                $communication = CommunicationChannelRepository::findCommunicationChannelByID($userCommunication->communication_user_communication_channel_id);
                if($communication) {
                    $applyVisaSessionData["userCommunicationChannelType"]   = $communication->communication_channel_name;
                    $applyVisaSessionData["userCommunicationChannelNumber"] = (
                        $communication->communication_channel_type == VisaCommunicationChannel::TYPE_PHONE ?
                            $userCommunication->communication_user_communication_channel_number :
                            ''
                    );
                }
            }
            /* End Validate Communication Channel User */

            /* Validate Group VisaType, GroupApplicant, Port, Car, ... */
            $feeItems = FeeItemRepository::findAllFeeItem($site_id);
            $groupServices = $this->group($feeItems);
            /* Validate Group Applicants */
            $groupIDs = "";
            foreach ($groupServices['GroupApplicant'] as $s) {
                if (!empty($groupIDs)) $groupIDs .= ",";
                $groupIDs .= $s['item_id'];
                if ($s['item_value'] == 1) {
                    $oneApplicantID = $s['item_id'];
                }
            }

            $applyVisaSessionData['groupIDs'] = $groupIDs;
            $applyVisaSessionData['groupApplicants'] = $groupServices['GroupApplicant'];
            /* Start Load Group Of Applicants */
            $applyVisaSessionData['groupID'] = $order->order_group_id;
            $loadGroup = $groupServices['GroupApplicant'][$order->order_group_id];

            if (!$loadGroup) {
                return ['status' => false, 'message' => 'Group ID is not valid'];
            } else {
                $applyVisaSessionData['groupName'] = $loadGroup['item_name'];
                $applyVisaSessionData['groupValue'] = $order->order_group_value;
            }
            /* End Load Group Of Applicants */

            $isTextInsurance = CheckTextInsurance($site_id);

            /* Start Load Extra Service */
            $arrayExtraService = array();
            $applyVisaSessionData['insurranceTotalFee'] = 0;
            if($order->order_insurrance_fee > 0) {
                $item = array();
                $item['item_id'] = 1;
                $item['item_name'] = 'Travel Insurance';
                $item['item_price'] = $order->order_insurrance_fee;
                $item['item_listed_price'] = 119;
                $item['item_check'] = true;
                $applyVisaSessionData['insurranceDefaultFee'] = 299;
                $applyVisaSessionData['insurranceListedFee']  = 119;
                $applyVisaSessionData['insurrance']           = 1;
                $applyVisaSessionData['insurranceFee']        = $order->order_insurrance_fee;
                $applyVisaSessionData['insurranceTotalFee']   = $order->order_insurrance_fee * $order->order_group_value;
            } else if (CheckExistTable($site_id, 'visa_order_detail')) {
                if(CheckExistColumn($site_id, 'visa_order_detail', 'order_service_type')) {
                    $listLoadOrderDetail = VisaOrderDetail::on(ReturnConnect($site_id))->where('order_id', $order_id)->where('order_service_type', 'ExtraService')->get();
                } else {
                    $listLoadOrderDetail = VisaOrderDetail::on(ReturnConnect($site_id))->where('order_id', $order_id)->get();
                }
                $listLoadExtraService = array();

                foreach ($listLoadOrderDetail as $item) {
                    array_push($listLoadExtraService, $item->order_fee_item_id);
                }
                $extraService = FeeItemRepository::findByType($site_id, VisaFeeItem::TYPE_EXTRASERVICE);

                foreach ($extraService as $itemExtraService) {
                    $item = array();
                    $item['item_id'] = $itemExtraService->item_id;
                    $item['item_name'] = $itemExtraService->item_name;
                    $item['item_price'] = (float)$itemExtraService->item_price;
                    $item['item_listed_price'] = (float)$itemExtraService->item_listed_price;
                    if(in_array($itemExtraService->item_id, $listLoadExtraService)) {
                        $item['item_check'] = true;
                    } else {
                        $item['item_check'] = false;
                    }
                    array_push($arrayExtraService, $item);
                }
            }
            $applyVisaSessionData['listExtraServices'] = $arrayExtraService;
            /* End Load Extra Service*/

            /* Start Load Visa Type */
            $applyVisaSessionData['visaTypeID'] = $order->order_type_visa_id;

            if(!isset($groupServices['VisaType'][$order->order_type_visa_id])) {
                return ['status' => false, 'message' => 'Visa Type is not valid'];
            }

            $loadVisaType = $groupServices['VisaType'][$order->order_type_visa_id];

            if (!$loadVisaType) {
                return ['status' => false, 'message' => 'Visa Type is not valid'];
            } else {
                $applyVisaSessionData['visaTypeName']           = $loadVisaType['item_name'];
                $applyVisaSessionData['visaTypeDescription']    = $loadVisaType['item_description'];
                /* Package Services */
                $applyVisaSessionData['visaTypePackageFee']     = $order->order_package_fee;
                $applyVisaSessionData['visaTypeTransactionPer'] = $order->order_package_transaction_per;
                $applyVisaSessionData['visaTypeFastCheckFee']   = $order->order_package_fast_check_fee;
                $applyVisaSessionData['checkPackageService']    = 0;
            }
            $applyVisaSessionData['visaFees'] = $this->arrayFees(FeeRepository::findByIDIN($site_id, $applyVisaSessionData['visaTypeID'], $groupIDs));

            /* Group one Applicant - Base Fee */
            $applyVisaSessionData['oneApplicantID']      = $oneApplicantID;
            $applyVisaSessionData['oneApplicantVisaFee'] = $applyVisaSessionData['visaFees'][$applyVisaSessionData['oneApplicantID']]['fee_value'];
            /* Start Visa Service Fees */
            $applyVisaSessionData['visaServices']    = array();
            $applyVisaSessionData['packageServices'] = array();

            $visaTypeTransactionPer = $applyVisaSessionData['visaTypeTransactionPer'];
            $visaTypeFastCheckFee   = $applyVisaSessionData['visaTypeFastCheckFee'];

            /* start load applicants, exceptions */
            $applyVisaSessionData['numberOfException']   = 0;
            $applyVisaSessionData['exceptionFee']        = 0;//exception of visa fee
            $applyVisaSessionData['exceptionPackageFee'] = 0;//exceptions of package services fee
            $memberTransactionFee = 0;
            $memberFullPackageFee = 0;
            $loadApplicants = OrderMemberRepository::findByOrderID($site_id, $order_id);

            $applyVisaSessionData['applicants']           = array();
            $applyVisaSessionData['governmentFeeDetails'] = array();
            $applyVisaSessionData['totalGovernmentFee']   = 0;
            $loadMemberIDs = array();
            $appi = 0;

            foreach ($loadApplicants as $a) {
                if($site_id == 7 || $site_id == 98) {
                    $a->member_government_fee = $order->order_government_fee;
                }
                $countryi = FeeItemRepository::findByIdAndType($site_id, $a->member_country_id, VisaFeeItem::TYPE_COUNTRY);
                $governmentFeei = GovernmentFeeRepository::findByCountryIDAndVisaTypeId($site_id, $a->member_country_id, $order->order_type_visa_id);
                if ($countryi && $governmentFeei && ($countryi->item_value > 0 || ($site_id == 52 && $order->order_type_visa_id == 405))) { /* Check accept item_value=0 if and only if destination Qatar and type_id 405 */
                    $memberCountryName = $countryi->item_name;
                    /* Government Fee */
                    if ($governmentFeei->fee_value != $a->member_government_fee) {
                        return ['status' => false, 'message' => 'Member Goverment Fee is not valid'];
                    }
                    /* Visa Type */
                    if (($countryi->item_value > 1 && $a->member_visatype_id < 1) || ($countryi->item_value == 1 && $a->member_visatype_id > 0)) {
                        return ['status' => false, 'message' => 'Member Visa Type ID is not valid'];
                    } else {
                        if ($countryi->item_value > 1 && $a->member_visatype_id > 0) {
                            $visaTypei = $groupServices['VisaType'][$a->member_visatype_id];
                            $visaFeei = FeeRepository::findByID($site_id, $a->member_visatype_id, $a->member_country_id);
                            if ($visaFeei && $visaTypei && $visaFeei->fee_value == $a->member_visa_fee) {
                                $memberVisatypeName = $visaTypei['item_name'];
                            } else {
                                return ['status' => false, 'message' => 'Member Visa Type And Member Visa Fee is not valid'];
                            }
                        } else {
                            $memberVisatypeName = '';
                        }
                    }
                } else {
                    return ['status' => false, 'message' => 'Member Country ID is not valid'];
                }
                $appi++;
                $yeari = date('Y', $a->member_birthday);
                $monthi = date('n', $a->member_birthday);
                $applyVisaSessionData['applicants'][] = array(
                    "member_id"                  => $appi,
                    "member_surname"             => $a->member_name,
                    "member_givenname"           => $a->member_given_name,
                    "member_gender"              => ($a->member_gender == 'Y') ? 1 : 0,
                    "member_year"                => date('Y', $a->member_birthday),
                    "member_month"               => date('n', $a->member_birthday),
                    "member_day"                 => date('j', $a->member_birthday),
                    "member_days"                => $this->monthDays($yeari, $monthi),
                    "member_country_id"          => $a->member_country_id,
                    "member_country_code"        => $countryi ? $countryi->item_code : "",
                    "member_country_name"        => $memberCountryName,
                    "member_visatype_id"         => $a->member_visatype_id,
                    "member_visatype_name"       => $memberVisatypeName,
                    "member_visa_fee"            => $a->member_visa_fee,
                    "member_passport"            => $a->member_passport,
                    "member_government_fee"      => $a->member_government_fee,
                    "member_government_fee_note" => $a->member_government_fee_note,
                    "member_order"               => $appi
                );
                /* Loaded Member IDs */
                $loadMemberIDs[] = $a->member_id;
                /* Exception */
                if ($a->member_visatype_id > 0) {
                    $applyVisaSessionData['visaServices'][] = array(
                        "name" => $memberCountryName . " (" . $memberVisatypeName . ")",
                        "fee" => "$" . $a->member_visa_fee
                    );
                    $applyVisaSessionData['numberOfException']++;
                    $applyVisaSessionData['exceptionFee'] += $a->member_visa_fee;
                    /* Package Services */
                    if ($applyVisaSessionData['checkPackageService'] > 0) {
                        if ($visaTypei['item_value'] != $a->member_package_fee) {
                            return ['status' => false, 'message' => 'Member Package Fee is not valid'];
                        }
                        $memberTransactionFee = $a->member_package_fee * $visaTypeTransactionPer / 100;
                        $memberFullPackageFee = $a->member_package_fee * (1 + $visaTypeTransactionPer / 100) + $visaTypeFastCheckFee;
                        $applyVisaSessionData['packageServices'][] = array(
                            "name"   => $memberCountryName . " (" . $memberVisatypeName . ")",
                            "fee"    => "$" . $memberFullPackageFee,
                            "detail" => "<table class='table table-hover table-bordered table-striped' style='text-align:center;margin-bottom:0'>"
                                        . "<tr><td><strong>Item</strong></td><td><strong>Fee</strong></td><td><strong>Number of visa</strong></td><td><strong>Amount</strong></td></tr>"
                                        . "<tr><td align='left'>Stamping fee</td><td align='right'>$" . $a->member_package_fee . "</td><td>1</td><td align='right'>$" . $a->member_package_fee . "</td></tr>"
                                        . "<tr><td align='left'>Transaction fee</td><td align='right'>$" . $memberTransactionFee . "</td><td>1</td><td align='right'>$" . $memberTransactionFee . "</td></tr>"
                                        . "<tr><td align='left'>Fast check fee</td><td align='right'>$" . $visaTypeFastCheckFee . "</td><td>1</td><td align='right'>$" . $visaTypeFastCheckFee . "</td></tr>"
                                        . "<tr><td colspan='3' align='right'><strong>Total</strong></td><td align='right'><strong>$" . $memberFullPackageFee . "</strong></td></tr>"
                                        . "</table>"
                        );
                        $applyVisaSessionData['exceptionPackageFee'] += $memberFullPackageFee;
                    }
                }
                /* Government Fee */
                $applyVisaSessionData['governmentFeeDetails'][] = array(
                    "name"  => $memberCountryName,
                    "fee"   => "$" . $a->member_government_fee,
                    "order" => $appi
                );
                $applyVisaSessionData['totalGovernmentFee'] += $a->member_government_fee;
            }
            $applyVisaSessionData['memberIDs'] = $loadMemberIDs;

            if ($applyVisaSessionData['numberOfException'] != $order->order_exception
                || $applyVisaSessionData['exceptionFee'] != $order->order_exception_fee
                || $applyVisaSessionData['exceptionPackageFee'] != $order->order_exception_package_fee
                || $appi != $order->order_group_value
            ) {
                return ['status' => false, 'message' => 'Exception Fee is not valid'];
            }

            if(CheckExistColumn($site_id, 'visa_order', 'order_total_government_fee')) {
                if($applyVisaSessionData['totalGovernmentFee'] != $order->order_total_government_fee) {
                    return ['status' => false, 'message' => 'Total Government Fee is not valid'];
                }
            }

            /* End Load Applicants, Exceptions */
            /* Normal */
            $applyVisaSessionData['numberOfNormal'] = $order->order_group_value - $order->order_exception;

            $oneTransactionFee = 0;
            $oneFullPackageFee = 0;
            $normalFullPackageFee = 0;
            if ($applyVisaSessionData['numberOfNormal'] > 0) {
                array_unshift($applyVisaSessionData['visaServices'], array(
                    "name" => "Normal fee ($" . $applyVisaSessionData['oneApplicantVisaFee'] . " x " . $applyVisaSessionData['numberOfNormal'] . ")",
                    "fee"  => "$" . ($applyVisaSessionData['oneApplicantVisaFee'] * $applyVisaSessionData['numberOfNormal'])
                ));
                /* Package Services */
                if ($applyVisaSessionData['checkPackageService'] > 0) {
                    $oneTransactionFee = $applyVisaSessionData['visaTypePackageFee'] * $visaTypeTransactionPer / 100;
                    $oneFullPackageFee = $applyVisaSessionData['visaTypePackageFee'] + $oneTransactionFee + $visaTypeFastCheckFee;
                    $normalFullPackageFee = $oneFullPackageFee * $applyVisaSessionData['numberOfNormal'];
                    array_unshift($applyVisaSessionData['packageServices'], array(
                        "name"   => "Normal fee ($" . $oneFullPackageFee . " x " . $applyVisaSessionData['numberOfNormal'] . ")",
                        "fee"    => "$" . $normalFullPackageFee,
                        "detail" => "<table class='table table-hover table-bordered table-striped' style='text-align:center;margin-bottom:0'>"
                                    . "<tr><td><strong>Item</strong></td><td><strong>Fee</strong></td><td><strong>Number of visa</strong></td><td><strong>Amount</strong></td></tr>"
                                    . "<tr><td align='left'>Stamping fee</td><td align='right'>$" . $applyVisaSessionData['visaTypePackageFee'] . "</td><td>" . $applyVisaSessionData['numberOfNormal'] . "</td><td align='right'>$" . ($applyVisaSessionData['visaTypePackageFee'] * $applyVisaSessionData['numberOfNormal']) . "</td></tr>"
                                    . "<tr><td align='left'>Transaction fee</td><td align='right'>$" . $oneTransactionFee . "</td><td>" . $applyVisaSessionData['numberOfNormal'] . "</td><td align='right'>$" . ($oneTransactionFee * $applyVisaSessionData['numberOfNormal']) . "</td></tr>"
                                    . "<tr><td align='left'>Fast check fee</td><td align='right'>$" . $visaTypeFastCheckFee . "</td><td>" . $applyVisaSessionData['numberOfNormal'] . "</td><td align='right'>$" . ($visaTypeFastCheckFee * $applyVisaSessionData['numberOfNormal']) . "</td></tr>"
                                    . "<tr><td colspan='3' align='right'><strong>Total</strong></td><td align='right'><strong>$" . $normalFullPackageFee . "</strong></td></tr>"
                                    . "</table>"
                    ));
                }
                /* Update Group Fee For Normal */
                foreach ($applyVisaSessionData['groupApplicants'] as $g) {
                    if ($g['item_value'] == $applyVisaSessionData['numberOfNormal']) {
                        $applyVisaSessionData['feeGroupID'] = $g['item_id'];
                        break;
                    }
                }

                $applyVisaSessionData['groupFee'] = $applyVisaSessionData['visaFees'][$applyVisaSessionData['feeGroupID']]['fee_value'];
                if ($order->order_visa_fee != $applyVisaSessionData['groupFee']) {
                    return ['status' => false, 'message' => 'Group Fee is not valid'];
                }

                /* Discount Fee */
                if ($applyVisaSessionData['numberOfNormal'] > 1) {
                    $applyVisaSessionData['visaServices'][] = array(
                        "name" => "Visa Fees Discount (" . round(($applyVisaSessionData['oneApplicantVisaFee'] - $applyVisaSessionData['groupFee']) / $applyVisaSessionData['oneApplicantVisaFee'] * 100, 2) . "%)",
                        "fee"  => "-$" . (($applyVisaSessionData['oneApplicantVisaFee'] - $applyVisaSessionData['groupFee']) * $applyVisaSessionData['numberOfNormal'])
                    );
                }
            } else {
                if ($applyVisaSessionData['numberOfNormal'] == 0) {
                    $applyVisaSessionData['feeGroupID'] = 0;
                    $applyVisaSessionData['groupFee']   = 0;
                } else {
                    return ['status' => false, 'message' => 'Neg Number Of Normal is not valid'];
                }
            }

            $applyVisaSessionData['totalVisaServices']        = $applyVisaSessionData['groupFee'] * $applyVisaSessionData['numberOfNormal'] + $applyVisaSessionData['exceptionFee'];
            /* Discount for TypeUser */
            $applyVisaSessionData['discountVisaServicesNote'] = $applyVisaSessionData["typeUserName"] . " (-" . $applyVisaSessionData["typeUserRate"] . "%)";
            $applyVisaSessionData['discountVisaServices']     = $applyVisaSessionData['totalVisaServices'] * $applyVisaSessionData["typeUserRate"] / 100;

            /* Promotion Discount */
            $applyVisaSessionData['promotionCode']         = $order->order_promotion_code;
            $applyVisaSessionData['promotionPercent']      = $order->order_promotion_percent;
            $applyVisaSessionData['promotionExtraService'] = 0;
            $applyVisaSessionData['promotionValue']        = 0;

            if (!empty($applyVisaSessionData['promotionCode'])) {
                $promotion = PromotionRepository::findValidCode($site_id, $applyVisaSessionData['promotionCode'],time());
                if ($promotion && $promotion->promotion_percent == $applyVisaSessionData['promotionPercent']) {
                    if ($applyVisaSessionData['promotionPercent'] > 0 || true) {
                        $applyVisaSessionData['promotionExtraService']        = $promotion->promotion_extra_service ? $promotion->promotion_extra_service : 0;
                        $applyVisaSessionData['promotionExtraServicePercent'] = $promotion->promotion_extra_service_percent ? $promotion->promotion_extra_service_percent : 0;
                        $totalVisaServices                                    = $applyVisaSessionData['totalVisaServices'] - $applyVisaSessionData['discountVisaServices'];
                        $applyVisaSessionData['promotionValue']               = round($totalVisaServices * $applyVisaSessionData['promotionPercent'] / 100, 2);
                    }
                } else {
                    return ['status' => false, 'message' => 'Promotion Code is not valid'];
                }
            }
            /* End Visa Service Fess */

            if(ReturnSitePortType($site_id)) {
               if($order->order_arrival_border_port_id) {
                   $applyVisaSessionData['arrivalPortTypeID']   = "";
                   $applyVisaSessionData['arrivalPortTypeName'] = isset(ReturnSitePortType($site_id)['type_of_border_port']) ? ReturnSitePortType($site_id)['type_of_border_port'] : "";
                   $arrivalPort = BorderPortRepository::findByID($site_id, $order->order_arrival_border_port_id);
                   if($arrivalPort) {
                       $applyVisaSessionData['arrivalPortID']   = $arrivalPort->port_id;
                       $applyVisaSessionData['arrivalPortName'] = $arrivalPort->port_name;
                   } else {
                       $applyVisaSessionData['arrivalPortID']   = '';
                       $applyVisaSessionData['arrivalPortName'] = '';
                   }
               } else {
                   $applyVisaSessionData['arrivalPortTypeID']   = "";
                   $applyVisaSessionData['arrivalPortTypeName'] = isset(ReturnSitePortType($site_id)['type_of_airport']) ? ReturnSitePortType($site_id)['type_of_airport'] : "";
                   $arrivalPort = FeeItemRepository::findByIdAndType($site_id, $order->order_arrival_port_id, 'Port');
                   if($arrivalPort) {
                       $applyVisaSessionData['arrivalPortID']   = $arrivalPort->item_id;
                       $applyVisaSessionData['arrivalPortName'] = $arrivalPort->item_name;
                   } else {
                       $applyVisaSessionData['arrivalPortID']   = '';
                       $applyVisaSessionData['arrivalPortName'] = '';
                   }
               }
            } else {
                /* Port Type */
                if(CheckExistColumn($site_id, 'visa_order', 'order_arrival_port_type_id') && CheckExistTable($site_id, 'visa_port_type')) {
                    $arrivalPortTypeId = $order->order_arrival_port_type_id;
                    $arrivalPortType   = PortRepository::findPortTypeById($site_id, $arrivalPortTypeId);
                    if ($arrivalPortTypeId && !$arrivalPortType) {
                        return ['status' => false, 'message' => 'Arrival Port Type ID is not valid'];
                    }
                    if($arrivalPortType) {
                        $applyVisaSessionData['arrivalPortTypeID']   = $arrivalPortType->type_id;
                        $applyVisaSessionData['arrivalPortTypeName'] = $arrivalPortType->type_name;
                    }
                } else {
                    $applyVisaSessionData['arrivalPortTypeID']   = '';
                    $applyVisaSessionData['arrivalPortTypeName'] = '';
                }

                /* Port */
                $arrivalPortId = $order->order_arrival_port_id;
                if(ReturnSitePortFromFeeItem($site_id)) {
                    $arrivalPort = FeeItemRepository::findByIdAndType($site_id, $arrivalPortId, 'Port');
                    if ($arrivalPortId && !$arrivalPort) {
                        return ['status' => false, 'message' => 'Arrival Port ID is not valid'];
                    }
                    if($arrivalPort) {
                        $applyVisaSessionData['arrivalPortID']   = $arrivalPort->item_id;
                        $applyVisaSessionData['arrivalPortName'] = $arrivalPort->item_name;
                    } else {
                        $applyVisaSessionData['arrivalPortID']   = '';
                        $applyVisaSessionData['arrivalPortName'] = '';
                    }
                } else {
                    if(CheckExistTable($site_id, 'visa_port')) {
                        $arrivalPort   = PortRepository::findPortById($site_id, $arrivalPortId);
                        if ($arrivalPortId && !$arrivalPort) {
                            return ['status' => false, 'message' => 'Arrival Port ID is not valid'];
                        }
                        if($arrivalPort) {
                            $applyVisaSessionData['arrivalPortID']   = $arrivalPort->port_id;
                            $applyVisaSessionData['arrivalPortName'] = $arrivalPort->port_name;
                        } else {
                            $applyVisaSessionData['arrivalPortID']   = '';
                            $applyVisaSessionData['arrivalPortName'] = '';
                        }
                    } else {
                        $arrivalPort = FeeItemRepository::findByIdAndType($site_id, $arrivalPortId, 'Port');
                        if ($arrivalPortId && !$arrivalPort) {
                            return ['status' => false, 'message' => 'Arrival Port ID is not valid'];
                        }
                        if($arrivalPort) {
                            $applyVisaSessionData['arrivalPortID']   = $arrivalPort->type_id;
                            $applyVisaSessionData['arrivalPortName'] = $arrivalPort->type_name;
                        } else {
                            $applyVisaSessionData['arrivalPortID']   = '';
                            $applyVisaSessionData['arrivalPortName'] = '';
                        }
                    }
                }
            }

            if($site_id == 82) { /* Site Ethiopia not use Port and Port Type but database still store it */
                $applyVisaSessionData['arrivalPortTypeID']   = '';
                $applyVisaSessionData['arrivalPortTypeName'] = '';
                $applyVisaSessionData['arrivalPortID']   = '';
                $applyVisaSessionData['arrivalPortName'] = '';
            }

            /* End Load Arrival Port */

            /* Start Load Departure Port */
            $applyVisaSessionData['departurePortID'] = $order->order_departure_port_id;
            $loadDeparturePort                       = FeeItemRepository::findByIdAndType($site_id, $order->order_departure_port_id, VisaFeeItem::TYPE_PORT);
            if (!$loadDeparturePort) {
                //return ['status' => false, 'message' => 'Departure Port ID is not valid'];
            } else {
                $applyVisaSessionData['departurePortName'] = $loadDeparturePort->item_name;
            }
            /* End Load Departure Port */

            /* Start Load Processing */
            $applyVisaSessionData['processingID'] = $order->order_processing_id;
            $loadProcessing                       = ProcessingRepository::findByID($site_id, $order->order_processing_id);
            $loadSuperUrgent                      = ProcessingRepository::findSuperUrgent($site_id);
            if(!$loadProcessing && isset($order->order_change_processing) && $order->order_change_processing == VisaOrder::CHANGE_PROCESSING_OLD) {
                $oldProcessing = ProcessingRepository::findByIDNotActive($site_id, $order->order_processing_id);
                $loadProcessing = self::changeProcessing($site_id, $oldProcessing, $order->order_type_visa_id);
                if($loadProcessing) {
                    $fee_change = $loadProcessing->processing_fee - $oldProcessing->processing_fee;
                    $updateProcessing = self::updateProcessing(
                        $site_id, 
                        $order->order_id, 
                        $loadProcessing->processing_id, 
                        $loadProcessing->processing_name, 
                        $loadProcessing->processing_fee,
                        $fee_change
                    );
                    if(!$updateProcessing) {
                        return ['status' => false, 'message' => 'Processing ID Processing Fee is not valid'];
                    } else {
                        $order->order_total += $fee_change;
                        $order->order_change_processing = VisaOrder::CHANGE_PROCESSING_CHANGED;
                        $loadProcessing = ProcessingRepository::findByID($site_id, $loadProcessing->processing_id);
                        $order->order_processing_fee = $loadProcessing->processing_fee;
                    }
                }
            }

            if(isset($order->order_change_processing) && $order->order_change_processing == VisaOrder::CHANGE_PROCESSING_CHANGED) {
                session(['processing_popup_shown' => true]);
            }
            if (!$loadProcessing || $order->order_processing_fee != $loadProcessing->processing_fee) {
                return ['status' => false, 'message' => 'Processing ID Processing Fee is not valid'];
            } else {
                $applyVisaSessionData['processingID'] = $loadProcessing->processing_id;
                $applyVisaSessionData['processingName'] = $loadProcessing->processing_name;
                $applyVisaSessionData['processingDate'] = $loadProcessing->processing_date;
                $applyVisaSessionData['processingFee']  = $loadProcessing->processing_fee;
                /* Super Urgent */
                $applyVisaSessionData["super_id"]   = $loadSuperUrgent->processing_id;
                $applyVisaSessionData["super_name"] = $loadSuperUrgent->processing_name;
                $applyVisaSessionData["super_fee"]  = $loadSuperUrgent->processing_fee;
                $applyVisaSessionData["super_date"] = $loadSuperUrgent->processing_date;
                //START RESET DATE
                /* Arrival Date */
                $applyVisaSessionData['yeara']            = sprintf('%02d', date('Y', $order->order_arrival_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['montha']           = sprintf('%02d', date('n', $order->order_arrival_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['daya']             = sprintf('%02d', date('j', $order->order_arrival_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['daysa']            = $this->monthDays($applyVisaSessionData['yeara'], $applyVisaSessionData['montha']);
                $applyVisaSessionData['validArrivalDate'] = 1;
                /* Departure Date */
                $applyVisaSessionData['yeard']  = sprintf('%02d', date('Y', $order->order_exit_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['monthd'] = sprintf('%02d', date('n', $order->order_exit_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['dayd']   = sprintf('%02d', date('j', $order->order_exit_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['daysd']  = $this->monthDays($applyVisaSessionData['yeard'], $applyVisaSessionData['monthd']);
                /* Flight Form */
                $applyVisaSessionData['showFlightForm'] = 0;
                $applyVisaSessionData['arrivalTime']    = $order->order_arrival_time;
                $applyVisaSessionData['flightNumber']   = $order->order_flight_number;
            }

            /* Check Valid Arrival Date */
            if($isOrderUpdateArrivalDateCRM) {
                $curDate = getdate(time() + 7 * 3600);
                if($order->order_arrival_date < time() && !($applyVisaSessionData['daya']   == $curDate['mday'] && $applyVisaSessionData['montha'] == $curDate['mon'] && $applyVisaSessionData['yeara']  == $curDate['year'])) {
                    return ['status' => false, 'message' => 'You cannot enter ' . ReturnSiteInfo($site_id)['site_name'] . ' at '.date('F', mktime(0, 0, 0, $applyVisaSessionData['montha'], 10)).'/'.$applyVisaSessionData['daya'].'/'.$applyVisaSessionData['yeara']];
                }
            } else {
                if (checkdate($applyVisaSessionData['montha'], $applyVisaSessionData['daya'], $applyVisaSessionData['yeara'])) {
                    if(CheckUseDateOfArrival($site_id)) {
                        $processingInfo = self::processingInfoDateOfArrival($site_id, $applyVisaSessionData['yeara'], $applyVisaSessionData['montha'], $applyVisaSessionData['daya'], $loadProcessing->processing_group);
                        if(!$processingInfo['applyProcessingID']) {
                            return ['status' => false, 'message' => $processingInfo['enterFrom']];
                        }
                    } else {
                        $processingInfo = self::processingInfo($site_id, $applyVisaSessionData['yeara'], $applyVisaSessionData['montha'], $applyVisaSessionData['daya']);
                        switch($site_id) {
                        case 83: /* uaeimmigrationorg */
                        case 51: /* kuwaitimmigrationorg */
                        case 39: /* vietnamvisacorpcom */
                        case 13: /* thevietnamimmigration.org */
                        case 11: /* vietnamimmigration.com.au */
                            if ($processingInfo['processingDays'] < $processingInfo["minDays"]["processing_date"]) {
                                return ['status' => false, 'message' => $processingInfo['enterFrom']];
                            }
                            break;
                        default:
                            if ($processingInfo['numberOfDay'] <= 0) {
                                return ['status' => false, 'message' => $processingInfo['enterFrom']];
                            }
                            break;
                        }
                    }
                } else {
                    return ['status' => false, 'message' => 'Invalid Arrival Date!'];
                }
            }
            /* End Check Valid Arrival Date */
            /* End Load Processing */

            /* Fast Check Fee, Car Pick Fee */
            $applyVisaSessionData['portFees'] = $this->arrayFees(FeeRepository::findByID1($site_id, $applyVisaSessionData['arrivalPortID']));

            /* START EXTRA SERVICES */
            $applyVisaSessionData['extraServices'] = array();
            //start load fast check
            $applyVisaSessionData['fastCheckFee'] = $order->order_fast_check_fee;
            if ($applyVisaSessionData['fastCheckFee'] > 0) {
                if (isset($applyVisaSessionData['portFees'][$applyVisaSessionData['groupID']]) && $order->order_fast_check_fee == $applyVisaSessionData['portFees'][$applyVisaSessionData['groupID']]['fee_value']) {
                    $applyVisaSessionData['fastCheck'] = 1;
                    $applyVisaSessionData['extraServices'][] = array(
                        "name" => "Airport fast check-in ($" . $applyVisaSessionData['fastCheckFee'] . " x " . $applyVisaSessionData['groupValue'] . ")",
                        "fee"  => "$" . ($applyVisaSessionData['fastCheckFee'] * $applyVisaSessionData['groupValue']),
                        "type" => "fast_check"
                    );
                } else {
                    return ['status' => false, 'message' => 'Fast Check Fee is not valid'];
                }
            } else {
                $applyVisaSessionData['fastCheck'] = 0;
            }
            /* End Load Fast Check */
            /* Start Load Car */
            $applyVisaSessionData['carID']      = $order->order_car_id;
            $applyVisaSessionData['carName']    = "";
            $applyVisaSessionData['carPickFee'] = 0;

            $groupValue = intval($applyVisaSessionData['groupValue']);
            $totalExtraServices = 0;
            $totalDiscountPerExtraService = 0; /* Airport fast track of site Vietnam */

            foreach ($applyVisaSessionData['listExtraServices'] as $item) {
                if($item['item_check']) {
                    $totalExtraServices += (float)($item['item_price']);

                    if (CheckExistTable($site_id, 'visa_fee_extra_service')) {
                        $priceOfAirportFastTrackOnePerson = VisaFeeExtraService::on(ReturnConnect($site_id))->where('service_id', $item['item_id'])->orderBy('fee_value', 'DESC')->first();

                        $priceOfAirportFastTrackGroupPerson = VisaFeeExtraService::on(ReturnConnect($site_id))->where('service_id', $item['item_id'])->where('group_applicant_id', $applyVisaSessionData['groupID'])->first();

                        if($priceOfAirportFastTrackOnePerson && $priceOfAirportFastTrackGroupPerson) {
                            $totalDiscountPerExtraService += $priceOfAirportFastTrackOnePerson->fee_value - $priceOfAirportFastTrackGroupPerson->fee_value;
                        }
                    }
                }
            }

            $discountExtraServiceAmount                         = round($order->order_discount, 2);
            $applyVisaSessionData['discountExtraServiceAmount'] = $discountExtraServiceAmount;
            $applyVisaSessionData['totalExtraServiceFee']       = round($groupValue * ($totalExtraServices - $totalDiscountPerExtraService), 2);

            /* Addon Services */
            $arrayAddonService = array();
            $addonServicesOrder = OrderDetailRepository::findAddonServices($site_id, $order_id);
            $totalAddonServices = 0;

            foreach ($addonServicesOrder as $k) {
                $item = array();
                $item['item_id'] = $k->order_service_id;
                $item['item_name'] = $k->order_service_name;
                $item['item_price'] = (float)$k->order_service_fee;
                array_push($arrayAddonService, $item);
                $totalAddonServices += (float)($k->order_service_fee);
            }

            $arrayAddonService = array_values(array_column($arrayAddonService, null, 'item_id'));
            
            $applyVisaSessionData['listAddonServices'] = $arrayAddonService;
            $applyVisaSessionData['totalAddonServiceFee'] = round($groupValue * $totalAddonServices, 2);

            /* Special Request */
            $applyVisaSessionData['specialRequest'] = $order->order_special_request;



            if($order->order_total_discount !== NULL) {
                $totalDiscount = $order->order_total_discount;
                $applyVisaSessionData['totalDiscount'] = (float)$totalDiscount;
            } else {
                $totalDiscount = $applyVisaSessionData['discountVisaServices'] + $applyVisaSessionData['promotionValue'] + $discountExtraServiceAmount;
            }


            if (CheckExistTable($site_id, 'visa_order_detail')) {
                if(CheckExistColumn($site_id, 'visa_order_detail', 'order_service_type')) {
                    $orderDetailOtherFee = VisaOrderDetail::on(ReturnConnect($site_id))->where('order_id', $order_id)->where('order_service_type', 'Other')->get();
                }
            }
            if(isset($orderDetailOtherFee) && count($orderDetailOtherFee) > 0) {
                $otherFee = [];
                $totalOtherFee = 0;
                foreach ($orderDetailOtherFee as $item) {
                    array_push($otherFee, [
                        'name' => $item->order_service_name,
                        'quantity' => $item->order_service_quantity,
                        'fee'  => $item->order_service_fee
                    ]);
                    $totalOtherFee += $item->order_service_fee * $item->order_service_quantity;
                }
                $applyVisaSessionData['otherFee'] = $otherFee;
                $applyVisaSessionData['totalOtherFee'] = $totalOtherFee;
            } else {
                $applyVisaSessionData['otherFee'] = [];
                $applyVisaSessionData['totalOtherFee'] = 0;
            }

            /* Compute Order Total */
            $applyVisaSessionData['total'] = round(
                $applyVisaSessionData['totalVisaServices']
                + $applyVisaSessionData['processingFee'] * $applyVisaSessionData['groupValue']
                + $applyVisaSessionData['fastCheckFee'] * $applyVisaSessionData['groupValue']
                + $applyVisaSessionData['carPickFee']
                + $applyVisaSessionData['totalGovernmentFee']
                + $applyVisaSessionData['totalExtraServiceFee']
                + $applyVisaSessionData['totalAddonServiceFee']
                + $applyVisaSessionData['totalOtherFee']
                + $applyVisaSessionData['insurranceTotalFee']
                - $totalDiscount, 2);
            /* USE ROUND TO FIX PROBLEM WHEN COMPARE FLOAT NUMBERS */
            if (round($applyVisaSessionData['total'], 2) != round($order->order_total, 2)) {
                return ['status' => false, 'message' => 'Total Amount is not valid'];
            }

            /* START save old session data, stored order data for email content */
            $applyVisaSessionData['transactionFee']            = $applyVisaSessionData['total'] * 0;
            $applyVisaSessionData['paymentAmount']             = $applyVisaSessionData['total'] + $applyVisaSessionData['transactionFee'];
            $applyVisaSessionData['paymentMethodToken']        = '';
            $applyVisaSessionData['complete']                  = false;
            $applyVisaSessionData['savedApplyVisaSessionData'] = $applyVisaSessionData;
            $applyVisaSessionData['savedOrder']                = $order;

            $data = [];
            $data['group_applicant'] = [
                'id'     => $applyVisaSessionData['groupID'],
                'name'   => $applyVisaSessionData['groupName'],
                'number' => $applyVisaSessionData['groupValue'],
                'fee'    => $applyVisaSessionData['groupFee'],
            ];
            $data['visa_type'] = [
                'id'     => $applyVisaSessionData['visaTypeID'],
                'name'   => $applyVisaSessionData['visaTypeName'],
            ];
            if(isset($applyVisaSessionData['insurrance'])) {
                $data['insurranceDefaultFee'] = $applyVisaSessionData['insurranceDefaultFee'];
                $data['insurranceListedFee']  = $applyVisaSessionData['insurranceListedFee'];
                $data['insurrance']           = $applyVisaSessionData['insurrance'];
                $data['insurranceFee']        = $applyVisaSessionData['insurranceFee'];
                $data['insurranceTotalFee']   = $applyVisaSessionData['insurranceTotalFee'];
            }

            $data['visa_service_fee'] = $applyVisaSessionData['visaServices'];
            $data['visa_extra_service'] = [];
            foreach ($applyVisaSessionData['listExtraServices'] as $item) {
                if($item['item_check']) {
                    $discountPerExtraServiceApplicants = 0;

                    if (CheckExistTable($site_id, 'visa_fee_extra_service')) {
                        $priceOfAirportFastTrackOnePerson = VisaFeeExtraService::on(ReturnConnect($site_id))->where('service_id', $item['item_id'])->orderBy('fee_value', 'DESC')->first();

                        $priceOfAirportFastTrackGroupPerson = VisaFeeExtraService::on(ReturnConnect($site_id))->where('service_id', $item['item_id'])->where('group_applicant_id', $applyVisaSessionData['groupID'])->first();

                        if($priceOfAirportFastTrackOnePerson && $priceOfAirportFastTrackGroupPerson) {
                            $discountPerExtraServiceApplicants = $priceOfAirportFastTrackOnePerson->fee_value - $priceOfAirportFastTrackGroupPerson->fee_value;
                        }
                    }

                    $data['visa_extra_service'][] = [
                        'id'           => $item['item_id'],
                        'name'         => $item['item_name'],
                        'price'        => $item['item_price'] - $discountPerExtraServiceApplicants,
                        'listed_price' => $item['item_listed_price']
                    ];
                }
            }
            $data['visa_addon_service'] = [];
            foreach ($applyVisaSessionData['listAddonServices'] as $item) {
                $data['visa_addon_service'][] = [
                    'id'           => $item['item_id'],
                    'name'         => $item['item_name'],
                    'price'        => $item['item_price'],
                ];
            }
            $data['processing_time'] = [
                'id'   => $applyVisaSessionData['processingID'],
                'name' => $applyVisaSessionData['processingName'],
                'fee'  => $applyVisaSessionData['processingFee']
            ];
            $data['applicants'] = [];
            foreach ($applyVisaSessionData['applicants'] as $item) {
                $data['applicants'][] = [
                    'id'              => $item['member_id'],
                    'surname'         => $item['member_surname'],
                    'givenname'       => $item['member_givenname'],
                    'country_id'      => $item['member_country_id'],
                    'country_code'    => $item['member_country_code'],
                    'country_name'    => $item['member_country_name'],
                    'visatype_id'     => $item['member_visatype_id'],
                    'visatype_name'   => $item['member_visatype_name'],
                    'visa_fee'        => $item['member_visa_fee'],
                    'government_fee'  => $item['member_government_fee'],
                    'passport'        => $item['member_passport'],
                    'gender'          => $item['member_gender'],
                    'order'           => $item['member_order'],
                    'year'            => $item['member_year'],
                    'month'           => $item['member_month'],
                    'day'             => $item['member_day']
                ];
            }
            $data['port'] = [
                'port_type_id' => $applyVisaSessionData['arrivalPortTypeID'],
                'port_type_name' => $applyVisaSessionData['arrivalPortTypeName'],
                'port_detail' => [
                    'id' => $applyVisaSessionData['arrivalPortID'],
                    'name' => $applyVisaSessionData['arrivalPortName']
                ]
            ];
            $data['total_services_fee'] = $applyVisaSessionData['totalVisaServices'];
            if(!isset($applyVisaSessionData['totalDiscount'])) { /* If order has total discount */
                $data['discount_visa_service'] = [
                    'name' => $applyVisaSessionData['discountVisaServicesNote'],
                    'discount' => $applyVisaSessionData['discountVisaServices']
                ];
                $data['discount_promotion'] = [
                    'name' => 'Promotion discount',
                    'discount' => $applyVisaSessionData['promotionValue'],
                    'code'=> $applyVisaSessionData['promotionCode']
                ];
                $data['discount_extra_service'] = [
                    'name' => 'Discount',
                    'discount' => $applyVisaSessionData['discountExtraServiceAmount']
                ];
                $data['total_visa_services_fee_in_view'] = $applyVisaSessionData['totalVisaServices'] - $applyVisaSessionData['discountVisaServices'] - $applyVisaSessionData['promotionValue'];
                $data['total_services_fee_in_view'] = $applyVisaSessionData['totalVisaServices'] + ($applyVisaSessionData['processingFee'] * $applyVisaSessionData['groupValue']) - $applyVisaSessionData['discountVisaServices'] - $applyVisaSessionData['promotionValue'];
            } else {
                $data['total_discount'] = $applyVisaSessionData['totalDiscount'];
                $data['total_services_fee_in_view'] = $applyVisaSessionData['totalVisaServices'] + ($applyVisaSessionData['processingFee'] * $applyVisaSessionData['groupValue']);
            }

            $data['other_fee']       = $applyVisaSessionData['otherFee'];
            $data['total_other_fee'] = $applyVisaSessionData['totalOtherFee'];

            $data['rest_data'] = [
                'typeUserID'                 => $applyVisaSessionData['typeUserID'],
                'typeUserRate'               => $applyVisaSessionData['typeUserRate'],
                'typeUserName'               => $applyVisaSessionData['typeUserName'],
                'totalVisaServices'          => $applyVisaSessionData['totalVisaServices'],
                'promotionCode'              => $applyVisaSessionData['promotionCode'],
                'promotionValue'             => $applyVisaSessionData['promotionValue'],
                'promotionPercent'           => $applyVisaSessionData['promotionPercent'],
                'groupValue'                 => $applyVisaSessionData['groupValue'],
                'arrivalPortTypeName'        => $applyVisaSessionData['arrivalPortTypeName'],
                'arrivalPortName'            => $applyVisaSessionData['arrivalPortName'],
                'specialRequest'             => $applyVisaSessionData['specialRequest'],
                'discountExtraServiceAmount' => $applyVisaSessionData['discountExtraServiceAmount'],
                'visaTypeDescription'        => $applyVisaSessionData['visaTypeDescription'],
                'totalGovernmentFee'         => $applyVisaSessionData['totalGovernmentFee'],
                'daya'                       => $applyVisaSessionData['daya'],
                'montha'                     => $applyVisaSessionData['montha'],
                'yeara'                      => $applyVisaSessionData['yeara'],
                'dayd'                       => $applyVisaSessionData['dayd'],
                'monthd'                     => $applyVisaSessionData['monthd'],
                'yeard'                      => $applyVisaSessionData['yeard'],
                'orderInsertTime'            => $applyVisaSessionData['orderInsertTime'],
                'super_id'                   => $applyVisaSessionData['super_id'],
                'super_name'                 => $applyVisaSessionData['super_name'],
                'super_fee'                  => $applyVisaSessionData['super_fee'],
                'super_date'                 => $applyVisaSessionData['super_date'],
                'numberOfException'          => $applyVisaSessionData['numberOfException'],
                'exceptionFee'               => $applyVisaSessionData['exceptionFee'],
                'fastCheckFee'               => $applyVisaSessionData['fastCheckFee'],
                'carPickFee'                 => $applyVisaSessionData['carPickFee'],
                'carName'                    => $applyVisaSessionData['carName']
            ];
            $data['notAllowEditOrder'] = true;
            $localDomain = generateDomainName($site_id);
            $token = [
                "iss"                   => $localDomain,
                'data'                  => $data,
                'total'                 => $applyVisaSessionData['total'],
                'order_id'              => $applyVisaSessionData['orderID'],
                'f_order_id'            => $order->order_format_id,
                'site_id'               => $site_id,
                'type'                  => 'ApplyVisa',
                'redirect_response_url' => $localDomain.'/apply-visa?action=step4Confirm&',
                'hook_url'              => $localDomain.'/apply-visa?action=webhookpayment',
                "iat"                   => time(),
                "nbf"                   => time(),
                "exp"                   => time() + 60 * 60 * 24
            ];
            return ['status' => true, 'data' => $token];
        } else {
            return ['status' => false, 'message' => 'Order is not valid'];
        }
    }

    public function generateSessionApplyNewSite($decodeValue){
        $site_id  = $decodeValue->site_id;
        $order_id = $decodeValue->order_id;

        $order = VisaOrder::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_status', '!=', VisaOrder::STATUS_SUCCESS)
            ->first();

        if($order) {
            $salesforce_log = json_decode($order->order_salesforce_log);
            $isOrderUpdateArrivalDateCRM = false;
            if($salesforce_log) {
                $isOrderUpdateArrivalDateCRM = true;
            }

            /* Create Order Session Data */
            $applyVisaSessionData                    = array();
            $applyVisaSessionData['orderID']         = $order->order_id;

            /* Validate Type User */
            $user = UserRepository::findByIDAndActive($order->order_user_id, $site_id);
            if(!$user) {
                return ['status' => false, 'message' => 'User is not active'];
            }
            $typeUser = TypeUserRepository::findByID($user->user_type);

            $applyVisaSessionData["typeUserName"]           = ($typeUser ? $typeUser->typeuser_name : "");
            $applyVisaSessionData["typeUserRate"]           = ($typeUser ? $typeUser->typeuser_rate : 0);

            if ($order->order_user_disrate != $applyVisaSessionData["typeUserRate"]) {
                return ['status' => false, 'message' => 'Type User Rate is not valid'];
            }
            /* End Validate Type User */

            /* Validate Group VisaType, GroupApplicant, Port, Car, ... */
            $groupServices = [
                'GroupApplicant' => $this->convertArrayGroupApplicants(ProductGroupApplicantRepository::getAll()),
                'VisaType'       => $this->convertArrayVisaType(ProductVisaTypeRepository::findBySiteId($site_id))
            ];

            /* Validate Group Applicants */
            $groupIDs = "";
            foreach ($groupServices['GroupApplicant'] as $s) {
                if (!empty($groupIDs)) $groupIDs .= ",";
                $groupIDs .= $s['group_id'];
                if ($s['group_value'] == 1) {
                    $oneApplicantID = $s['group_id'];
                }
            }

            $applyVisaSessionData['groupApplicants'] = $groupServices['GroupApplicant'];
            /* Start Load Group Of Applicants */
            $applyVisaSessionData['groupID'] = $order->order_group_id;
            $loadGroup = $groupServices['GroupApplicant'][$order->order_group_id];
            if (!$loadGroup) {
                return ['status' => false, 'message' => 'Group ID is not valid'];
            } else {
                $applyVisaSessionData['groupName'] = $loadGroup['group_name'];
                $applyVisaSessionData['groupValue'] = $order->order_group_value;
            }
            /* End Load Group Of Applicants */

            /* Start Load Visa Type */
            $visaTypeProduct = OrderDetailRepository::findProductVisaType($site_id, $order_id);
            if(!$visaTypeProduct) {
                return ['status' => false, 'message' => 'Visa Type is not valid'];
            }
            $applyVisaSessionData['visaTypeID'] = $visaTypeProduct['type_id'];

            if(!isset($groupServices['VisaType'][$applyVisaSessionData['visaTypeID']])) {
                return ['status' => false, 'message' => 'Visa Type is not valid'];
            }

            $loadVisaType = $groupServices['VisaType'][$applyVisaSessionData['visaTypeID']];

            if (!$loadVisaType) {
                return ['status' => false, 'message' => 'Visa Type is not valid'];
            } else {
                $applyVisaSessionData['visaTypeName'] = $loadVisaType['type_name'];
            }

            $applyVisaSessionData['visaFees'] = $this->convertArrayVisaFee(OrderDetailRepository::findProductVisaFee($applyVisaSessionData['visaTypeID'], $groupIDs));

            /* Group one Applicant - Base Fee */
            $applyVisaSessionData['oneApplicantID']      = $oneApplicantID;
            $applyVisaSessionData['oneApplicantVisaFee'] = $applyVisaSessionData['visaFees'][$applyVisaSessionData['oneApplicantID']]['fee_value'];
            /* Start Visa Service Fees */
            $applyVisaSessionData['visaServices'] = array();

            /* start load applicants */
            $loadApplicants = OrderMemberRepository::findByOrderID($site_id, $order_id);

            $applyVisaSessionData['applicants']         = array();
            $applyVisaSessionData['totalGovernmentFee'] = 0;
            $appi = 0;

            foreach ($loadApplicants as $a) {
                $countryi = ProductCountryRepository::findByCountryCode($a->member_country_code);
                $governmentFeei = ProductGovernmentFeeRepository::findByCountryCodeAndVisaTypeId($a->member_country_code, $applyVisaSessionData['visaTypeID']);
                if ($countryi && $governmentFeei) {
                    $memberCountryName = $countryi->country_name;
                    /* Government Fee */
                    $govFee = OrderDetailRepository::findGovernmentFeeByMemberID($site_id, $order_id, $a->member_id);
                    if (!$govFee || $governmentFeei->fee_value != $govFee->order_service_fee) {
                        return ['status' => false, 'message' => 'Member Goverment Fee is not valid'];
                    }
                } else {
                    return ['status' => false, 'message' => 'Member Country ID is not valid'];
                }
                $appi++;
                $yeari = date('Y', $a->member_birthday);
                $monthi = date('n', $a->member_birthday);
                $applyVisaSessionData['applicants'][] = array(
                    "member_id"                  => $appi,
                    "member_surname"             => $a->member_name,
                    "member_givenname"           => $a->member_given_name,
                    "member_gender"              => ($a->member_gender == 'Y') ? 1 : 0,
                    "member_year"                => date('Y', $a->member_birthday),
                    "member_month"               => date('n', $a->member_birthday),
                    "member_day"                 => date('j', $a->member_birthday),
                    "member_days"                => $this->monthDays($yeari, $monthi),
                    "member_country_id"          => $a->member_country_id,
                    "member_country_code"        => $countryi->country_code,
                    "member_country_name"        => $memberCountryName,
                    "member_visatype_id"         => $applyVisaSessionData['visaTypeID'],
                    "member_visatype_name"       => $applyVisaSessionData['visaTypeName'],
                    "member_visa_fee"            => $a->member_visa_fee,
                    "member_passport"            => $a->member_passport,
                    "member_government_fee"      => $govFee->order_service_fee,
                    "member_government_fee_note" => $a->member_government_fee_note,
                    "member_order"               => $appi
                );
                /* Government Fee */
                $applyVisaSessionData['totalGovernmentFee'] += $govFee->order_service_fee;
            }

            /* End Load Applicants, Exceptions */
            /* Normal */
            $applyVisaSessionData['numberOfNormal'] = $order->order_group_value - $order->order_exception;

            if ($applyVisaSessionData['numberOfNormal'] > 0) {
                array_unshift($applyVisaSessionData['visaServices'], array(
                    "name" => "Normal fee ($" . $applyVisaSessionData['oneApplicantVisaFee'] . " x " . $applyVisaSessionData['numberOfNormal'] . ")",
                    "fee"  => "$" . ($applyVisaSessionData['oneApplicantVisaFee'] * $applyVisaSessionData['numberOfNormal'])
                ));
                /* Update Group Fee For Normal */
                foreach ($applyVisaSessionData['groupApplicants'] as $g) {
                    if ($g['group_value'] == $applyVisaSessionData['numberOfNormal']) {
                        $applyVisaSessionData['feeGroupID'] = $g['group_id'];
                        break;
                    }
                }

                $applyVisaSessionData['groupFee'] = $applyVisaSessionData['visaFees'][$applyVisaSessionData['feeGroupID']]['fee_value'];

                $visaType = OrderDetailRepository::findVisaType($site_id, $order_id);
                if (!$visaType || $visaType->order_service_fee != $applyVisaSessionData['groupFee']) {
                    return ['status' => false, 'message' => 'Group Fee is not valid'];
                }

                /* Discount Fee */

                $siteUseDiscountSpecial = CheckSiteUseDiscountSpecial($site_id);
                if($siteUseDiscountSpecial && 
                in_array($applyVisaSessionData['visaTypeID'], $siteUseDiscountSpecial['visatype_id']) && 
                $this->hasDiscountSpecialCountry($applyVisaSessionData['applicants'], $siteUseDiscountSpecial['countries']) && 
                $order->order_total_discount === NULL) {
                    $applyVisaSessionData['orderSpecialDiscount'] = true;
                } else {
                    $applyVisaSessionData['orderSpecialDiscount'] = false;
                }

                if($applyVisaSessionData['orderSpecialDiscount']) {

                    $listDiscountSpecial = [];

                    $acc = [];

                    foreach ($applyVisaSessionData['applicants'] as $item) {
                        if (!in_array($item['member_country_code'], $siteUseDiscountSpecial['countries'])) {
                            continue;
                        }

                        if (!isset($acc[$item['member_country_code']])) {
                            $acc[$item['member_country_code']] = [
                                'member_country_name' => $item['member_country_name'],
                                'member_country_code' => $item['member_country_code'],
                                'quantity'     => 1
                            ];
                        } else {
                            $acc[$item['member_country_code']]['quantity'] += 1;
                        }
                    }

                    $listDiscountSpecial = array_values($acc);
                    $totalExceptionPeople = array_reduce($listDiscountSpecial, function($sum, $item) {
                        return $sum + $item['quantity'];
                    }, 0);

                    $discountSpecialValue = 
                    $applyVisaSessionData['groupFee'] * ($siteUseDiscountSpecial['percent'] / 100) * $applyVisaSessionData['groupValue'] +
                    $applyVisaSessionData['groupValue'] * ($applyVisaSessionData['oneApplicantVisaFee'] - $applyVisaSessionData['groupFee']);

                    $applyVisaSessionData['totalVisaServices___specialDiscount'] = ($applyVisaSessionData['oneApplicantVisaFee'] * $applyVisaSessionData['numberOfNormal']) - $discountSpecialValue;
                    $applyVisaSessionData['discountVisaServices___specialDiscount']     = $applyVisaSessionData['totalVisaServices___specialDiscount'] * $applyVisaSessionData["typeUserRate"] / 100;
            
                    foreach ($listDiscountSpecial as $item) {
                        $applyVisaSessionData['visaServices'][] = array(
                            "name" => "Exclusive " . $siteUseDiscountSpecial['percent'] ."% discount for " . $item['member_country_name'] . " citizens",
                            "fee"  => "-$". ($discountSpecialValue / $totalExceptionPeople) * $item['quantity']
                        );
                    }
                } else {
                    if ($applyVisaSessionData['numberOfNormal'] > 1) {
                        $applyVisaSessionData['visaServices'][] = array(
                            "name" => "Visa Fees Discount (" . round(($applyVisaSessionData['oneApplicantVisaFee'] - $applyVisaSessionData['groupFee']) / $applyVisaSessionData['oneApplicantVisaFee'] * 100, 2) . "%)",
                            "fee"  => "-$" . (($applyVisaSessionData['oneApplicantVisaFee'] - $applyVisaSessionData['groupFee']) * $applyVisaSessionData['numberOfNormal'])
                        );
                    }
                }
            } else {
                if ($applyVisaSessionData['numberOfNormal'] == 0) {
                    $applyVisaSessionData['groupFee']   = 0;
                } else {
                    return ['status' => false, 'message' => 'Neg Number Of Normal is not valid'];
                }
            }

            $applyVisaSessionData['totalVisaServices']        = $applyVisaSessionData['groupFee'] * $applyVisaSessionData['numberOfNormal'];
            /* Discount for TypeUser */
            $applyVisaSessionData['discountVisaServicesNote'] = $applyVisaSessionData["typeUserName"] . " (-" . $applyVisaSessionData["typeUserRate"] . "%)";
            $applyVisaSessionData['discountVisaServices']     = $applyVisaSessionData['totalVisaServices'] * $applyVisaSessionData["typeUserRate"] / 100;

            /* Promotion Discount */
            $applyVisaSessionData['promotionCode']         = $order->order_promotion_code;
            $applyVisaSessionData['promotionPercent']      = $order->order_promotion_percent;
            $applyVisaSessionData['promotionValue']        = 0;

            if (!empty($applyVisaSessionData['promotionCode'])) {
                $promotion = PromotionRepository::findValidCode($site_id, $applyVisaSessionData['promotionCode'],time());
                if ($promotion && $promotion->promotion_percent == $applyVisaSessionData['promotionPercent']) {
                    $totalVisaServices                      = $applyVisaSessionData['totalVisaServices'] - $applyVisaSessionData['discountVisaServices'];
                    $applyVisaSessionData['promotionValue'] = round($totalVisaServices * $applyVisaSessionData['promotionPercent'] / 100, 2);
                } else {
                    return ['status' => false, 'message' => 'Promotion Code is not valid'];
                }
            } else if($applyVisaSessionData['promotionPercent']) {
                $totalVisaServices = $applyVisaSessionData['totalVisaServices'] - $applyVisaSessionData['discountVisaServices'];
                $applyVisaSessionData['promotionValue'] = round($totalVisaServices * $applyVisaSessionData['promotionPercent'] / 100, 2);
            }
            /* End Visa Service Fess */

            /* Port Type */
            $arrivalPortTypeId = $order->order_arrival_port_type_id;
            if($arrivalPortTypeId) {
                $arrivalPortType   = ProductPortRepository::findPortTypeById($site_id, $arrivalPortTypeId);
                if (!$arrivalPortType) {
                    return ['status' => false, 'message' => 'Arrival Port Type ID is not valid'];
                } else {
                    $applyVisaSessionData['arrivalPortTypeName'] = $arrivalPortType->type_name;
                }
            } else {
                $applyVisaSessionData['arrivalPortTypeName'] = '';
            }

            /* Port */
            $arrivalPortId = $order->order_arrival_port_id;
            if($arrivalPortId) {
                $arrivalPort   = ProductPortRepository::findPortByIdAndPortType($arrivalPortTypeId, $arrivalPortId);
                if (!$arrivalPort) {
                    return ['status' => false, 'message' => 'Arrival Port ID is not valid'];
                } else {
                    $applyVisaSessionData['arrivalPortID']   = $arrivalPort->port_id;
                    $applyVisaSessionData['arrivalPortName'] = $arrivalPort->port_name;
                }
            } else {
                $applyVisaSessionData['arrivalPortID']   = '';
                $applyVisaSessionData['arrivalPortName'] = '';
            }
            /* End Load Arrival Port */

            /* Start Load Processing */
            
            $processingProduct = OrderDetailRepository::findProductProcessingFee($site_id, $order_id);
            $processingOrder   = OrderDetailRepository::findProcessing($site_id, $order_id);
            if(!$processingProduct) {
                if($processingOrder && isset($order->order_change_processing) && $order->order_change_processing == VisaOrder::CHANGE_PROCESSING_OLD) {
                    $oldProcessing = ProductProcessingFeeRepository::findByIDNotActive($site_id, $processingOrder->order_service_id);
                    $processingOrder = self::changeProcessing($site_id, $oldProcessing, $visaTypeProduct['type_id']);
                    if($processingOrder) {
                        $fee_change = $processingOrder->processing_fee - $oldProcessing->processing_fee;
                        $updateProcessing = self::updateProcessing(
                            $site_id, 
                            $order->order_id, 
                            $processingOrder->processing_id, 
                            $processingOrder->processing_name, 
                            $processingOrder->processing_fee,
                            $fee_change,
                            $processingOrder->processing_product_code
                        );
                        if(!$updateProcessing) {
                            return ['status' => false, 'message' => 'Processing ID Processing Fee is not valid'];
                        } else {
                            $order->order_total += $fee_change * $order->order_group_value;
                            $order->order_change_processing = VisaOrder::CHANGE_PROCESSING_CHANGED;
                            $processingProduct = OrderDetailRepository::findProductProcessingFee($site_id, $order_id);
                            $processingOrder = OrderDetailRepository::findProcessing($site_id, $order_id);
                        }
                    }
                }else{
                    return ['status' => false, 'message' => 'Processing ID is not valid'];
                }
            }
            if(isset($order->order_change_processing) && $order->order_change_processing == VisaOrder::CHANGE_PROCESSING_CHANGED){
                session(['processing_popup_shown' => true]);
            }
            if (!$processingOrder || $processingProduct->processing_fee != $processingOrder->order_service_fee) {
                return ['status' => false, 'message' => 'Processing ID Processing Fee is not valid'];
            } else {
                $applyVisaSessionData['processingID'] = $processingProduct->processing_id;
                $applyVisaSessionData['processingName'] = $processingProduct->processing_name;
                $applyVisaSessionData['processingFee']  = $processingProduct->processing_fee;
                //START RESET DATE
                /* Arrival Date */
                $applyVisaSessionData['yeara']  = sprintf('%02d', date('Y', $order->order_arrival_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['montha'] = sprintf('%02d', date('n', $order->order_arrival_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['daya']   = sprintf('%02d', date('j', $order->order_arrival_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                /* Departure Date */
                $applyVisaSessionData['yeard']  = sprintf('%02d', date('Y', $order->order_exit_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['monthd'] = sprintf('%02d', date('n', $order->order_exit_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
                $applyVisaSessionData['dayd']   = sprintf('%02d', date('j', $order->order_exit_date + (ReturnStatusDateArrival($site_id) ? 0 : ReturnSiteTimeZone($site_id))));
            }

            /* Check Valid Arrival Date */
            if($isOrderUpdateArrivalDateCRM) {
                $curDate = getdate(time() + 7 * 3600);
                if($order->order_arrival_date < time() && !($applyVisaSessionData['daya']   == $curDate['mday'] && $applyVisaSessionData['montha'] == $curDate['mon'] && $applyVisaSessionData['yeara']  == $curDate['year'])) {
                    return ['status' => false, 'message' => 'You cannot enter ' . ReturnSiteInfo($site_id)['site_name'] . ' at '.date('F', mktime(0, 0, 0, $applyVisaSessionData['montha'], 10)).'/'.$applyVisaSessionData['daya'].'/'.$applyVisaSessionData['yeara']];
                }
            } else {
                if (checkdate($applyVisaSessionData['montha'], $applyVisaSessionData['daya'], $applyVisaSessionData['yeara'])) {
                    $processingInfo = self::processingInfoDateOfArrival($site_id, $applyVisaSessionData['yeara'], $applyVisaSessionData['montha'], $applyVisaSessionData['daya'], $processingProduct->processing_group);
                    if(!$processingInfo['applyProcessingID']) {
                        return ['status' => false, 'message' => $processingInfo['enterFrom']];
                    }
                } else {
                    return ['status' => false, 'message' => 'Invalid Arrival Date!'];
                }
            }
            /* End Check Valid Arrival Date */
            /* End Load Processing */

            /* Start Load Extra Service */
            $arrayExtraService = array();
            $applyVisaSessionData['insurranceTotalFee'] = 0;
            $extraServicesOrder = OrderDetailRepository::findExtraServices($site_id, $order_id);

            $listLoadExtraServiceOrder = array();

            foreach ($extraServicesOrder as $item) {
                array_push($listLoadExtraServiceOrder, $item->order_service_product_code);
            }
            $productExtraService = ProductExtraServiceRepository::getProductExtraServiceBySiteID($site_id);

            foreach ($productExtraService as $k) {
                $item = array();
                $item['item_id'] = $k->service_id;
                $item['item_name'] = $k->service_name;
                $item['item_price'] = (float)$k->service_price;
                $item['item_listed_price'] = (float)$k->service_listed_price;
                if(in_array($k->service_product_code, $listLoadExtraServiceOrder)) {
                    $item['item_check'] = true;
                } else {
                    $item['item_check'] = false;
                }
                array_push($arrayExtraService, $item);
            }
            foreach (array_unique($listLoadExtraServiceOrder) as $k) {
                $codes = array_column($productExtraService->toArray(), 'service_product_code');
                if (!in_array($k, $codes)) {
                    return ['status' => false, 'message' => 'Extra Service is not valid'];
                }
            }

            $applyVisaSessionData['listExtraServices'] = $arrayExtraService;

            $totalExtraServices = 0;

            foreach ($extraServicesOrder as $item) {
                $totalExtraServices += (float)($item->order_service_fee);
            }

            $discountExtraServicesOrder = OrderDetailRepository::findDiscountExtraServices($site_id, $order_id);

            $discountExtraServiceAmount = 0;
            foreach ($discountExtraServicesOrder as $item) {
                $discountExtraServiceAmount += (float)($item->order_service_fee);
            }
            $discountExtraServiceAmount                         = round($discountExtraServiceAmount, 2);
            $applyVisaSessionData['discountExtraServiceAmount'] = $discountExtraServiceAmount;
            $applyVisaSessionData['totalExtraServiceFee']       = round($totalExtraServices, 2);

            $arrayAddonService = array();
            $addonServicesOrder = OrderDetailRepository::findAddonServices($site_id, $order_id);
            $totalAddonServices = 0;

            foreach ($addonServicesOrder as $k) {
                $item = array();
                $item['item_id'] = $k->order_service_id;
                $item['item_name'] = $k->order_service_name;
                $item['item_price'] = (float)$k->order_service_fee;
                array_push($arrayAddonService, $item);
                $totalAddonServices += (float)($k->order_service_fee);
            }

            $arrayAddonService = array_values(array_column($arrayAddonService, null, 'item_id'));
            
            $applyVisaSessionData['listAddonServices'] = $arrayAddonService;
            $applyVisaSessionData['totalAddonServiceFee'] = round($totalAddonServices, 2);

            if($order->order_total_discount !== NULL) {
                $totalDiscount = $order->order_total_discount;
                $applyVisaSessionData['totalDiscount'] = (float)$totalDiscount;
            } else {
                $totalDiscount = $applyVisaSessionData['discountVisaServices'] + $applyVisaSessionData['promotionValue'] + $discountExtraServiceAmount;
            }

            $orderDetailOtherFee = OrderDetailRepository::findOtherFee($site_id, $order_id);

            if(count($orderDetailOtherFee) > 0) {
                $otherFee = [];
                $totalOtherFee = 0;
                foreach ($orderDetailOtherFee as $item) {
                    array_push($otherFee, [
                        'name' => $item->order_service_name,
                        'quantity' => $item->order_service_quantity,
                        'fee'  => $item->order_service_fee
                    ]);
                    $totalOtherFee += $item->order_service_fee * $item->order_service_quantity;
                }
                $applyVisaSessionData['otherFee'] = $otherFee;
                $applyVisaSessionData['totalOtherFee'] = $totalOtherFee;
            } else {
                $applyVisaSessionData['otherFee'] = [];
                $applyVisaSessionData['totalOtherFee'] = 0;
            }

            /* Compute Order Total */
            $applyVisaSessionData['total'] = round(
                $applyVisaSessionData['totalVisaServices']
                + $applyVisaSessionData['processingFee'] * $applyVisaSessionData['groupValue']
                + $applyVisaSessionData['totalGovernmentFee']
                + $applyVisaSessionData['totalExtraServiceFee']
                + $applyVisaSessionData['totalAddonServiceFee']
                + $applyVisaSessionData['totalOtherFee']
                + $applyVisaSessionData['insurranceTotalFee']
                - $totalDiscount, 2);
            /* USE ROUND TO FIX PROBLEM WHEN COMPARE FLOAT NUMBERS */
            if (round($applyVisaSessionData['total'], 2) != round($order->order_total, 2)) {
                return ['status' => false, 'message' => 'Total Amount is not valid'];
            }

            $data = [];
            $data['group_applicant'] = [
                'id'     => $applyVisaSessionData['groupID'],
                'name'   => $applyVisaSessionData['groupName'],
                'number' => $applyVisaSessionData['groupValue'],
                'fee'    => $applyVisaSessionData['groupFee'],
            ];
            $data['visa_type'] = [
                'id'     => $applyVisaSessionData['visaTypeID'],
                'name'   => $applyVisaSessionData['visaTypeName'],
            ];
            if(isset($applyVisaSessionData['insurrance'])) {
                $data['insurranceDefaultFee'] = $applyVisaSessionData['insurranceDefaultFee'];
                $data['insurranceListedFee']  = $applyVisaSessionData['insurranceListedFee'];
                $data['insurrance']           = $applyVisaSessionData['insurrance'];
                $data['insurranceFee']        = $applyVisaSessionData['insurranceFee'];
                $data['insurranceTotalFee']   = $applyVisaSessionData['insurranceTotalFee'];
            }

            $data['visa_service_fee'] = $applyVisaSessionData['visaServices'];
            $data['visa_extra_service'] = [];
            foreach ($applyVisaSessionData['listExtraServices'] as $item) {
                if($item['item_check']) {
                    $data['visa_extra_service'][] = [
                        'id'           => $item['item_id'],
                        'name'         => $item['item_name'],
                        'price'        => $item['item_price'],
                        'listed_price' => $item['item_listed_price']
                    ];
                }
            }
            $data['visa_addon_service'] = [];
            foreach ($applyVisaSessionData['listAddonServices'] as $item) {
                $data['visa_addon_service'][] = [
                    'id'           => $item['item_id'],
                    'name'         => $item['item_name'],
                    'price'        => $item['item_price'],
                ];
            }
            $data['processing_time'] = [
                'id'   => $applyVisaSessionData['processingID'],
                'name' => $applyVisaSessionData['processingName'],
                'fee'  => $applyVisaSessionData['processingFee']
            ];
            $data['applicants'] = [];
            foreach ($applyVisaSessionData['applicants'] as $item) {
                $data['applicants'][] = [
                    'id'              => $item['member_id'],
                    'country_code'    => $item['member_country_code'],
                    'country_name'    => $item['member_country_name'],
                    'government_fee'  => $item['member_government_fee'],
                    'passport'        => $item['member_passport'],
                    'gender'          => $item['member_gender'],
                    'order'           => $item['member_order'],
                    'year'            => $item['member_year'],
                    'month'           => $item['member_month'],
                    'day'             => $item['member_day']
                ];
            }
            $data['port'] = [
                'port_type_name' => $applyVisaSessionData['arrivalPortTypeName'],
                'port_detail' => [
                    'id' => $applyVisaSessionData['arrivalPortID'],
                    'name' => $applyVisaSessionData['arrivalPortName']
                ]
            ];
            $data['total_services_fee'] = $applyVisaSessionData['totalVisaServices'];
            if(!isset($applyVisaSessionData['totalDiscount'])) { /* If order has total discount */
                $data['discount_visa_service'] = [
                    'name' => $applyVisaSessionData['discountVisaServicesNote'],
                    'discount' => 
                    $applyVisaSessionData['orderSpecialDiscount'] ? 
                    $applyVisaSessionData['discountVisaServices___specialDiscount'] :
                    $applyVisaSessionData['discountVisaServices']
                ];
                if(!$applyVisaSessionData['orderSpecialDiscount']) {
                    $data['discount_promotion'] = [
                        'name' => 'Promotion discount',
                        'discount' => $applyVisaSessionData['promotionValue'],
                        'code'=> $applyVisaSessionData['promotionCode']
                    ];
                }
                $data['discount_extra_service'] = [
                    'name' => 'Discount',
                    'discount' => $applyVisaSessionData['discountExtraServiceAmount']
                ];
                $data['total_visa_services_fee_in_view'] = $applyVisaSessionData['totalVisaServices'] - $applyVisaSessionData['discountVisaServices'] - $applyVisaSessionData['promotionValue'];
                $data['total_services_fee_in_view'] = $applyVisaSessionData['totalVisaServices'] + ($applyVisaSessionData['processingFee'] * $applyVisaSessionData['groupValue']) - $applyVisaSessionData['discountVisaServices'] - $applyVisaSessionData['promotionValue'];
            } else {
                $data['total_discount'] = $applyVisaSessionData['totalDiscount'];
                $data['total_services_fee_in_view'] = $applyVisaSessionData['totalVisaServices'] + ($applyVisaSessionData['processingFee'] * $applyVisaSessionData['groupValue']);
            }

            $data['other_fee']       = $applyVisaSessionData['otherFee'];
            $data['total_other_fee'] = $applyVisaSessionData['totalOtherFee'];

            $data['rest_data'] = [
                'typeUserRate'               => $applyVisaSessionData['typeUserRate'],
                'typeUserName'               => $applyVisaSessionData['typeUserName'],
                'totalVisaServices'          => $applyVisaSessionData['totalVisaServices'],
                'promotionCode'              => $applyVisaSessionData['promotionCode'],
                'promotionValue'             => $applyVisaSessionData['promotionValue'],
                'promotionPercent'           => $applyVisaSessionData['promotionPercent'],
                'groupValue'                 => $applyVisaSessionData['groupValue'],
                'discountExtraServiceAmount' => $applyVisaSessionData['discountExtraServiceAmount'],
                'daya'                       => $applyVisaSessionData['daya'],
                'montha'                     => $applyVisaSessionData['montha'],
                'yeara'                      => $applyVisaSessionData['yeara'],
                'dayd'                       => $applyVisaSessionData['dayd'],
                'monthd'                     => $applyVisaSessionData['monthd'],
                'yeard'                      => $applyVisaSessionData['yeard'],
            ];
            $data['notAllowEditOrder'] = true;
            $localDomain = generateDomainName($site_id);
            $token = [
                "iss"                   => $decodeValue->iss,
                'data'                  => $data,
                'total'                 => $applyVisaSessionData['total'],
                'order_id'              => $applyVisaSessionData['orderID'],
                'f_order_id'            => $order->order_format_id,
                'site_id'               => $site_id,
                'type'                  => 'ApplyVisa',
                'redirect_response_url' => $decodeValue->redirect_response_url ?? $localDomain.'/apply-visa?action=step4Confirm&',
                'hook_url'              => $decodeValue->hook_url              ?? $localDomain.'/apply-visa?action=webhookpayment',
                "iat"                   => time(),
                "nbf"                   => time(),
                "exp"                   => time() + 60 * 60 * 24
            ];
            return ['status' => true, 'data' => $token];
        } else {
            return ['status' => false, 'message' => 'Order is not valid'];
        }
    }

    private function group($feeItems) {
        $group = array();
        foreach ($feeItems as $item) {
            $i = array(
                "item_id"          => $item->item_id,
                "item_name"        => $item->item_name,
                "item_value"       => $item->item_value,
                "item_type"        => $item->item_type,
                "item_order"       => $item->item_order,
                "item_description" => $item->item_description
            );
            if (isset($group[$i["item_type"]])) {
                $group[$i["item_type"]][$i["item_id"]] = $i;
            } else {
                $group[$i["item_type"]] = array($i["item_id"] => $i);
            }
        }
        ksort($group);
        return $group;
    }

    private function convertArrayGroupApplicants($items) {
        $group = array();
        foreach ($items as $item) {
            $group[$item->group_id] = array(
                "group_id"    => $item->group_id,
                "group_name"  => $item->group_name,
                "group_value" => $item->group_value,
                "group_order" => $item->group_order
            );
        }
        ksort($group);
        return $group;
    }

    private function convertArrayVisaType($items)
    {
        $group = array();
        foreach ($items as $item) {
            $group[$item->type_id] = array(
                "type_id"       => $item->type_id,
                "type_name"     => $item->type_name,
                "type_description" => $item->type_description
            );
        }
        ksort($group);
        return $group;
    }

    private function convertArrayVisaFee($items)
    {
        $feesArr = array();
        foreach ($items as $item) {
            $feesArr[$item->group_id] = array(
                "fee_visa_type_id" => $item->visa_type_id,
                "fee_group_id" => $item->group_id,
                "fee_value" => $item->visa_fee
            );
        }
        return $feesArr;
    }

    private function arrayFees($fees) {
        $feesArr = array();
        foreach ($fees as $f) {
            $feesArr[$f->fee_item_id_2] = array(
                "fee_item_id_1" => $f->fee_item_id_1,
                "fee_item_id_2" => $f->fee_item_id_2,
                "fee_value" => $f->fee_value
            );
        }
        return $feesArr;
    }

    private function processingInfo($site_id, $year, $month, $day)
    {
        $result = array();
        /* Arrival Date */
        $arrivalDate = mktime(23, 59, 59, $month, $day, $year);

        /* Apply Date */
        $curDate = getdate(time() + ReturnSiteTimeZone($site_id));
        $applydate = mktime(23, 59, 59, $curDate['mon'], $curDate['mday'], $curDate['year']);

        /* ORIGINAL APPLY DATE */
        $oriApplyDate = $applydate;

        /* DIFF OR ARRIVAL DATE AND ORIGINAL DATE */
        $diffOfDay = ($arrivalDate - $applydate) / (24 * 3600);

        if(!in_array($site_id, [87])) {
            if ($curDate['hours'] > 11 || ($curDate['hours'] == 11 && ($curDate['minutes'] > 0 || $curDate['seconds'] > 0))) {
                $applydate += 24 * 3600;
            }
        }

        $numberOfExDay = 0;
        $numberOfDay = ($arrivalDate - $applydate) / (24 * 3600);

        if(in_array($site_id, [83, 51, 39, 13, 11])) { /* uaeimmigrationorg */
            $processingDays = ($numberOfDay >= 0 ? 1 : -1);
        } else {
            $processingDays = $numberOfDay - $numberOfExDay;
        }

        $result['arrivalDate']    = $arrivalDate;
        $result['numberOfDay']    = $numberOfDay;
        $result['diffOfDay']      = $diffOfDay;
        $result['enterFrom']      = "<strong>You can enter from " . date('F/d/Y', $applydate + 24 * 3600) . " <font>(GMT".$this->getTimeZoneString(ReturnSiteTimeZone($site_id) / 3600).")</font></strong>";
        $result['enterFromDate']  = $oriApplyDate;
        $result['numberOfExDay']  = $numberOfExDay;
        $result['processingDays'] = $processingDays;
        /* Load ProcessingFee */
        $processFees = $this->arrayProcessings(ProcessingRepository::findAllDateDESC($site_id));
        $superUrgent = ProcessingRepository::findSuperUrgent($site_id);
        $result['processings'] = $processFees;
        $result['minDays'] = array(
            "processing_id"    => $superUrgent->processing_id,
            "processing_name"  => $superUrgent->processing_name,
            "processing_fee"   => $superUrgent->processing_fee,
            "processing_date"  => $superUrgent->processing_date,
            "processing_order" => $superUrgent->processing_order
        );
        $result['superUrgent'] = array(
            "processing_id"    => $superUrgent->processing_id,
            "processing_name"  => $superUrgent->processing_name,
            "processing_fee"   => $superUrgent->processing_fee,
            "processing_date"  => $superUrgent->processing_date,
            "processing_order" => $superUrgent->processing_order
        );
        if ($numberOfDay > 0) {
            foreach ($processFees as $f) {
                if ($processingDays >= $f['processing_date']) {
                    $result['applyProcessingID']   = $f['processing_id'];
                    $result['applyProcessingName'] = $f['processing_name'];
                    $result['applyProcessingDate'] = $f['processing_date'];
                    $result['applyProcessingFee']  = $f['processing_fee'];
                    break;
                }
            }
        } else {
            if ($diffOfDay >= 0) {
                $result['applyProcessingID']   = $superUrgent->processing_id;
                $result['applyProcessingName'] = $superUrgent->processing_name;
                $result['applyProcessingDate'] = $superUrgent->processing_date;
                $result['applyProcessingFee']  = $superUrgent->processing_fee;
            }
        }
        if (!isset($result['applyProcessingID'])) {
            $result['applyProcessingID']   = 0;
            $result['applyProcessingName'] = "";
            $result['applyProcessingDate'] = 0;
            $result['applyProcessingFee']  = 0;
        }
        return $result;
    }

    private function processingInfoDateOfArrival($site_id, $year, $month, $day, $group)
    {
        $result = array();
        /* Arrival Date */
        $arrivalDate = mktime(23, 59, 59, $month, $day, $year);

        /* Apply Date */
        $curDate = getdate(time() + ReturnSiteTimeZone($site_id));
        $applydate = mktime(23, 59, 59, $curDate['mon'], $curDate['mday'], $curDate['year']);

        if ($curDate['hours'] > 23) { //Add 1 day to Apply Date after 12:00PM
            $applydate += 24 * 3600;
        }

        $numberOfWeekendDay = 0;
        $numberOfDay = ($arrivalDate - $applydate) / (24 * 3600);

        for($i = 0; $i <= $numberOfDay; $i++) {
			$dayi = $applydate + $i * 24 * 3600;
			$dayCode = date('w', $dayi);
			if(in_array($dayCode, self::WEEKEND_DAY_CODE)) { //Sunday or Saturday
                $numberOfWeekendDay++;
            }
		}
        $processingDays = $numberOfDay;

        $result['enterFrom'] = "<strong>You can enter from " . date('F/d/Y', $this->getMinDateAvailable($applydate, $site_id)) . " <font>(GMT".$this->getTimeZoneString(ReturnSiteTimeZone($site_id) / 3600).")</font></strong>";
        if(CheckSiteNextjs($site_id)) {
            $processFee = ProductProcessingFeeRepository::findByProcessingDateAndBusinessDay($processingDays, $numberOfWeekendDay, $site_id, $group);
        } else {
            $processFee = ProcessingRepository::findByProcessingDateAndBusinessDay($processingDays, $numberOfWeekendDay, $site_id, $group);
        }
        $result['applyProcessingID'] = $processFee ? $processFee->processing_id : 0;
        return $result;
    }

    private function getMinDateAvailable($applydate, $site_id) 
    {
        
        $minDays = PHP_INT_MAX;
        if(CheckSiteNextjs($site_id)) {
            $allProcess = ProductProcessingFeeRepository::findAllDateDESC($site_id);
        } else {
            $allProcess = ProcessingRepository::findAllDateDESC($site_id);
        }

        foreach($allProcess as $process) {

            $startDate = $applydate;
            $processingDays = $process->processing_date;
            $workingDayType = $process->processing_working_day;
            $count = -1;

            while ($count < $processingDays) {
                $dayCode = date('w', $startDate);
                if ($workingDayType === 'all' || ($workingDayType === 'business' && !in_array($dayCode, self::WEEKEND_DAY_CODE))) {
                    $count++;
                }
                if($count != $processingDays) {
                    $startDate += 86400;
                }
            }
            if($startDate < $minDays) {
                $minDays = $startDate;
            }
        }
        return $minDays;
    }

    private function arrayProcessings($arr)
    {
        $result = array();
        foreach ($arr as $a) {
            $result[$a->processing_id] = array(
                "processing_id" => $a->processing_id,
                "processing_name" => $a->processing_name,
                "processing_fee" => $a->processing_fee,
                "processing_date" => $a->processing_date,
                "processing_order" => $a->processing_order
            );
        }
        return $result;
    }

    private function getTimeZoneString($time) {
        $prefix = '+';
        if($time < 0) {
            $prefix = '-';
            $time = abs($time);
        }
        $timeZoneMinute = str_pad(60 * ($time - intval($time)), 2, '0', STR_PAD_LEFT);
        $timeZoneHour   = str_pad(intval($time), 2, '0', STR_PAD_LEFT);
        return $prefix . $timeZoneHour . ':' . $timeZoneMinute;
    }

    private function processingInfoNextjs($site_id, $arrival_date)
    {
        $superUrgent = ProductProcessingFeeRepository::findSuperUrgent($site_id);
        $tomorrow = (max(1, $superUrgent->processing_date) - 1) * 86400;

        $minDate = getdate(time() + $tomorrow);
        $applydate = mktime(23, 59, 59, $minDate['mon'], $minDate['mday'], $minDate['year']);

        if($arrival_date - time() <= $tomorrow) {
            return ['status' => false, 'message' => "<strong>You can enter from " . date('F/d/Y', $applydate + 86400) . " <font>(GMT".$this->getTimeZoneString(ReturnSiteTimeZone($site_id) / 3600).")</font></strong>"];
        }
       
        return ['status' => true];
    }


    public function changeProcessing($site_id, $oldProcessing, $visaTypeId = null) {
        if ($oldProcessing->processing_group == VisaProcessingFee::GROUP_NORMAL || $oldProcessing->processing_group == VisaProcessingFee::GROUP_URGENT) {
            $groupsCondition = [
                $oldProcessing->processing_group,
                VisaProcessingFee::GROUP_NORMAL,
                VisaProcessingFee::GROUP_URGENT,
                VisaProcessingFee::GROUP_SUPER_URGENT,
            ];
        } else {
            $groupsCondition = [
                $oldProcessing->processing_group,
                VisaProcessingFee::GROUP_SUPER_URGENT,
                VisaProcessingFee::GROUP_URGENT,
                VisaProcessingFee::GROUP_NORMAL,
            ];
        }

        if(CheckSiteNextjs($site_id)){
            foreach ($groupsCondition as $group) {
                $newProcessing = ProductProcessingFee::where('processing_group', $group)
                    ->where('processing_active', 'Y')
                    ->where('processing_site_id', $site_id)
                    ->first();

                if ($newProcessing) {
                    return $newProcessing;
                }
            }
            return false;
        } else {
            foreach ($groupsCondition as $group) {
                if($site_id == 83 && $visaTypeId !== null) {
                    $newProcessing = VisaProcessingFee::on(ReturnConnect($site_id))
                        ->where('processing_group', $group)
                        ->where('processing_active', 'Y')
                        ->get();

                    $hasMapping = VisaProcessingVisaType::on(ReturnConnect($site_id))
                        ->where('visa_type_id', $visaTypeId)
                        ->exists();

                    foreach ($newProcessing as $processing) {
                        $exists = VisaProcessingVisaType::on(ReturnConnect($site_id))
                            ->where('visa_type_id', $visaTypeId)
                            ->where('processing_id', $processing->processing_id)
                            ->exists();

                        if (
                            ($hasMapping && $exists) || (!$hasMapping && !$exists)
                        ) {
                            return $processing;
                        }
                    }
                }else{
                    $newProcessing = VisaProcessingFee::on(ReturnConnect($site_id))
                        ->where('processing_group', $group)
                        ->where('processing_active', 'Y')
                        ->first();

                    if ($newProcessing) {
                        return $newProcessing;
                    }
                }
            }
            return false;
        }
    }

    private function updateProcessing($site_id, $order_id, $processing_id, $processing_name, $processing_fee, $fee_change, $processing_product_code = ''){
        if(CheckSiteNextjs($site_id)){
            DB::beginTransaction();
            $order = VisaOrder::on(ReturnConnect($site_id))->where('order_id', $order_id)->first();
            $orderDetail = VisaOrderDetail::on(ReturnConnect($site_id))
                ->where(['order_id' => $order_id, 'order_service_type' => VisaOrderDetail::TYPE_PROCESSING])
                ->get();

            if ($order && $orderDetail->isNotEmpty()) {
                foreach ($orderDetail as $detail) {
                    $detail->order_service_id = $processing_id;
                    $detail->order_service_product_code = $processing_product_code;
                    $detail->order_service_name = $processing_name;
                    $detail->order_service_fee = $processing_fee;

                    if (!$detail->save()) {
                        DB::rollback();
                        return false;
                    }
                }

                $order->order_total += $fee_change * count($orderDetail);
                $order->order_change_processing = VisaOrder::CHANGE_PROCESSING_CHANGED;

                if ($order->save()) {
                    DB::commit();
                    return true;
                }
            }
            DB::rollback();
            return false;
        }else{
            $order = VisaOrder::on(ReturnConnect($site_id))->where('order_id', $order_id)->first();
            if ($order) {
                $order->order_processing_id = $processing_id;
                $order->order_processing_fee = $processing_fee;
                $order->order_total += $fee_change;
                $order->order_change_processing = VisaOrder::CHANGE_PROCESSING_CHANGED;
                if($order->save()){
                    return true;
                }
            }
            return false;
        }
    }

    private function hasDiscountSpecialCountry($members, $countries) {

        foreach ($members as $member) {
            if (in_array($member['member_country_code'], $countries, true)) {
                return true;
            }
        }
        return false;
    }
}
