<?php

    namespace App\Models\GlobalVisaCorp;

    use App\Models\Scopes\DateRangeScope;
    use App\Models\VisaCorp\EmailValidate;
    use App\Models\VisaCorp\User;
    use App\Models\VisaCorp\UserCommunicationChannel;
    use App\Models\VisaCorp\WebhookLog;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Support\Facades\Schema;

    class VisaNewOrder extends Model
    {
        use HasFactory;

        public $timestamps = false;

        protected        $primaryKey         = 'order_id';
        protected        $table              = 'new_order';
        protected        $connection         = 'mysql_globalvisacorp_com';
        protected        $guarded            = [];
        protected static $limitScope         = false;
        protected static $is_vietnamvisacorp = false;

        //relationship
        public function receipt()
        {
            return $this->hasOne(VisaRecepit::class, 'receipt_order_id')->select([
                    'receipt_id',
                    'receipt_order_id',
                    'receipt_pay_date',
                    'receipt_pay_method',
                    'receipt_transation_id',
                    'receipt_transation_date',
                    'receipt_creditcard',
                    'receipt_creditname',
                    'receipt_total',
                ]
            );
        }

        public function webhook()
        {
            return $this->hasOne(WebhookLog::class, 'log_reference_id')->where('log_reference_type' , WebhookLog::REFERENCE_TYPE_APPLY)->select([
                    'log_id',
                    'log_key',
                    'log_event',
                    'log_reference_type',
                    'log_reference_id',
                    'log_triggered',
                    'log_email_sent',
                    'log_insert_time',
                    'log_exception',
                ]
            );
        }

        public function orderMember()
        {
            return $this->hasMany(VisaOrderMember::class, 'member_order_id');
        }

        public function orderMemberWithCountry()
        {
            return $this->hasMany(VisaOrderMember::class, 'member_order_id')->with('country');
        }

        public function orderMemberWithoutCountry()
        {
            return $this->hasMany(VisaOrderMember::class, 'member_order_id');
        }

        public function orderDetail()
        {
            return $this->hasMany(VisaOrderDetail::class, 'order_id');
        }

        public function processing()
        {
            return $this->belongsTo(VisaProcessingFee::class, 'order_processing_id');
        }

        public function visaType()
        {
            return $this->belongsTo(VisaFeeItem::class, 'order_type_visa_id');
        }

        public function carPickup()
        {
            return $this->belongsTo(VisaFeeItem::class, 'order_car_id')->where('item_type', 'Car');
        }

        public function arrivalPortType()
        {
            return $this->belongsTo(VisaPortType::class, 'order_arrival_port_type_id');
        }

        public function arrivalPort()
        {
            return $this->belongsTo(VisaPort::class, 'order_arrival_port_id');
        }

        public function user()
        {
            if (!self::$is_vietnamvisacorp) {
                return $this->belongsTo(User::class, 'order_user_id')->select([
                        'user_id',
                        'user_name',
                        'user_type',
                        'user_telapi_international_format',
                        'user_country_id',
                        'user_insert_time',
                        'user_email'
                    ]
                )->with('typeUser');
            } else {
                return $this->belongsTo(\App\Models\VietNamVisaCorp\UserVietnam::class, 'order_user_id')->select([
                        'user_id',
                        'user_name',
                        'user_type',
                        'user_telapi_international_format',
                        'user_country_id',
                        'user_insert_time',
                        'user_email'
                    ]
                )->with('typeUser');
            }
        }

        public function userWithEmailUnsub()
        {
            if (!self::$is_vietnamvisacorp) {
                return $this->belongsTo(User::class, 'order_user_id')->select([
                        'user_id',
                        'user_email',
                        'user_name',
                        'user_type',
                        'user_telapi_international_format',
                        'user_country_id',
                        'user_insert_time'
                    ]
                )->doesntHave('emailUnsub');
            } else {
                return $this->belongsTo(\App\Models\VietNamVisaCorp\UserVietnam::class, 'order_user_id')->select([
                        'user_id',
                        'user_name',
                        'user_type',
                        'user_telapi_international_format',
                        'user_country_id',
                        'user_insert_time',
                        'user_email'
                    ]
                )->doesntHave('emailUnsub');
            }
        }

        public function userCommunicationChannel()
        {
            if (!self::$is_vietnamvisacorp) {
                return $this->belongsTo(UserCommunicationChannel::class, 'order_communication_id');
            } else {
                return null;
            }
        }
    }
