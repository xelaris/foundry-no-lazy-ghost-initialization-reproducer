<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Foo
{
    /**
     * This property must not have a type to reproduce
     * @see \Doctrine\Persistence\Reflection\RuntimeReflectionProperty
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private $id;

    // private ?int $id = null; // this would fail too (RuntimeReflectionProperty)

    // /**
    //  * This definition would make the test pass
    //  * @see \Doctrine\Persistence\Reflection\TypedNoDefaultReflectionProperty
    //  */
    // private int $id;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $bar = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function getBar(): ?string
    {
        return $this->bar;
    }

    public function setBar(?string $bar): void
    {
        $this->bar = $bar;
    }
}
