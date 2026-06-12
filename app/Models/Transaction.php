<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Transaction extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $guarded = [];
    public const TYPE_SUBSCRIPTION = 1;
    public const TYPE_WALLET_TOPUP = 2;
    public const TYPE_LESSON_PAYMENT = 3;
    public const TYPE_REFUND = 4;
    public const TYPE_TEACHER_PAYMENT = 5;
    public const TYPE_ADD_BONUS = 6;
    public const TYPE_PAYOUT = 6;
    public const TYPE_REFERRAL_EARN = 7;
    public const TYPE_BOOK_LESSON = 8;
    public const TYPE_BOOK_PRIVATE_LESSON = 9;
    public const TYPE_RECHARGE_WALLET = 10;
    public const TYPE_CANCEL_CLASS = 11;

    public const STATUS_PENDING = 0;
    public const STATUS_COMPLETED = 1;
    public const STATUS_FAILED = 2;
    public const STATUS_IN_PROGRESS = 3;

    protected static function booted()
    {
        static::creating(function ($model) {
            $lastNumber = static::max('number') ?? 0;
            $model->number = $lastNumber + 1;
        });
    }

    public static function types()
    {
        return [
            self::TYPE_SUBSCRIPTION => __("ms_lang.transaction_type_subscription"),
            self::TYPE_WALLET_TOPUP => __("ms_lang.transaction_type_wallet_topup"),
            self::TYPE_LESSON_PAYMENT => __("ms_lang.transaction_type_lesson_payment"),
            self::TYPE_REFUND => __("ms_lang.transaction_type_refund"),
            self::TYPE_TEACHER_PAYMENT => __("ms_lang.transaction_type_teacher_payment"),
            self::TYPE_ADD_BONUS => __("ms_lang.transaction_type_add_bonus"),
            self::TYPE_PAYOUT => __("ms_lang.transaction_type_payout"),
            self::TYPE_REFERRAL_EARN => __("ms_lang.transaction_type_referral_earn"),
            self::TYPE_BOOK_LESSON => __("ms_lang.transaction_type_book_lesson"),
            self::TYPE_BOOK_PRIVATE_LESSON => __("ms_lang.transaction_type_book_private_lesson"),
            self::TYPE_RECHARGE_WALLET => __("ms_lang.transaction_type_recharge_wallet"),
            self::TYPE_CANCEL_CLASS => __("ms_lang.transaction_type_cancel_class"),
        ];
    }

    public static function getStatusMatch($status)
    {
        return match($status) {
            'pending' => self::STATUS_PENDING,
            'completed' => self::STATUS_COMPLETED,
            'failed' => self::STATUS_FAILED,
            'in_progress' => self::STATUS_IN_PROGRESS,
            default => self::STATUS_PENDING,
        };
    }

    public static function statuses()
    {
        return [
            self::STATUS_COMPLETED => __("ms_lang.transaction_status_completed"),
            self::STATUS_FAILED => __("ms_lang.transaction_status_failed"),
            self::STATUS_PENDING => __("ms_lang.transaction_status_pending"),
        ];
    }

    public static function getStatusTranslated($status)
    {
        return match ($status) {
            self::STATUS_COMPLETED => __("ms_lang.transaction_status_completed"),
            self::STATUS_FAILED => __("ms_lang.transaction_status_failed"),
            self::STATUS_PENDING => __("ms_lang.transaction_status_pending"),
            self::STATUS_IN_PROGRESS => __("ms_lang.transaction_in_progress"),
            default => 'N/A',
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function reciever()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'session_id');
    }

    public function subscription()
    {
        return $this->belongsTo(UserSubscription::class, 'subscription_id');
    }
}
