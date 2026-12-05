<?php

namespace ITBMedia\FortnoxBundle\Model\Response;

use JMS\Serializer\SerializerBuilder;
use JMS\Serializer\Annotation\SerializedName;
use JMS\Serializer\Annotation\Type;

use ITBMedia\FortnoxBundle\Model\MetaInformation;
use ITBMedia\FortnoxBundle\Model\Project;
use ITBMedia\FortnoxBundle\Model\SerializableInterface;

class ProjectsResponse implements SerializableInterface
{
    /**
     * @var MetaInformation
     * @Type("ITBMedia\FortnoxBundle\Model\MetaInformation")
     * @SerializedName("MetaInformation")
     */
    private MetaInformation $metaInformation;

    /**
     * @var Project[]
     * @Type("array<ITBMedia\FortnoxBundle\Model\Project>")
     * @SerializedName("Projects")
     */
    private array $projects = [];

    /**
     * @return MetaInformation
     */
    public function getMetaInformation(): MetaInformation
    {
        return $this->metaInformation;
    }

    /**
     * @param MetaInformation $metaInformation
     * @return self
     */
    public function setMetaInformation(MetaInformation $metaInformation): self
    {
        $this->metaInformation = $metaInformation;
        return $this;
    }

    /**
     * @return Project[]
     */
    public function getProjects(): array
    {
        return $this->projects;
    }

    /**
     * @param Project[] $projects
     * @return self
     */
    public function setProjects(array $projects): self
    {
        $this->projects = $projects;
        return $this;
    }

    /**
     * @return string
     */
    public function serialize()
    {
        return SerializerBuilder::create()->build()->serialize($this, 'json');
    }

    /**
     * @return ProjectsResponse
     */
    public static function deserialize(string $data): ProjectsResponse
    {
        return SerializerBuilder::create()->build()->deserialize($data, self::class, 'json');
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return SerializerBuilder::create()->build()->toArray($this);
    }

    /**
     * @return ProjectsResponse
     */
    public static function fromArray(array $data)
    {
        return SerializerBuilder::create()->build()->fromArray($data, self::class);
    }
}
