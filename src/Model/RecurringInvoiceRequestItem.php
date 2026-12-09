<?php

namespace ITBMedia\FortnoxBundle\Model;

use JMS\Serializer\Annotation as Serializer;

/**
 * What an invoice request did for one recurring: the invoices it made, or why it made none.
 */
class RecurringInvoiceRequestItem extends AbstractSerializableModel
{
    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("id")
     */
    public ?string $id = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("recurring_id")
     */
    public ?string $recurringId = null;

    /**
     * One invoice for each period the recurring invoices at a time (amount_per_invoicing)
     *
     * @var int[]
     * @Serializer\Type("array<integer>")
     * @Serializer\SerializedName("invoice_numbers")
     */
    public ?array $invoiceNumbers = null;

    /**
     * @var RecurringErrorLog[]
     * @Serializer\Type("array<ITBMedia\FortnoxBundle\Model\RecurringErrorLog>")
     * @Serializer\SerializedName("errors")
     */
    public ?array $errors = null;

    /**
     * PENDING, PROCESSING, COMPLETED, PARTIAL or FAILED
     *
     * @Serializer\Type("string")
     * @Serializer\SerializedName("status")
     */
    public ?string $status = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("created_at")
     */
    public ?string $createdAt = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("modified_at")
     */
    public ?string $modifiedAt = null;
}
