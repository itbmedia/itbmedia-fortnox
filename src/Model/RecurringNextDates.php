<?php

namespace ITBMedia\FortnoxBundle\Model;

use JMS\Serializer\Annotation as Serializer;

/**
 * The dates of a recurring's next invoice.
 */
class RecurringNextDates extends AbstractSerializableModel
{
    /**
     * The date printed on the invoice. Set by Fortnox, never sent to it. Null when no more invoices follow.
     *
     * @Serializer\Type("string")
     * @Serializer\SerializedName("invoice_date")
     */
    public ?string $invoiceDate = null;

    /**
     * The date the next invoice is created
     *
     * @Serializer\Type("string")
     * @Serializer\SerializedName("invoice_processing_date")
     */
    public ?string $invoiceProcessingDate = null;

    /**
     * The first day of the next invoice period
     *
     * @Serializer\Type("string")
     * @Serializer\SerializedName("period_start_date")
     */
    public ?string $periodStartDate = null;
}
