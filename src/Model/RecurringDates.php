<?php

namespace ITBMedia\FortnoxBundle\Model;

use JMS\Serializer\Annotation as Serializer;

/**
 * The schedule of a recurring: the rule it repeats by and the dates of its next invoice.
 */
class RecurringDates extends AbstractSerializableModel
{
    /**
     * @Serializer\Type("ITBMedia\FortnoxBundle\Model\RecurringRule")
     * @Serializer\SerializedName("rules")
     */
    public ?RecurringRule $rules = null;

    /**
     * @Serializer\Type("ITBMedia\FortnoxBundle\Model\RecurringNextDates")
     * @Serializer\SerializedName("dates")
     */
    public ?RecurringNextDates $dates = null;
}
