<?php
/**
 * Super Arfooo - moyens de paiement (PayPal, Stripe) et leurs réglages
 *
 * Réécrit en novembre 2026.
 */
class PaymentProcessorModel extends Model
{
    protected $primaryKey = "processorId";
}

class PaymentProcessorRecord extends ModelRecord
{
}
