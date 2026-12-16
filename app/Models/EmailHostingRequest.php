<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;
use App\Models\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class EmailHostingRequest extends Model
{
  use HasFactory;
  protected $table = 'email_hosting_requests';
  protected $fillable = [
    // User details
    'user_id',
    'order_id',
    'created_by',
    'updated_by',
    'ref_number',

    // Contact details
    'email',
    'first_name',
    'last_name',
    'business_name',
    'p_contact',
    'mobile',
    'contact_preference',

    // Request details
    'term_condition',
    'auth',
    'period_required',

    // Request status
    'status',

    // Payment details
    'payment_status',
    'monthly_fee',
    'gst_rate',
    'payment_date',

    // Service validity
    'start_date',
    'end_date',

    // Payment gateway information
    'payment_gateway',
    'gateway_customer_id',
    'payment_method_id',
    'payment_transaction_id',
    'payment_reference',

    // Payment failure / refund information
    'payment_error_message',
    'refunded_at',
    'refunded_amount',

    // Admin notes
    'comments',
  ];

  protected $casts = [
    'contact_preference' => 'array',
    'term_condition' => 'boolean',
    'auth' => 'boolean',
    'period_required' => 'integer',
    'monthly_fee' => 'decimal:2',
    'gst_rate' => 'decimal:2',
    'refunded_amount' => 'decimal:2',
    'payment_date' => 'datetime',
    'refunded_at' => 'datetime',
    'start_date' => 'date',
    'end_date' => 'date',
  ];

  
    /**
     * Indicates if the model should have created_by and updated_by fields.
     *
     * @var bool
     */
    public $createdUpdatedBy = true;

    /**
     * Get the created by that owns the details.
     */
    public function createdBy()
    {
        return $this->belongsTo('App\Models\User', 'created_by');
    }
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by')
            ->select('id', 'member_id', 'name', 'business_name');
    }

  public function paymentItems(): MorphMany
  {
    return $this->morphMany(PaymentItem::class, 'item');
  }
  // public function paymentHistory()
  // {
  //   return $this->hasOne(PaymentHistory::class, 'payment_transaction_id','transaction_id');
  // }
}
