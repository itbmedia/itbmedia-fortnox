<?php

namespace ITBMedia\FortnoxBundle\Model;

use JMS\Serializer\Annotation as Serializer;

/**
 * How often a recurring is invoiced: every {interval} {frequency}, on the anchor days.
 */
class RecurringRule extends AbstractSerializableModel
{
    /**
     * @Serializer\Type("integer")
     * @Serializer\SerializedName("interval")
     */
    public ?int $interval = null;

    /**
     * MONTH or WEEK
     *
     * @Serializer\Type("string")
     * @Serializer\SerializedName("frequency")
     */
    public ?string $frequency = null;

    /**
     * DAY_1..DAY_30 or LAST_DAY for MONTH, MONDAY..SUNDAY for WEEK
     *
     * @Serializer\Type("string")
     * @Serializer\SerializedName("invoice_anchor")
     */
    public ?string $invoiceAnchor = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("period_anchor")
     */
    public ?string $periodAnchor = null;

    /**
     * The last date the recurring is invoiced, null when it has no end
     *
     * @Serializer\Type("string")
     * @Serializer\SerializedName("end_date")
     */
    public ?string $endDate = null;
}
