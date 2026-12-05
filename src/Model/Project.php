<?php

namespace ITBMedia\FortnoxBundle\Model;

use JMS\Serializer\Annotation as Serializer;

/** A project in the Fortnox project register. Invoices, offers and orders refer to it by ProjectNumber in "Project". */
class Project extends AbstractSerializableModel
{
    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("@url")
     */
    public ?string $url = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("ProjectNumber")
     */
    public ?string $projectNumber = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("Description")
     */
    public ?string $description = null;

    /**
     * NOTSTARTED, ONGOING or COMPLETED.
     *
     * @Serializer\Type("string")
     * @Serializer\SerializedName("Status")
     */
    public ?string $status = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("StartDate")
     */
    public ?string $startDate = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("EndDate")
     */
    public ?string $endDate = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("ProjectLeader")
     */
    public ?string $projectLeader = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("ContactPerson")
     */
    public ?string $contactPerson = null;

    /**
     * @Serializer\Type("string")
     * @Serializer\SerializedName("Comments")
     */
    public ?string $comments = null;
}
